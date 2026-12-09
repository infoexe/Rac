@php use App\Support\Labels; $editing = $a->exists; @endphp
<x-gestao-layout :title="$editing ? 'Editar marcação' : 'Nova marcação'">
    <form method="POST" action="{{ $editing ? route('gestao.marcacoes.update', $a) : route('gestao.marcacoes.store') }}" class="card max-w-3xl p-5"
          x-data="{ kind: @js(old('kind', $a->kind)), field: @js((string) old('field_id', $a->field_id ?? '')), status: @js(old('status', $a->status)) }">
        @csrf @if ($editing) @method('PUT') @endif
        @if ($a->is_demo)<div class="mb-4 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800">Marcação de demonstração.</div>@endif
        @if ($a->source_url)<div class="mb-4 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-600">Fonte: <a class="underline" href="{{ $a->source_url }}" target="_blank" rel="noopener">{{ $a->source_url }}</a>@unless ($a->time_confirmed) · hora não confirmada @endunless</div>@endif
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label">Tipo</label><select class="input" name="kind" x-model="kind">@foreach ($kinds as $k)<option value="{{ $k }}">{{ Labels::KINDS[$k] }}</option>@endforeach</select></div>
            <div x-show="kind !== 'bloqueio'"><label class="label">Equipa</label><select class="input" name="team_id"><option value="">—</option>
                @foreach ($teams as $t)<option value="{{ $t->id }}" @selected(old('team_id', $a->team_id) == $t->id)>{{ $t->shortName() }}</option>@endforeach</select></div>
            <div x-show="kind === 'bloqueio' || kind === 'evento'"><label class="label">Título / motivo</label><input class="input" name="title" value="{{ old('title', $a->title) }}"></div>
            <div x-show="kind !== 'bloqueio'"><label class="label">Treinador responsável</label><select class="input" name="coach_id"><option value="">—</option>
                @foreach ($staff as $s)<option value="{{ $s->id }}" @selected(old('coach_id', $a->coach_id) == $s->id)>{{ $s->displayName() }}</option>@endforeach</select></div>
            <div><label class="label">Campo</label><select class="input" name="field_id" x-model="field">
                @foreach ($fields as $f)<option value="{{ $f->id }}">{{ $f->name }}</option>@endforeach
                <option value="" x-show="kind === 'jogo' || kind === 'evento'">Fora do complexo</option></select></div>
            <div x-show="field === ''"><label class="label">Local</label><input class="input" name="location" value="{{ old('location', $a->location) }}"></div>
            <div><label class="label">Data</label><input class="input" type="date" name="date" value="{{ old('date', $a->starts_at?->format('Y-m-d')) }}" required></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label">Início</label><input class="input" type="time" step="900" name="start" value="{{ old('start', $a->starts_at?->format('H:i')) }}" required></div>
                <div><label class="label">Fim</label><input class="input" type="time" step="900" name="end" value="{{ old('end', $a->ends_at?->format('H:i')) }}" required></div>
            </div>
            <template x-if="kind === 'jogo'"><div class="contents">
                <div><label class="label">Adversário</label><input class="input" name="opponent" value="{{ old('opponent', $a->opponent) }}"></div>
                <div><label class="label">Competição</label><input class="input" name="competition" value="{{ old('competition', $a->competition) }}"></div>
                <div><label class="label">Casa / Fora</label><select class="input" name="home_away">@foreach (['casa' => 'Casa', 'fora' => 'Fora', 'neutro' => 'Neutro'] as $k => $l)<option value="{{ $k }}" @selected(old('home_away', $a->home_away) === $k)>{{ $l }}</option>@endforeach</select></div>
                <div class="grid grid-cols-2 gap-3" x-show="status === 'realizado'">
                    <div><label class="label">Golos RAC</label><input class="input" type="number" min="0" name="goals_for" value="{{ old('goals_for', $a->goals_for) }}"></div>
                    <div><label class="label">Golos adversário</label><input class="input" type="number" min="0" name="goals_against" value="{{ old('goals_against', $a->goals_against) }}"></div>
                </div>
            </div></template>
            <div><label class="label">Estado</label><select class="input" name="status" x-model="status">@foreach (Labels::STATUSES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
            @unless ($editing)
                <div><label class="label">Repetir semanalmente até</label><input class="input" type="date" name="repeat_until" value="{{ old('repeat_until') }}">
                    <label class="mt-1 flex items-center gap-2 text-xs text-slate-600"><input type="hidden" name="skip_conflicting" value="0"><input type="checkbox" class="rounded" name="skip_conflicting" value="1"> Ignorar as datas em conflito (cria as restantes)</label></div>
            @endunless
            <div class="sm:col-span-2"><label class="label">Notas</label><textarea class="input" name="notes" rows="3">{{ old('notes', $a->notes) }}</textarea></div>
        </div>
        <p class="mt-3 text-xs text-slate-500">A disponibilidade do campo é validada ao gravar. Se houver sobreposição, a marcação não é gravada e é indicado o conflito.</p>
        <div class="mt-5 flex gap-2"><button class="btn-primary">Gravar</button><a class="btn-ghost" href="{{ url()->previous() }}">Cancelar</a></div>
    </form>
    @if ($editing)
        <form method="POST" action="{{ route('gestao.marcacoes.destroy', $a) }}" class="mt-3" onsubmit="return confirm('Eliminar esta marcação?')">@csrf @method('DELETE')
            <button class="text-sm text-red-600 underline">Eliminar marcação</button></form>
    @endif
</x-gestao-layout>
