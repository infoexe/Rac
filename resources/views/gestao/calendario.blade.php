@php
    use App\Support\Labels;
    $u = auth()->user();
    $qs = fn (array $over = []) => array_merge(request()->except(['vista', 'data']), ['vista' => $view, 'data' => $date->format('Y-m-d')], $over);
    $title = match ($view) {
        'dia' => $date->translatedFormat('l, j \d\e F Y'),
        'semana' => $from->format('d/m').' – '.$to->subDay()->format('d/m/Y'),
        'mes' => ucfirst($date->translatedFormat('F Y')),
        'lista' => 'Próximos 60 dias desde '.$date->format('d/m/Y'),
    };
@endphp
<x-gestao-layout title="Jogos e Treinos">
    <x-slot:actions>
        @if (in_array($u->role, ['admin', 'coordenador', 'treinador']))<a class="btn-primary" href="{{ route('gestao.marcacoes.create', ['data' => $date->format('Y-m-d')]) }}">+ Nova marcação</a>@endif
    </x-slot:actions>

    <div class="card mb-4 flex flex-wrap items-center gap-2 p-3">
        <div class="inline-flex rounded-lg border border-slate-300 p-0.5">
            @foreach (['dia' => 'Dia', 'semana' => 'Semana', 'mes' => 'Mês', 'lista' => 'Lista'] as $k => $l)
                <a href="{{ route('gestao.calendario', $qs(['vista' => $k])) }}" @class(['rounded-md px-3 py-1.5 text-sm', 'bg-brand-600 text-white' => $view === $k, 'text-slate-600' => $view !== $k])>{{ $l }}</a>
            @endforeach
        </div>
        <a class="btn-secondary px-2.5" href="{{ route('gestao.calendario', $qs(['data' => $prev->format('Y-m-d')])) }}">‹</a>
        <a class="btn-secondary" href="{{ route('gestao.calendario', $qs(['data' => now()->format('Y-m-d')])) }}">Hoje</a>
        <a class="btn-secondary px-2.5" href="{{ route('gestao.calendario', $qs(['data' => $next->format('Y-m-d')])) }}">›</a>
        <span class="font-semibold">{{ $title }}</span>
        <span class="ml-auto text-sm text-slate-500">{{ $acts->count() }} atividade(s)</span>
    </div>

    <form method="GET" class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-4 xl:grid-cols-7">
        <input type="hidden" name="vista" value="{{ $view }}"><input type="hidden" name="data" value="{{ $date->format('Y-m-d') }}">
        <div><label class="label">Tipo</label><select class="input" name="tipo"><option value="">Todos</option>@foreach (Labels::KINDS as $k => $l)<option value="{{ $k }}" @selected(request('tipo') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option>@foreach ($teams as $t)<option value="{{ $t->id }}" @selected(request('equipa') == $t->id)>{{ $t->shortName() }}</option>@endforeach</select></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option>@foreach ($groups as $g)<option value="{{ $g->id }}" @selected(request('escalao') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
        <div><label class="label">Treinador</label><select class="input" name="treinador"><option value="">Todos</option>@foreach ($staff as $s)<option value="{{ $s->id }}" @selected(request('treinador') == $s->id)>{{ $s->displayName() }}</option>@endforeach</select></div>
        <div><label class="label">Campo</label><select class="input" name="campo"><option value="">Todos</option>@foreach ($fields as $f)<option value="{{ $f->id }}" @selected(request('campo') == $f->id)>{{ $f->name }}</option>@endforeach</select></div>
        <div class="flex flex-col justify-end gap-1 text-sm">
            <label class="flex items-center gap-1.5"><input type="checkbox" class="rounded" name="cancelados" value="1" @checked(request('cancelados'))> Cancelados</label>
            @if ($u->isCoach())<label class="flex items-center gap-1.5"><input type="checkbox" class="rounded" name="minhas" value="1" @checked(request('minhas'))> Só as minhas equipas</label>@endif
        </div>
        <div class="flex items-end gap-2"><button class="btn-primary">Filtrar</button><a class="btn-ghost" href="{{ route('gestao.calendario', ['vista' => $view, 'data' => $date->format('Y-m-d')]) }}">Limpar</a></div>
    </form>

    @if ($view === 'mes')
        <div class="card overflow-hidden">
            <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-xs font-semibold uppercase text-slate-500">
                @foreach (['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'] as $d)<div class="py-2">{{ $d }}</div>@endforeach
            </div>
            <div class="grid grid-cols-7">
                @for ($d = $from; $d < $to; $d = $d->addDay())
                    @php $list = $byDay[$d->format('Y-m-d')] ?? collect(); @endphp
                    <div @class(['min-h-28 border-b border-r border-slate-100 p-1.5', 'bg-slate-50/70 text-slate-400' => $d->month !== $date->month, 'bg-brand-50/60' => $d->isToday()])>
                        <a href="{{ route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')])) }}" @class(['text-xs font-semibold', 'rounded-full bg-brand-600 px-1.5 text-white' => $d->isToday()])>{{ $d->day }}</a>
                        <div class="mt-1 space-y-1">
                            @foreach ($list->take(3) as $a) @include('partials.activity-chip', ['compact' => true]) @endforeach
                            @if ($list->count() > 3)<a class="block text-xs text-brand-700" href="{{ route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')])) }}">+{{ $list->count() - 3 }} mais</a>@endif
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    @elseif ($view === 'semana')
        <div class="grid gap-3 md:grid-cols-7">
            @for ($d = $from; $d < $to; $d = $d->addDay())
                <div @class(['card min-h-40 p-2', 'ring-2 ring-brand-300' => $d->isToday()])>
                    <a href="{{ route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')])) }}" class="mb-2 block text-sm font-semibold">{{ ucfirst($d->translatedFormat('D')) }} {{ $d->format('d/m') }}</a>
                    <div class="space-y-1.5">@forelse ($byDay[$d->format('Y-m-d')] ?? [] as $a) @include('partials.activity-chip') @empty <p class="text-xs text-slate-400">—</p> @endforelse</div>
                </div>
            @endfor
        </div>
    @elseif ($view === 'dia')
        <div class="card divide-y divide-slate-100">
            @forelse ($acts as $a)
                <div class="flex items-center gap-4 p-3">
                    <div class="w-24 text-sm tabular-nums">{{ $a->starts_at->format('H:i') }}–{{ $a->ends_at->format('H:i') }}</div>
                    <div class="flex-1">@include('partials.activity-chip')</div>
                    <div class="w-40 text-sm text-slate-600">{{ $a->coach?->displayName() ?? '' }}</div>
                </div>
            @empty <p class="p-6 text-center text-slate-500">Sem atividades neste dia.</p> @endforelse
        </div>
    @else
        <div class="card overflow-x-auto">
            <table class="table-base">
                <thead><tr><th>Data</th><th>Hora</th><th>Tipo</th><th>Equipa</th><th>Adversário / título</th><th>Local</th><th>Resultado</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                @forelse ($acts as $a)
                    <tr>
                        <td class="whitespace-nowrap">{{ $a->starts_at->translatedFormat('D, d/m/Y') }}</td>
                        <td class="tabular-nums">{{ $a->starts_at->format('H:i') }}@unless ($a->time_confirmed)<span class="text-amber-700" title="Hora não confirmada">*</span>@endunless</td>
                        <td>{{ $a->kindLabel() }}</td><td>{{ $a->team?->shortName() ?? '—' }}@if ($a->is_demo) <span class="badge bg-amber-100 text-amber-800">DEMO</span>@endif</td>
                        <td>{{ $a->kind === 'jogo' ? ($a->opponent ?? '—').($a->home_away ? ' ('.$a->home_away.')' : '') : ($a->title ?? '—') }}</td>
                        <td>{{ $a->place() }}</td>
                        <td class="tabular-nums">{{ $a->goals_for !== null ? $a->goals_for.'–'.$a->goals_against : '' }}</td>
                        <td>{{ Labels::STATUSES[$a->status] }}</td>
                        <td>@if (\App\Services\ActivityService::canEdit($u, $a->kind, $a->team_id))<a class="text-brand-700" href="{{ route('gestao.marcacoes.edit', $a) }}">Editar</a>@endif</td>
                    </tr>
                @empty <tr><td colspan="9" class="py-6 text-center text-slate-500">Sem atividades.</td></tr> @endforelse
                </tbody>
            </table>
            <p class="p-3 text-xs text-slate-500">* Hora não publicada nas fontes consultadas; a confirmar.</p>
        </div>
    @endif
</x-gestao-layout>
