<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\Field;
use App\Models\Staff;
use App\Models\Team;
use App\Services\ActivityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/** 4. Jogos e Treinos: calendário diário, semanal, mensal e lista. */
class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $view = in_array($request->input('vista'), ['dia', 'semana', 'mes', 'lista']) ? $request->input('vista') : 'semana';
        $date = rescue(fn () => CarbonImmutable::parse($request->input('data', 'today')), CarbonImmutable::today(), false)->startOfDay();

        [$from, $to] = match ($view) {
            'dia' => [$date, $date->addDay()],
            'semana' => [$date->startOfWeek(), $date->startOfWeek()->addWeek()],
            'mes' => [$date->startOfMonth()->startOfWeek(), $date->endOfMonth()->endOfWeek()->addDay()->startOfDay()],
            'lista' => [$date, $date->addDays(60)],
        };
        [$prev, $next] = match ($view) {
            'dia' => [$date->subDay(), $date->addDay()],
            'semana' => [$date->subWeek(), $date->addWeek()],
            'mes' => [$date->subMonthNoOverflow(), $date->addMonthNoOverflow()],
            'lista' => [$date->subDays(60), $date->addDays(60)],
        };

        $q = Activity::with(['team.ageGroup', 'field', 'coach'])->where('starts_at', '<', $to)->where('ends_at', '>', $from)->orderBy('starts_at');
        if ($request->filled('tipo')) $q->where('kind', $request->input('tipo'));
        if ($request->filled('equipa')) $q->where('team_id', $request->input('equipa'));
        if ($request->filled('escalao')) $q->whereHas('team', fn ($t) => $t->where('age_group_id', $request->input('escalao')));
        if ($request->filled('treinador')) $q->where('coach_id', $request->input('treinador'));
        if ($request->filled('campo')) $q->where('field_id', $request->input('campo'));
        if ($request->boolean('minhas') && $request->user()->isCoach()) $q->whereIn('team_id', $request->user()->teamIds() ?: [0]);
        if (! $request->boolean('cancelados')) $q->where('status', '<>', 'cancelado');
        $acts = $q->get();

        return view('gestao.calendario', [
            'view' => $view, 'date' => $date, 'from' => $from, 'to' => $to, 'prev' => $prev, 'next' => $next,
            'acts' => $acts, 'byDay' => $acts->groupBy(fn ($a) => $a->starts_at->format('Y-m-d')),
            'teams' => Team::ordered()->get(), 'groups' => AgeGroup::orderBy('sort_order')->get(),
            'staff' => Staff::where('active', true)->orderBy('full_name')->get(), 'fields' => Field::orderBy('sort_order')->get(),
        ]);
    }

    private function formData(Request $request, Activity $a): array
    {
        $u = $request->user();
        return [
            'a' => $a,
            'teams' => Team::ordered()->where('teams.active', true)->when(! $u->isManager(), fn ($q) => $q->whereIn('teams.id', $u->teamIds() ?: [0]))->get(),
            'staff' => Staff::where('active', true)->orderBy('full_name')->get(),
            'fields' => Field::orderBy('sort_order')->get(),
            'kinds' => $u->isManager() ? ['treino', 'jogo', 'bloqueio', 'evento'] : ['treino'],
        ];
    }

    public function create(Request $request)
    {
        $d = $request->input('data', now()->format('Y-m-d'));
        $a = new Activity(['kind' => $request->input('tipo', 'treino'), 'field_id' => 1, 'status' => 'agendado', 'home_away' => 'casa',
            'starts_at' => "$d 18:00", 'ends_at' => "$d 19:30"]);
        return view('gestao.marcacao-form', $this->formData($request, $a));
    }

    public function edit(Request $request, Activity $activity)
    {
        abort_unless(ActivityService::canEdit($request->user(), $activity->kind, $activity->team_id), 403, 'Sem permissão para alterar esta marcação.');
        return view('gestao.marcacao-form', $this->formData($request, $activity));
    }
}
