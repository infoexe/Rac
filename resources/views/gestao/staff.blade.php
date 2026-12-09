@php use App\Support\Labels; $u = auth()->user(); $m = $u->isManager(); @endphp
<x-gestao-layout title="Equipas Técnicas">
<div x-data="{ edit: null, blank: { id: null, full_name: '', email: '', phone: '', qualification: '', license_number: '', notes: '', show_on_site: false, active: true } }">
    <form class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-6" method="GET">
        <div class="col-span-2"><label class="label">Pesquisar</label><input class="input" name="q" value="{{ request('q') }}" placeholder="Nome"></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option>
            @foreach ($teams as $t)<option value="{{ $t->id }}" @selected(request('equipa') == $t->id)>{{ $t->shortName() }}</option>@endforeach</select></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option>
            @foreach ($groups as $g)<option value="{{ $g->id }}" @selected(request('escalao') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
        <div><label class="label">Função</label><select class="input" name="funcao"><option value="">Todas</option>
            @foreach (Labels::STAFF_ROLES as $k => $l)<option value="{{ $k }}" @selected(request('funcao') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="flex items-end gap-2"><label class="flex items-center gap-1.5 pb-2 text-sm"><input type="checkbox" name="inativos" value="1" class="rounded" @checked(request('inativos'))> Inativos</label><button class="btn-primary">Filtrar</button></div>
    </form>
    @if ($m)<div class="mb-4"><button class="btn-primary" @click="edit = { ...blank }">+ Novo técnico</button></div>@endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($staff as $s)
            <div @class(['card p-4', 'opacity-60' => ! $s->active])>
                <div class="flex items-start gap-3">
                    @if ($s->photo_path)<img src="{{ asset('storage/'.$s->photo_path) }}" class="h-12 w-12 rounded-full object-cover" alt="">
                    @else<div class="grid h-12 w-12 place-items-center rounded-full bg-brand-100 font-semibold text-brand-700">{{ mb_substr($s->displayName(), 0, 1) }}</div>@endif
                    <div class="min-w-0 flex-1">
                        <div class="font-semibold">{{ $s->displayName() }}
                            @if ($s->is_demo)<span class="badge bg-amber-100 text-amber-800">DEMO</span>@endif
                            @unless ($s->active)<span class="badge bg-slate-200">Inativo</span>@endunless
                            @if ($s->user)<span class="badge bg-brand-50 text-brand-700" title="Tem conta na plataforma">conta</span>@endif</div>
                        <div class="text-xs text-slate-500">{{ $s->qualification }}@if ($s->license_number) · Licença {{ $s->license_number }}@endif</div>
                        @if ($personal && ($s->email || $s->phone))<div class="mt-0.5 text-xs text-slate-600">{{ $s->email }} {{ $s->phone }}</div>@endif
                    </div>
                    @if ($m)<button class="btn-ghost px-2 text-xs" @click="edit = @js($s->only(['id', 'full_name', 'email', 'phone', 'qualification', 'license_number', 'notes', 'show_on_site', 'active']))">Editar</button>@endif
                </div>
                <ul class="mt-3 space-y-1 text-sm">
                    @forelse ($s->teams as $t)
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full" style="background: {{ $t->color }}"></span>
                            <span class="flex-1"><strong>{{ Labels::STAFF_ROLES[$t->pivot->role] ?? $t->pivot->role }}</strong> · {{ $t->shortName() }}</span>
                            @if ($m)<form method="POST" action="{{ route('gestao.staff.unassign', $s) }}">@csrf @method('DELETE')<input type="hidden" name="team_id" value="{{ $t->id }}"><input type="hidden" name="role" value="{{ $t->pivot->role }}"><button class="text-xs text-red-600" title="Remover função">✕</button></form>@endif</li>
                    @empty <li class="text-slate-500">Sem equipa atribuída.</li> @endforelse
                    @if ($s->ageGroups->count())<li class="text-slate-600">Coordena: {{ $s->ageGroups->pluck('name')->join(', ') }}</li>@endif
                </ul>
                @if ($m)
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer text-brand-700">Atribuir função / coordenação</summary>
                        <form method="POST" action="{{ route('gestao.staff.assign', $s) }}" class="mt-2 flex gap-2">@csrf
                            <select class="input" name="team_id" required>@foreach ($teams as $t)<option value="{{ $t->id }}">{{ $t->shortName() }}</option>@endforeach</select>
                            <select class="input" name="role">@foreach (Labels::STAFF_ROLES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
                            <button class="btn-secondary">OK</button></form>
                        <form method="POST" action="{{ route('gestao.staff.coordinate', $s) }}" class="mt-2">@csrf
                            <div class="flex flex-wrap gap-x-3 gap-y-1">@foreach ($groups as $g)<label class="flex items-center gap-1 text-xs"><input type="checkbox" class="rounded" name="age_groups[]" value="{{ $g->id }}" @checked($s->ageGroups->contains($g))>{{ $g->name }}</label>@endforeach</div>
                            <button class="btn-secondary mt-2">Gravar escalões coordenados</button></form>
                    </details>
                @endif
            </div>
        @empty
            <p class="text-slate-500">Nenhum técnico encontrado.</p>
        @endforelse
    </div>

    @if ($m)
    <template x-if="edit">
        <div class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" @click.self="edit = null">
            <form method="POST" enctype="multipart/form-data" :action="edit.id ? '{{ url('gestao/equipas-tecnicas') }}/' + edit.id : '{{ route('gestao.staff.store') }}'" class="card grid w-full max-w-xl gap-3 p-5 sm:grid-cols-2">
                @csrf <template x-if="edit.id"><input type="hidden" name="_method" value="PUT"></template>
                <h2 class="text-lg font-semibold sm:col-span-2" x-text="edit.id ? 'Editar técnico' : 'Novo técnico'"></h2>
                <div class="sm:col-span-2"><label class="label">Nome completo *</label><input class="input" name="full_name" x-model="edit.full_name" required></div>
                <div><label class="label">Email</label><input class="input" type="email" name="email" x-model="edit.email"></div>
                <div><label class="label">Telefone</label><input class="input" name="phone" x-model="edit.phone"></div>
                <div><label class="label">Habilitação / grau</label><input class="input" name="qualification" x-model="edit.qualification" placeholder="Ex.: UEFA B"></div>
                <div><label class="label">Nº licença</label><input class="input" name="license_number" x-model="edit.license_number"></div>
                <template x-if="!edit.id"><div class="contents">
                    <div><label class="label">Equipa</label><select class="input" name="team_id"><option value="">—</option>@foreach ($teams as $t)<option value="{{ $t->id }}">{{ $t->shortName() }}</option>@endforeach</select></div>
                    <div><label class="label">Função</label><select class="input" name="role">@foreach (Labels::STAFF_ROLES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                </div></template>
                <div class="sm:col-span-2"><label class="label">Fotografia</label><input class="input" type="file" name="photo" accept="image/*"></div>
                <div class="sm:col-span-2"><label class="label">Notas</label><textarea class="input" name="notes" rows="2" x-model="edit.notes"></textarea></div>
                <input type="hidden" name="show_on_site" value="0"><input type="hidden" name="active" value="0">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="show_on_site" value="1" x-model="edit.show_on_site"> Mostrar no site (nome e função)</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="active" value="1" x-model="edit.active"> Ativo</label>
                <div class="flex gap-2 sm:col-span-2"><button class="btn-primary">Gravar</button><button type="button" class="btn-ghost" @click="edit = null">Cancelar</button></div>
            </form>
        </div>
    </template>
    @endif
</div>
</x-gestao-layout>
