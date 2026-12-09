<div class="overflow-x-auto">
<table class="table-base mt-2">
    <thead><tr><th>Data</th><th>Utilizador</th><th>Evento</th><th>Detalhes</th><th>IP</th></tr></thead>
    <tbody>
    @forelse ($logs as $l)
        <tr><td class="whitespace-nowrap tabular-nums">{{ $l->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $l->user->name ?? $l->email ?? '—' }}</td>
            <td @class(['text-red-700' => $l->event === 'login_falhado'])>{{ \App\Support\Labels::EVENTS[$l->event] ?? $l->event }}</td>
            <td class="max-w-md truncate text-xs text-slate-600">{{ $l->details ? collect($l->details)->map(fn ($v, $k) => $k.': '.(is_array($v) ? implode(', ', $v) : var_export($v, true)))->implode(' · ') : '' }}</td>
            <td class="text-xs text-slate-500">{{ $l->ip }}</td></tr>
    @empty <tr><td colspan="5" class="text-slate-500">Sem registos.</td></tr> @endforelse
    </tbody>
</table>
</div>
