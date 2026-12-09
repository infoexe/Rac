<x-gestao-layout title="Visão Geral">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($totals as $label => $value)
            <div class="card p-4"><div class="text-sm text-slate-500">{{ $label }}</div><div class="mt-1 text-3xl font-semibold tabular-nums">{{ $value }}</div></div>
        @endforeach
    </div>

    @if (count($conflicts))
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <div class="font-semibold">⚠ Alertas de conflito nos próximos 30 dias</div>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($conflicts as [$a, $b])
                    <li>{{ $a->starts_at->format('d/m') }}, {{ $a->field->name ?? 'Campo '.$a->field_id }}: {{ $a->label() }} ({{ $a->starts_at->format('H:i') }}–{{ $a->ends_at->format('H:i') }}) sobrepõe-se a {{ $b->label() }} ({{ $b->starts_at->format('H:i') }}–{{ $b->ends_at->format('H:i') }})</li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">✓ Sem conflitos de campo nos próximos 30 dias.</div>
    @endif

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        @foreach ($fields as $f)
            <div class="card p-4">
                <div class="flex items-center justify-between">
                    <div class="font-semibold">{{ $f['field']->name }}</div>
                    @if ($f['busy_now'])<span class="badge bg-red-100 text-red-700">● Ocupado agora</span>@else<span class="badge bg-emerald-100 text-emerald-700">● Livre agora</span>@endif
                </div>
                @foreach (['today' => 'Ocupação hoje', 'week' => 'Ocupação esta semana'] as $k => $l)
                    <div class="mt-3 flex justify-between text-xs text-slate-500"><span>{{ $l }}</span><span class="tabular-nums">{{ $f[$k] }}%</span></div>
                    <div class="mt-1 h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-brand-600" style="width: {{ $f[$k] }}%"></div></div>
                @endforeach
                <div class="mt-2 text-xs text-slate-500">{{ $f['count_today'] }} marcação(ões) hoje · janela 08:00–23:00</div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Hoje</h2><a href="{{ route('gestao.horarios') }}" class="text-sm text-brand-600 hover:underline">Horários →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($todayActs as $a) @include('partials.activity-row') @empty <li class="py-3 text-sm text-slate-500">Sem atividades marcadas para hoje.</li> @endforelse
            </ul>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Próximos jogos</h2><a href="{{ route('gestao.calendario', ['vista' => 'lista', 'tipo' => 'jogo']) }}" class="text-sm text-brand-600 hover:underline">Ver todos →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($upcomingGames as $a) @include('partials.activity-row', ['showDate' => true]) @empty <li class="py-3 text-sm text-slate-500">Sem jogos agendados.</li> @endforelse
            </ul>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Próximos treinos</h2><a href="{{ route('gestao.calendario', ['vista' => 'lista', 'tipo' => 'treino']) }}" class="text-sm text-brand-600 hover:underline">Ver todos →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($upcomingTrainings as $a) @include('partials.activity-row', ['showDate' => true]) @empty <li class="py-3 text-sm text-slate-500">Sem treinos agendados.</li> @endforelse
            </ul>
        </div>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="card p-4 lg:col-span-2">
            <h2 class="font-semibold">Atletas por escalão</h2>
            @php $max = max(1, $byGroup->max('athletes_count')); @endphp
            <table class="mt-3 w-full text-sm">
                <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-500"><th class="pb-2 font-semibold">Escalão</th><th class="pb-2 font-semibold">Equipas</th><th class="w-1/2 pb-2 font-semibold">Atletas</th></tr></thead>
                <tbody>
                @foreach ($byGroup as $g)
                    <tr>
                        <td class="py-1.5 pr-3">{{ $g->name }}</td>
                        <td class="py-1.5 tabular-nums text-slate-600">{{ $g->teams_count }}</td>
                        <td class="py-1.5"><div class="flex items-center gap-2">
                            <div class="h-3 rounded-r bg-brand-600" style="width: {{ max(0.5, $g->athletes_count / $max * 100) }}%"></div>
                            <span class="tabular-nums text-slate-700">{{ $g->athletes_count }}</span></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card space-y-3 p-4">
            <h2 class="font-semibold">Pendentes</h2>
            <a href="{{ route('gestao.atletas.index', ['inscricao' => 'pendente']) }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm hover:bg-slate-100">
                <span>Inscrições pendentes</span><span class="font-semibold tabular-nums">{{ $pendingReg }}</span></a>
            @if ($examsExpiring !== null)
                <a href="{{ route('gestao.atletas.index', ['exame' => 'expira']) }}" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm hover:bg-slate-100">
                    <span>Exames médicos a expirar (30 dias)</span><span class="font-semibold tabular-nums">{{ $examsExpiring }}</span></a>
            @endif
            <p class="text-xs text-slate-500">Os registos marcados como DEMO são fictícios e podem ser removidos em Sistema e cópias.</p>
        </div>
    </div>
</x-gestao-layout>
