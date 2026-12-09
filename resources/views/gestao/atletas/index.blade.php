@php use App\Support\Labels; $u = auth()->user(); $q = request()->query(); @endphp
<x-gestao-layout title="Atletas">
    <x-slot:actions>
        <a class="btn-secondary" href="{{ route('gestao.atletas.excel', $q) }}">Exportar Excel</a>
        <a class="btn-secondary" href="{{ route('gestao.atletas.pdf', $q) }}">Exportar PDF</a>
        @if ($u->isManager())
            <a class="btn-secondary" href="{{ route('gestao.atletas.importar') }}">Importar</a>
            <a class="btn-primary" href="{{ route('gestao.atletas.create') }}">+ Novo atleta</a>
        @endif
    </x-slot:actions>

    <form class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-3 xl:grid-cols-7" method="GET">
        <div class="col-span-2"><label class="label">Pesquisar</label><input class="input" name="q" value="{{ request('q') }}" placeholder="Nome ou nº federação"></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option>
            @foreach ($groups as $g)<option value="{{ $g->id }}" @selected(request('escalao') == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option>
            @foreach ($teams as $t)<option value="{{ $t->id }}" @selected(request('equipa') == $t->id)>{{ $t->shortName() }}</option>@endforeach</select></div>
        <div><label class="label">Posição</label><select class="input" name="posicao"><option value="">Todas</option>
            @foreach (Labels::POSITIONS as $p)<option @selected(request('posicao') === $p)>{{ $p }}</option>@endforeach</select></div>
        <div><label class="label">Inscrição</label><select class="input" name="inscricao"><option value="">Todas</option>
            @foreach (Labels::REGISTRATION as $k => $l)<option value="{{ $k }}" @selected(request('inscricao') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="flex items-end gap-2">
            <label class="flex items-center gap-1.5 pb-2 text-sm text-slate-600"><input type="checkbox" name="arquivo" value="1" @checked(request('arquivo') === '1') class="rounded"> Arquivados</label>
        </div>
        <div class="col-span-full flex gap-2"><button class="btn-primary">Filtrar</button><a class="btn-ghost" href="{{ route('gestao.atletas.index') }}">Limpar</a>
            <span class="ml-auto self-center text-sm text-slate-500">{{ $athletes->total() }} atleta(s)</span></div>
    </form>

    @unless ($u->canSeePersonalData())
        <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-600">Perfil Consulta: os contactos e dados dos encarregados de educação estão ocultos.</div>
    @endunless

    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th></th><th>Nome</th><th>Idade</th><th>Escalão</th><th>Equipa</th><th>Posição</th><th>Nº FPF</th><th>Inscrição</th>@if ($u->canSeePersonalData())<th>Encarregado / Contacto</th>@endif</tr></thead>
            <tbody>
            @forelse ($athletes as $a)
                <tr class="hover:bg-slate-50">
                    <td class="w-10">@if ($a->photo_path)<img src="{{ route('gestao.atletas.foto', $a) }}" class="h-8 w-8 rounded-full object-cover" alt="">@else<div class="grid h-8 w-8 place-items-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">{{ mb_substr(str_replace('[DEMO] ', '', $a->full_name), 0, 1) }}</div>@endif</td>
                    <td><a href="{{ route('gestao.atletas.show', $a) }}" class="font-medium text-brand-700 hover:underline">{{ str_replace('[DEMO] ', '', $a->full_name) }}</a>
                        @if ($a->is_demo)<span class="badge ml-1 bg-amber-100 text-amber-800">DEMO</span>@endif
                        @if ($a->isMinor() && ! $a->consent_data)<span class="badge ml-1 bg-red-100 text-red-700" title="Menor sem consentimento de tratamento de dados registado">sem consentimento</span>@endif</td>
                    <td class="tabular-nums">{{ $a->age() ?? '—' }}</td>
                    <td>{{ $a->ageGroup->name ?? '—' }}</td>
                    <td>{{ $a->team?->shortName() ?? '—' }}</td>
                    <td>{{ $a->position ?? '—' }}</td>
                    <td class="tabular-nums">{{ $a->federation_number ?? '—' }}</td>
                    <td>@include('gestao.atletas.status', ['s' => $a->registration_status])</td>
                    @if ($u->canSeePersonalData())<td class="text-xs text-slate-600">{{ $a->guardian_name ?? '' }}<br>{{ $a->guardian_phone ?? $a->phone }}</td>@endif
                </tr>
            @empty
                <tr><td colspan="9" class="py-8 text-center text-slate-500">Nenhum atleta encontrado com estes filtros.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $athletes->links() }}</div>
</x-gestao-layout>
