<li class="flex items-center gap-3 py-2">
    <span class="h-8 w-1 shrink-0 rounded-full" style="background: {{ $a->kind === 'bloqueio' ? '#475569' : ($a->team->color ?? '#0f766e') }}"></span>
    <div class="min-w-0 flex-1">
        <div class="truncate text-sm font-medium">
            {{ $a->kindLabel() }} · {{ $a->label() }}@if ($a->kind === 'jogo' && $a->opponent) <span class="font-normal text-slate-500">vs {{ str_replace("[DEMO] ", "", $a->opponent) }}</span>@endif
            @if ($a->is_demo)<span class="badge ml-1 bg-amber-100 text-amber-800">DEMO</span>@endif
        </div>
        <div class="text-xs text-slate-500">
            @if ($showDate ?? false){{ $a->starts_at->translatedFormat('D, d/m') }} · @endif{{ $a->starts_at->format('H:i') }}–{{ $a->ends_at->format('H:i') }} · {{ $a->place() }}
            @unless ($a->time_confirmed)<span class="text-amber-700">(hora a confirmar)</span>@endunless
        </div>
    </div>
</li>
