<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\Athlete;
use App\Models\Field;
use App\Models\Staff;
use App\Models\Team;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();
        $today = CarbonImmutable::today();
        $scope = fn ($q) => $u->isCoach() ? $q->whereIn('team_id', $u->teamIds() ?: [0]) : $q;

        $athletes = Athlete::visibleTo($u)->whereNull('archived_at');
        $totals = [
            'Atletas ativos' => (clone $athletes)->count(),
            'Equipas' => $u->isCoach() ? count($u->teamIds()) : Team::where('active', true)->count(),
            'Técnicos' => Staff::where('active', true)->count(),
            'Atividades esta semana' => $scope(Activity::query())->where('status', '<>', 'cancelado')
                ->whereBetween('starts_at', [$today->startOfWeek(), $today->endOfWeek()])->count(),
        ];

        $todayActs = Activity::with(['team', 'field', 'coach'])->where('status', '<>', 'cancelado')
            ->whereBetween('starts_at', [$today, $today->endOfDay()])->orderBy('starts_at')->get();
        $upcomingGames = $scope(Activity::with(['team', 'field']))->where('kind', 'jogo')->where('status', 'agendado')
            ->where('starts_at', '>=', now())->orderBy('starts_at')->limit(6)->get();
        $upcomingTrainings = $scope(Activity::with(['team', 'field']))->where('kind', 'treino')->where('status', 'agendado')
            ->where('starts_at', '>=', now())->orderBy('starts_at')->limit(6)->get();

        // Ocupação dos campos: hoje e na semana (janela 08:00–23:00)
        $weekActs = Activity::whereNotNull('field_id')->where('status', '<>', 'cancelado')
            ->whereBetween('starts_at', [$today->startOfWeek(), $today->endOfWeek()])->get(['field_id', 'starts_at', 'ends_at']);
        $fields = Field::orderBy('sort_order')->get()->map(function ($f) use ($weekActs, $today) {
            $mine = $weekActs->where('field_id', $f->id);
            $mins = fn ($c) => $c->sum(fn ($a) => $a->starts_at->diffInMinutes($a->ends_at));
            $todays = $mine->filter(fn ($a) => $a->starts_at->isSameDay($today));
            $busyNow = $todays->first(fn ($a) => $a->starts_at <= now() && $a->ends_at > now());
            return ['field' => $f, 'today' => min(100, round($mins($todays) / 900 * 100)), 'week' => min(100, round($mins($mine) / (900 * 7) * 100)),
                'busy_now' => (bool) $busyNow, 'count_today' => $todays->count()];
        });

        // Alertas: sobreposições existentes nos próximos 30 dias (p.ex. dados importados antes da regra)
        $next = Activity::with('team')->whereNotNull('field_id')->where('status', '<>', 'cancelado')
            ->whereBetween('starts_at', [$today, $today->addDays(30)])->orderBy('starts_at')->get()->groupBy('field_id');
        $conflicts = [];
        foreach ($next as $list) {
            $list = $list->values();
            for ($i = 0; $i < $list->count(); $i++) for ($j = $i + 1; $j < $list->count() && $list[$j]->starts_at < $list[$i]->ends_at; $j++) $conflicts[] = [$list[$i], $list[$j]];
        }

        $byGroup = AgeGroup::orderBy('sort_order')->withCount([
            'athletes' => fn ($q) => $q->whereNull('archived_at')->when($u->isCoach(), fn ($q) => $q->whereIn('team_id', $u->teamIds() ?: [0])),
            'teams' => fn ($q) => $q->where('active', true),
        ])->get();
        $pendingReg = (clone $athletes)->where('registration_status', 'pendente')->count();
        $examsExpiring = $u->canSeePersonalData() ? (clone $athletes)->whereNotNull('medical_exam_until')->where('medical_exam_until', '<=', $today->addDays(30))->count() : null;

        return view('gestao.dashboard', compact('totals', 'todayActs', 'upcomingGames', 'upcomingTrainings', 'fields', 'conflicts', 'byGroup', 'pendingReg', 'examsExpiring'));
    }
}
