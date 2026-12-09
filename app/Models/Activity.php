<?php

namespace App\Models;

use App\Support\Labels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $guarded = ['id', 'created_by'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_demo' => 'boolean', 'time_confirmed' => 'boolean',
            'goals_for' => 'integer', 'goals_against' => 'integer', 'field_id' => 'integer', 'team_id' => 'integer', 'coach_id' => 'integer'];
    }

    public function team(): BelongsTo { return $this->belongsTo(Team::class); }
    public function coach(): BelongsTo { return $this->belongsTo(Staff::class, 'coach_id'); }
    public function field(): BelongsTo { return $this->belongsTo(Field::class); }

    public function label(): string
    {
        if ($this->kind === 'bloqueio') return str_replace('[DEMO] ', '', $this->title ?: 'Campo bloqueado');
        return $this->team?->shortName() ?? str_replace('[DEMO] ', '', $this->title ?? '');
    }

    public function kindLabel(): string { return Labels::KINDS[$this->kind] ?? $this->kind; }

    public function place(): string { return $this->field?->name ?? ($this->location ?: '—'); }

    public function toBoardArray(): array
    {
        return [
            'id' => $this->id, 'kind' => $this->kind, 'title' => $this->title, 'team_id' => $this->team_id, 'coach_id' => $this->coach_id,
            'field_id' => $this->field_id, 'location' => $this->location,
            'date' => $this->starts_at->format('Y-m-d'), 'start' => $this->starts_at->format('H:i'), 'end' => $this->ends_at->format('H:i'),
            'opponent' => $this->opponent, 'competition' => $this->competition, 'home_away' => $this->home_away,
            'goals_for' => $this->goals_for, 'goals_against' => $this->goals_against, 'status' => $this->status,
            'notes' => $this->notes, 'series_id' => $this->series_id, 'is_demo' => $this->is_demo,
            'label' => $this->label(), 'coach' => $this->coach ? str_replace('[DEMO] ', '', $this->coach->full_name) : null,
        ];
    }
}
