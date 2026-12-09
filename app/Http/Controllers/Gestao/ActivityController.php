<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\AgeGroup;
use App\Models\Field;
use App\Models\Staff;
use App\Models\Team;
use App\Models\TeamStaff;
use App\Services\ActivityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Gestão de Horários: grelha dos três campos e API JSON usada pela grelha. */
class ActivityController extends Controller
{
    public function __construct(private ActivityService $service) {}

    public function board(Request $request)
    {
        $u = $request->user();
        $cfg = [
            'teams' => Team::ordered()->where('teams.active', true)->get(['teams.id', 'teams.name', 'teams.age_group_id', 'teams.color'])
                ->map(fn ($t) => ['id' => $t->id, 'name' => $t->shortName(), 'age_group_id' => $t->age_group_id, 'color' => $t->color]),
            'staff' => Staff::where('active', true)->orderBy('full_name')->get(['id', 'full_name'])
                ->map(fn ($s) => ['id' => $s->id, 'full_name' => str_replace('[DEMO] ', '', $s->full_name)]),
            'fields' => Field::where('active', true)->orderBy('sort_order')->get(['id', 'name', 'surface']),
            'ageGroups' => AgeGroup::orderBy('sort_order')->get(['id', 'name']),
            'teamStaff' => TeamStaff::all(['team_id', 'staff_id', 'role']),
            'role' => $u->role,
            'myTeamIds' => $u->teamIds(),
            'today' => now()->format('Y-m-d'),
            'urls' => ['data' => route('gestao.horarios.dados'), 'activities' => url('/gestao/marcacoes'), 'check' => route('gestao.horarios.verificar')],
        ];
        return view('gestao.horarios', compact('cfg'));
    }

    /** Marcações num intervalo [inicio, fim). Só atividades com campo (a grelha mostra os 3 campos). */
    public function data(Request $request)
    {
        $v = $request->validate(['inicio' => 'required|date', 'fim' => 'required|date|after:inicio']);
        $from = CarbonImmutable::parse($v['inicio']);
        $to = CarbonImmutable::parse($v['fim']);
        abort_if($from->diffInDays($to) > 62, 422, 'Intervalo demasiado grande.');
        $acts = Activity::with(['team', 'coach'])->whereNotNull('field_id')
            ->where('starts_at', '<', $to)->where('ends_at', '>', $from)->orderBy('starts_at')->get();
        return ['activities' => $acts->map->toBoardArray()];
    }

    public function check(Request $request)
    {
        $v = $request->validate([
            'field_id' => 'required|integer|exists:fields,id', 'date' => 'required|date_format:Y-m-d',
            'start' => 'required|date_format:H:i', 'end' => 'required|date_format:H:i|after:start', 'exclude_id' => 'nullable|integer',
        ]);
        $c = $this->service->conflicts($v['field_id'], "{$v['date']} {$v['start']}", "{$v['date']} {$v['end']}", $v['exclude_id'] ?? null);
        return ['conflicts' => $c->map(fn ($a) => ['id' => $a->id, 'label' => $a->label(), 'kind' => $a->kind,
            'start' => $a->starts_at->format('H:i'), 'end' => $a->ends_at->format('H:i')])->values()];
    }

    private function rules(Request $request): array
    {
        return [
            'kind' => ['required', Rule::in(['treino', 'jogo', 'bloqueio', 'evento'])],
            'title' => 'nullable|string|max:150',
            'team_id' => ['nullable', 'integer', 'exists:teams,id', Rule::requiredIf(in_array($request->input('kind'), ['treino', 'jogo']))],
            'coach_id' => 'nullable|integer|exists:staff,id',
            'field_id' => ['nullable', 'integer', 'exists:fields,id', Rule::requiredIf(in_array($request->input('kind'), ['treino', 'bloqueio']) || ! $request->filled('location'))],
            'location' => 'nullable|string|max:150',
            'date' => 'required|date_format:Y-m-d',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i|after:start',
            'opponent' => 'nullable|string|max:150', 'competition' => 'nullable|string|max:150',
            'home_away' => ['nullable', Rule::in(['casa', 'fora', 'neutro'])],
            'goals_for' => 'nullable|integer|min:0|max:99', 'goals_against' => 'nullable|integer|min:0|max:99',
            'status' => ['nullable', Rule::in(['agendado', 'realizado', 'cancelado'])],
            'notes' => 'nullable|string|max:2000',
            'repeat_until' => 'nullable|date_format:Y-m-d|after:date',
            'skip_conflicting' => 'nullable|boolean',
        ];
    }

    private function attrs(array $v): array
    {
        $a = collect($v)->except(['repeat_until', 'skip_conflicting'])->all();
        if ($a['kind'] === 'bloqueio') { $a['team_id'] = null; $a['coach_id'] = null; }
        if (! empty($a['field_id'])) $a['location'] = null;
        if ($a['kind'] !== 'jogo') { $a['opponent'] = $a['opponent'] ?? null; $a['home_away'] = null; }
        $a['status'] ??= 'agendado';
        return $a;
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->rules($request));
        abort_unless(ActivityService::canEdit($request->user(), $v['kind'], $v['team_id'] ?? null), 403, 'Sem permissão para criar esta marcação.');
        try {
            $r = $this->service->save($this->attrs($v), null, $request->user(), $v['repeat_until'] ?? null, (bool) ($v['skip_conflicting'] ?? false));
        } catch (\App\Exceptions\FieldConflictException $e) {
            if (! empty($v['repeat_until']) && $request->expectsJson()) {
                return response()->json(['message' => $this->conflictMessage($e).' Pode criar a série ignorando as datas em conflito.',
                    'series' => true, 'conflicts' => $e->conflicts->map(fn ($a) => ActivityService::describe($a))], 409);
            }
            throw $e;
        }
        if (! $request->expectsJson()) return $this->afterForm($request, $r);
        return response()->json(['saved' => $r['saved']->count(), 'skipped' => (object) $r['skipped']], 201);
    }

    /** Resposta para o formulário clássico (página Jogos e Treinos). */
    private function afterForm(Request $request, array $r)
    {
        $first = $r['saved']->first();
        $msg = 'Marcação gravada'.($r['saved']->count() > 1 ? ' ('.$r['saved']->count().' datas)' : '').'.';
        if ($r['skipped']) $msg .= ' Datas não criadas por conflito: '.collect(array_keys($r['skipped']))->map(fn ($d) => CarbonImmutable::parse($d)->format('d/m'))->implode(', ').'.';
        return redirect()->route('gestao.calendario', ['vista' => 'semana', 'data' => $first?->starts_at->format('Y-m-d') ?? $request->input('date')])->with('ok', $msg);
    }

    private function conflictMessage($e): string
    {
        return 'Conflito de horário'.($e->date ? ' em '.CarbonImmutable::parse($e->date)->format('d/m/Y') : '').': '
            .$e->conflicts->map(fn ($a) => ActivityService::describe($a))->implode('; ').'.';
    }

    public function update(Request $request, Activity $activity)
    {
        $u = $request->user();
        abort_unless(ActivityService::canEdit($u, $activity->kind, $activity->team_id), 403, 'Sem permissão para alterar esta marcação.');
        $v = $request->validate(collect($this->rules($request))->except('repeat_until')->all());
        abort_unless(ActivityService::canEdit($u, $v['kind'], $v['team_id'] ?? null), 403, 'Sem permissão para esta alteração.');
        $r = $this->service->save($this->attrs($v), $activity, $u);
        if (! $request->expectsJson()) return $this->afterForm($request, $r);
        return ['saved' => $r['saved']->count(), 'skipped' => (object) []];
    }

    public function status(Request $request, Activity $activity)
    {
        abort_unless(ActivityService::canEdit($request->user(), $activity->kind, $activity->team_id), 403);
        $v = $request->validate(['status' => ['required', Rule::in(['agendado', 'realizado', 'cancelado'])]]);
        // Reativar uma marcação cancelada volta a validar o campo
        $this->service->save(['date' => $activity->starts_at->format('Y-m-d'), 'start' => $activity->starts_at->format('H:i'),
            'end' => $activity->ends_at->format('H:i'), 'field_id' => $activity->field_id, 'status' => $v['status']], $activity, $request->user());
        return ['ok' => true];
    }

    public function destroy(Request $request, Activity $activity)
    {
        abort_unless(ActivityService::canEdit($request->user(), $activity->kind, $activity->team_id), 403);
        if ($request->boolean('serie') && $activity->series_id) {
            $n = Activity::where('series_id', $activity->series_id)->where('starts_at', '>=', $activity->starts_at)->delete();
        } else {
            $activity->delete(); $n = 1;
        }
        return $request->expectsJson() ? ['deleted' => $n] : redirect()->route('gestao.calendario', ['data' => $activity->starts_at->format('Y-m-d')])->with('ok', 'Marcação eliminada.');
    }
}
