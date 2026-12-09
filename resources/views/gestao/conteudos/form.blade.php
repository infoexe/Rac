@php use App\Support\Labels; @endphp
<x-gestao-layout :title="$t['label'].' · '.($item->exists ? 'Editar' : 'Adicionar')">
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('gestao.conteudos.update', [$t['key'], $item->id]) : route('gestao.conteudos.store', $t['key']) }}" class="card max-w-3xl space-y-4 p-5">
        @csrf @if ($item->exists) @method('PUT') @endif
        @foreach ($t['fields'] as $f)
            @php [$name, $label, $kind] = $f; $opt = $f[3] ?? []; $val = old($name, $item->{$name}); @endphp
            <div>
                @if ($kind === 'bool')
                    <input type="hidden" name="{{ $name }}" value="0">
                    <label class="flex items-start gap-2 text-sm"><input type="checkbox" class="mt-0.5 rounded" name="{{ $name }}" value="1" @checked($val)> {{ $label }}</label>
                @else
                    <label class="label" for="{{ $name }}">{{ $label }}@if (! empty($opt['required'])) *@endif</label>
                    @switch($kind)
                        @case('textarea') <textarea class="input" id="{{ $name }}" name="{{ $name }}" rows="4">{{ $val }}</textarea> @break
                        @case('richtext') <textarea class="input" id="{{ $name }}" name="{{ $name }}" rows="12">{{ $val }}</textarea><p class="mt-1 text-xs text-slate-500">Separe parágrafos com uma linha em branco.</p> @break
                        @case('date') <input class="input" type="date" id="{{ $name }}" name="{{ $name }}" value="{{ $val instanceof \DateTimeInterface ? $val->format('Y-m-d') : $val }}"> @break
                        @case('number') <input class="input w-40" type="number" id="{{ $name }}" name="{{ $name }}" value="{{ $val }}"> @break
                        @case('url') <input class="input" type="url" id="{{ $name }}" name="{{ $name }}" value="{{ $val }}" placeholder="https://"> @break
                        @case('select') <select class="input" id="{{ $name }}" name="{{ $name }}">@foreach ($opt['options'] as $k => $l)<option value="{{ $k }}" @selected($val === $k)>{{ $l }}</option>@endforeach</select> @break
                        @case('status') <select class="input" id="{{ $name }}" name="{{ $name }}">@foreach (Labels::VERIFY as $k => $l)<option value="{{ $k }}" @selected(($val ?? 'por_confirmar') === $k)>{{ $l }}</option>@endforeach</select>
                            <p class="mt-1 text-xs text-slate-500">Só “Confirmado” e “Fonte única” aparecem no site.</p> @break
                        @case('image')
                            @if ($item->{$name})<img src="{{ asset('storage/'.$item->{$name}) }}" class="mb-2 h-24 rounded-lg object-cover" alt=""><label class="mb-2 flex items-center gap-2 text-xs"><input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded"> Remover</label>@endif
                            <input class="input" type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*"> @break
                        @default <input class="input" id="{{ $name }}" name="{{ $name }}" value="{{ $val }}" @required(! empty($opt['required']))>
                    @endswitch
                @endif
            </div>
        @endforeach
        <div class="flex gap-2"><button class="btn-primary">Gravar</button><a class="btn-ghost" href="{{ route('gestao.conteudos.index', $t['key']) }}">Cancelar</a></div>
    </form>
</x-gestao-layout>
