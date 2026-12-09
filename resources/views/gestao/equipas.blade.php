@php $m = auth()->user()->isManager(); @endphp
<x-gestao-layout title="Equipas e Escalões">
<div x-data="{ t: null, blank: { id: null, name: '', age_group_id: '', season: '2026/27', gender: 'masculino', competition: '', color: '#1d4ed8', public_description: '', show_on_site: true, active: true } }">
    @if ($m)<button class="btn-primary mb-4" @click="t = { ...blank }">+ Nova equipa</button>@endif
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Equipa</th><th>Escalão</th><th>Época</th><th>Competição</th><th>Treinador principal</th><th>Atletas</th><th>Site</th>@if ($m)<th></th>@endif</tr></thead>
            <tbody>
            @foreach ($teams as $team)
                <tr @class(['opacity-50' => ! $team->active])>
                    <td><span class="mr-2 inline-block h-3 w-3 rounded-full align-middle" style="background: {{ $team->color }}"></span><span class="font-medium">{{ $team->shortName() }}</span>
                        @if ($team->is_demo)<span class="badge bg-amber-100 text-amber-800">DEMO</span>@endif @unless ($team->active)<span class="badge bg-slate-200">Inativa</span>@endunless</td>
                    <td>{{ $team->ageGroup->name ?? '—' }}</td><td>{{ $team->season }}</td><td>{{ $team->competition ?? '—' }}</td>
                    <td>{{ $team->headCoach()?->displayName() ?? '—' }}</td>
                    <td class="tabular-nums"><a class="text-brand-700 hover:underline" href="{{ route('gestao.atletas.index', ['equipa' => $team->id]) }}">{{ $team->athletes_count }}</a></td>
                    <td>{{ $team->show_on_site ? 'Sim' : 'Não' }}</td>
                    @if ($m)<td class="whitespace-nowrap"><button class="text-sm text-brand-700" @click="t = @js($team->only(['id', 'name', 'age_group_id', 'season', 'gender', 'competition', 'color', 'public_description', 'show_on_site', 'active']))">Editar</button>
                        <form method="POST" action="{{ route('gestao.equipas.destroy', $team) }}" class="inline" onsubmit="return confirm('Eliminar (ou desativar) esta equipa?')">@csrf @method('DELETE')<button class="ml-2 text-sm text-red-600">Eliminar</button></form></td>@endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="mt-8 mb-3 text-lg font-semibold">Escalões</h2>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>Ordem</th><th>Nome</th><th>Abreviatura</th><th>Categoria</th><th>Idades</th><th>Equipas</th>@if ($m)<th></th>@endif</tr></thead>
            <tbody>
            @foreach ($groups as $g)
                <tr>
                    @if ($m)
                        <td><input form="grp-{{ $g->id }}" class="input w-16" name="sort_order" type="number" value="{{ $g->sort_order }}"></td>
                        <td><input form="grp-{{ $g->id }}" class="input" name="name" value="{{ $g->name }}" required></td>
                        <td><input form="grp-{{ $g->id }}" class="input w-24" name="short_name" value="{{ $g->short_name }}"></td>
                        <td><select form="grp-{{ $g->id }}" class="input" name="category"><option value="formacao" @selected($g->category === 'formacao')>Formação</option><option value="senior" @selected($g->category === 'senior')>Sénior</option></select></td>
                        <td class="whitespace-nowrap"><input form="grp-{{ $g->id }}" class="input inline w-16" name="min_age" type="number" value="{{ $g->min_age }}"> – <input form="grp-{{ $g->id }}" class="input inline w-16" name="max_age" type="number" value="{{ $g->max_age }}"></td>
                        <td class="tabular-nums">{{ $g->teams_count }}</td>
                        <td><button form="grp-{{ $g->id }}" class="btn-secondary">Gravar</button></td>
                    @else
                        <td>{{ $g->sort_order }}</td><td>{{ $g->name }}</td><td>{{ $g->short_name }}</td><td>{{ $g->category === 'senior' ? 'Sénior' : 'Formação' }}</td><td>{{ $g->min_age }}–{{ $g->max_age }}</td><td>{{ $g->teams_count }}</td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @if ($m)
        @foreach ($groups as $g)<form id="grp-{{ $g->id }}" method="POST" action="{{ route('gestao.equipas.escaloes.update', $g) }}">@csrf @method('PUT')</form>@endforeach
        <form method="POST" action="{{ route('gestao.equipas.escaloes.store') }}" class="card mt-3 flex flex-wrap items-end gap-2 p-3">@csrf
            <div><label class="label">Novo escalão</label><input class="input" name="name" required placeholder="Ex.: Sub-23"></div>
            <div><label class="label">Abreviatura</label><input class="input w-24" name="short_name"></div>
            <div><label class="label">Categoria</label><select class="input" name="category"><option value="formacao">Formação</option><option value="senior">Sénior</option></select></div>
            <div><label class="label">Ordem</label><input class="input w-20" type="number" name="sort_order" value="{{ $groups->max('sort_order') + 1 }}"></div>
            <button class="btn-secondary">Adicionar</button>
        </form>

        <template x-if="t">
            <div class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" @click.self="t = null">
                <form method="POST" enctype="multipart/form-data" :action="t.id ? '{{ url('gestao/equipas') }}/' + t.id : '{{ route('gestao.equipas.store') }}'" class="card grid w-full max-w-xl gap-3 p-5 sm:grid-cols-2">
                    @csrf <template x-if="t.id"><input type="hidden" name="_method" value="PUT"></template>
                    <h2 class="text-lg font-semibold sm:col-span-2" x-text="t.id ? 'Editar equipa' : 'Nova equipa'"></h2>
                    <div class="sm:col-span-2"><label class="label">Nome *</label><input class="input" name="name" x-model="t.name" required></div>
                    <div><label class="label">Escalão</label><select class="input" name="age_group_id" x-model="t.age_group_id"><option value="">—</option>@foreach ($groups as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach</select></div>
                    <div><label class="label">Época *</label><input class="input" name="season" x-model="t.season" required></div>
                    <div><label class="label">Género</label><select class="input" name="gender" x-model="t.gender"><option value="masculino">Masculino</option><option value="feminino">Feminino</option><option value="misto">Misto</option></select></div>
                    <div><label class="label">Cor na grelha</label><input class="input h-10" type="color" name="color" x-model="t.color"></div>
                    <div class="sm:col-span-2"><label class="label">Competição</label><input class="input" name="competition" x-model="t.competition"></div>
                    <div class="sm:col-span-2"><label class="label">Descrição pública</label><textarea class="input" rows="3" name="public_description" x-model="t.public_description"></textarea></div>
                    <div class="sm:col-span-2"><label class="label">Fotografia de equipa (site)</label><input class="input" type="file" name="photo" accept="image/*">
                        <p class="mt-1 text-xs text-slate-500">Publique apenas com autorização de todos os atletas/encarregados de educação.</p></div>
                    <input type="hidden" name="show_on_site" value="0"><input type="hidden" name="active" value="0">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="show_on_site" value="1" x-model="t.show_on_site"> Mostrar no site</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="active" value="1" x-model="t.active"> Ativa</label>
                    <div class="flex gap-2 sm:col-span-2"><button class="btn-primary">Gravar</button><button type="button" class="btn-ghost" @click="t = null">Cancelar</button></div>
                </form>
            </div>
        </template>
    @endif
</div>
</x-gestao-layout>
