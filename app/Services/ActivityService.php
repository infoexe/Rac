<?php

namespace App\Services;

use App\Exceptions\FieldConflictException;
use App\Models\Activity;
use App\Models\Field;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Gestão de marcações com prevenção de conflitos.
 *
 * Três camadas:
 *  1. conflicts(): verificação antes de gravar (usada pela interface e pelo arrastar e largar);
 *  2. save(): grava numa transação com bloqueio da linha do campo (evita corridas entre dois utilizadores);
 *  3. triggers na base de dados (migração) que rejeitam sobreposições, venha o pedido de onde vier.
 */
class ActivityService
{
    /** Marcações ativas no campo que se sobrepõem ao intervalo. */
    public function conflicts(?int $fieldId, $start, $end, ?int $excludeId = null): Collection
    {
        if (! $fieldId) return collect();
        return Activity::with('team')
            ->where('field_id', $fieldId)
            ->where('status', '<>', 'cancelado')
            ->when($excludeId, fn ($q) => $q->where('id', '<>', $excludeId))
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->orderBy('starts_at')
            ->get();
    }

    public static function describe(Activity $a): string
    {
        return $a->label().' ('.$a->starts_at->format('H:i').'–'.$a->ends_at->format('H:i').')';
    }

    /**
     * Cria ou altera uma marcação. $repeatUntil (Y-m-d) cria uma série semanal.
     * Com $skipConflicting = true, as datas em conflito são ignoradas e devolvidas.
     *
     * @return array{saved: Collection, skipped: array}
     */
    public function save(array $data, ?Activity $activity, User $by, ?string $repeatUntil = null, bool $skipConflicting = false): array
    {
        $start = CarbonImmutable::parse($data['date'].' '.$data['start']);
        $end = CarbonImmutable::parse($data['date'].' '.$data['end']);
        $dates = [$start];
        if (! $activity && $repeatUntil && $repeatUntil > $data['date']) {
            for ($d = $start->addWeek(); $d->format('Y-m-d') <= $repeatUntil && count($dates) < 60; $d = $d->addWeek()) $dates[] = $d;
        }
        $duration = $start->diffInMinutes($end);
        $attrs = collect($data)->except(['date', 'start', 'end'])->all();
        $cancelled = ($attrs['status'] ?? $activity?->status) === 'cancelado';

        return DB::transaction(function () use ($dates, $duration, $attrs, $activity, $by, $skipConflicting, $cancelled) {
            $fieldId = $attrs['field_id'] ?? null;
            if ($fieldId) Field::whereKey($fieldId)->lockForUpdate()->first(); // serializa gravações no mesmo campo

            $skipped = [];
            $ok = [];
            foreach ($dates as $s) {
                $e = $s->addMinutes($duration);
                $c = $cancelled ? collect() : $this->conflicts($fieldId, $s, $e, $activity?->id);
                if ($c->isNotEmpty()) {
                    if (! $skipConflicting) throw new FieldConflictException($c, $s->format('Y-m-d'));
                    $skipped[$s->format('Y-m-d')] = $c->map(fn ($a) => self::describe($a))->all();
                    continue;
                }
                $ok[] = [$s, $e];
            }
            $series = ! $activity && count($ok) > 1 ? (string) Str::uuid() : null;
            $saved = collect();
            try {
                foreach ($ok as [$s, $e]) {
                    $row = $activity ?? new Activity(['created_by' => $by->id]);
                    $row->fill($attrs + ['starts_at' => $s, 'ends_at' => $e]);
                    if ($series) $row->series_id = $series;
                    if (! $activity) $row->created_by = $by->id;
                    $row->save();
                    $saved->push($row);
                }
            } catch (QueryException $ex) {
                if (str_contains($ex->getMessage(), 'CONFLITO_CAMPO')) throw new FieldConflictException(collect());
                throw $ex;
            }
            return ['saved' => $saved, 'skipped' => $skipped];
        });
    }

    /** Pode o utilizador criar/alterar esta marcação? */
    public static function canEdit(User $u, string $kind, ?int $teamId): bool
    {
        if ($u->isManager()) return true;
        return $u->isCoach() && $kind === 'treino' && $teamId && in_array($teamId, $u->teamIds());
    }
}
