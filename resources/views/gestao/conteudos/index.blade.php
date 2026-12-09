@php use App\Support\Labels; @endphp
<x-gestao-layout :title="$t['label']">
    <x-slot:actions><a class="btn-ghost" href="{{ route('gestao.conteudos.home') }}">← Conteúdos</a><a class="btn-primary" href="{{ route('gestao.conteudos.create', $t['key']) }}">+ Adicionar</a></x-slot:actions>
    <form class="card mb-4 flex flex-wrap items-end gap-3 p-3">
        <div><label class="label">Pesquisar</label><input class="input" name="q" value="{{ request('q') }}"></div>
        @if (collect($t['fields'])->contains(fn ($f) => $f[2] === 'status'))
            <div><label class="label">Verificação</label><select class="input" name="estado"><option value="">Todos</option>@foreach (Labels::VERIFY as $k => $l)<option value="{{ $k }}" @selected(request('estado') === $k)>{{ $l }}</option>@endforeach</select></div>
        @endif
        <button class="btn-primary">Filtrar</button>
    </form>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr>@foreach ($t['list'] as $l)<th>{{ $l }}</th>@endforeach<th></th></tr></thead>
            <tbody>
            @forelse ($items as $it)
                <tr>
                    @foreach ($t['list'] as $k => $l)
                        @php $v = $it->{$k}; @endphp
                        <td class="max-w-sm truncate">
                            @if ($k === 'status' && isset(Labels::VERIFY[$v]))
                                <span @class(['badge', 'bg-emerald-100 text-emerald-800' => in_array($v, Labels::PUBLIC_STATUSES), 'bg-amber-100 text-amber-800' => $v === 'por_confirmar', 'bg-slate-200' => in_array($v, ['desatualizado', 'rejeitado'])])>{{ Labels::VERIFY[$v] }}</span>
                            @elseif (is_bool($v)){{ $v ? 'Sim' : 'Não' }}
                            @elseif ($v instanceof \DateTimeInterface){{ $v->format('d/m/Y') }}
                            @else{{ $v }}@endif
                            @if ($loop->first && $it->is_demo)<span class="badge bg-amber-100 text-amber-800">DEMO</span>@endif
                        </td>
                    @endforeach
                    <td class="whitespace-nowrap"><a class="text-brand-700" href="{{ route('gestao.conteudos.edit', [$t['key'], $it->id]) }}">Editar</a>
                        <form method="POST" action="{{ route('gestao.conteudos.destroy', [$t['key'], $it->id]) }}" class="inline" onsubmit="return confirm('Eliminar?')">@csrf @method('DELETE')<button class="ml-2 text-red-600">Eliminar</button></form></td>
                </tr>
            @empty <tr><td colspan="9" class="py-6 text-center text-slate-500">Sem registos.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-gestao-layout>
