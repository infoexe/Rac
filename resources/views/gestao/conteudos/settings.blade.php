@php use App\Support\Labels; @endphp
<x-gestao-layout :title="'Conteúdos · '.$label">
    <x-slot:actions><a class="btn-ghost" href="{{ route('gestao.conteudos.home') }}">← Conteúdos</a></x-slot:actions>
    <form method="POST" enctype="multipart/form-data" class="card max-w-3xl space-y-4 p-5">
        @csrf @method('PUT')
        @foreach ($fields as $k => [$l, $kind])
            @php $val = old($k, $values[$k] ?? ''); @endphp
            <div>
                <label class="label" for="{{ $k }}">{{ $l }}</label>
                @switch($kind)
                    @case('textarea') <textarea class="input" id="{{ $k }}" name="{{ $k }}" rows="4">{{ $val }}</textarea> @break
                    @case('richtext') <textarea class="input" id="{{ $k }}" name="{{ $k }}" rows="12">{{ $val }}</textarea> @break
                    @case('date') <input class="input w-56" type="date" id="{{ $k }}" name="{{ $k }}" value="{{ $val }}"> @break
                    @case('status') <select class="input" id="{{ $k }}" name="{{ $k }}">@foreach (Labels::VERIFY as $s => $sl)<option value="{{ $s }}" @selected(($val ?: 'por_confirmar') === $s)>{{ $sl }}</option>@endforeach</select> @break
                    @case('pairs') <textarea class="input font-mono" id="{{ $k }}" name="{{ $k }}" rows="5">{{ is_array($val) ? collect($val)->map(fn ($p) => $p['label'].' | '.$p['value'])->implode("\n") : $val }}</textarea> @break
                    @case('image')
                        @if (! empty($values[$k]))<img src="{{ asset('storage/'.$values[$k]) }}" class="mb-2 h-24 rounded-lg object-cover" alt=""><label class="mb-2 flex items-center gap-2 text-xs"><input type="checkbox" name="remove_{{ $k }}" value="1" class="rounded"> Remover</label>@endif
                        <input class="input" type="file" id="{{ $k }}" name="{{ $k }}" accept="image/*"> @break
                    @default <input class="input" id="{{ $k }}" name="{{ $k }}" value="{{ $val }}">
                @endswitch
            </div>
        @endforeach
        <button class="btn-primary">Gravar</button>
    </form>
</x-gestao-layout>
