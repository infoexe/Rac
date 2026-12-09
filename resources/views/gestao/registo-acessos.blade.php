<x-gestao-layout title="Registo de acessos">
    <form class="card mb-4 flex flex-wrap items-end gap-3 p-3">
        <div><label class="label">Evento</label><select class="input" name="evento"><option value="">Todos</option>@foreach (\App\Support\Labels::EVENTS as $k => $l)<option value="{{ $k }}" @selected(request('evento') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div><label class="label">Utilizador</label><select class="input" name="utilizador"><option value="">Todos</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(request('utilizador') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
        <div><label class="label">Desde</label><input class="input" type="date" name="desde" value="{{ request('desde') }}"></div>
        <button class="btn-primary">Filtrar</button><a class="btn-ghost" href="{{ route('gestao.utilizadores.index') }}">← Utilizadores</a>
    </form>
    <div class="card p-4">@include('gestao.partials.log-table')</div>
    <div class="mt-4">{{ $logs->links() }}</div>
</x-gestao-layout>
