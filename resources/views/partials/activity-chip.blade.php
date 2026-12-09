@php $editable = \App\Services\ActivityService::canEdit(auth()->user(), $a->kind, $a->team_id); $tag = $editable ? 'a' : 'div'; @endphp
<{{ $tag }} @if ($editable) href="{{ route('gestao.marcacoes.edit', $a) }}" @endif title="{{ $a->kindLabel() }} · {{ $a->label() }} · {{ $a->place() }}"
    @class(['block rounded-md border-l-4 bg-white px-2 py-1 text-xs shadow-sm ring-1 ring-slate-200', 'hover:ring-brand-300' => $editable, 'line-through opacity-60' => $a->status === 'cancelado'])
    style="border-left-color: {{ $a->kind === 'bloqueio' ? '#475569' : ($a->team->color ?? '#0f766e') }}">
    <div class="flex items-center gap-1"><span class="tabular-nums text-slate-500">{{ $a->starts_at->format('H:i') }}</span>
        <span class="truncate font-medium">{{ $a->kind === 'jogo' ? '⚽ ' : '' }}{{ $a->label() }}</span></div>
    @unless ($compact ?? false)
        <div class="truncate text-slate-500">{{ $a->kindLabel() }}@if ($a->kind === 'jogo' && $a->opponent) vs {{ $a->opponent }}@endif · {{ $a->field ? 'C'.$a->field_id : ($a->location ?? '—') }}
            @if ($a->status === 'realizado' && $a->goals_for !== null)<strong class="text-slate-800">{{ $a->goals_for }}–{{ $a->goals_against }}</strong>@endif</div>
    @endunless
</{{ $tag }}>
