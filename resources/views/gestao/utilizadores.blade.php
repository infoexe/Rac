@php use App\Support\Labels; @endphp
<x-gestao-layout title="Gestão de Utilizadores">
<div x-data="{ e: null }">
    <div class="grid gap-4 xl:grid-cols-3">
        <div class="card overflow-x-auto xl:col-span-2">
            <table class="table-base">
                <thead><tr><th>Nome</th><th>Email</th><th>Perfil</th><th>Técnico ligado</th><th>Último acesso</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                @foreach ($users as $user)
                    <tr @class(['opacity-60' => ! $user->active])>
                        <td class="font-medium">{{ $user->name }}</td><td>{{ $user->email }}</td>
                        <td><span class="badge bg-brand-50 text-brand-700">{{ Labels::ROLES[$user->role] }}</span></td>
                        <td>{{ $user->staff?->displayName() ?? '—' }}</td>
                        <td class="whitespace-nowrap text-xs">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                        <td>{!! $user->active ? '<span class="badge bg-emerald-100 text-emerald-800">Ativo</span>' : '<span class="badge bg-slate-200">Desativado</span>' !!}</td>
                        <td class="whitespace-nowrap text-sm">
                            <button class="text-brand-700" @click="e = @js($user->only(['id', 'name', 'email', 'role', 'staff_id']))">Editar</button>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('gestao.utilizadores.toggle', $user) }}" class="inline">@csrf<button class="ml-2 {{ $user->active ? 'text-red-600' : 'text-emerald-700' }}">{{ $user->active ? 'Desativar' : 'Reativar' }}</button></form>
                            @endif
                            <form method="POST" action="{{ route('gestao.utilizadores.reset', $user) }}" class="inline">@csrf<button class="ml-2 text-slate-600" title="Enviar ligação de reposição de palavra-passe">Repor senha</button></form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ route('gestao.utilizadores.store') }}" class="card space-y-3 p-4">
            @csrf
            <h2 class="font-semibold">Criar utilizador</h2>
            <div><label class="label">Nome</label><input class="input" name="name" value="{{ old('name') }}" required></div>
            <div><label class="label">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required></div>
            <div><label class="label">Perfil</label><select class="input" name="role">@foreach (Labels::ROLES as $k => $l)<option value="{{ $k }}" @selected(old('role', 'consulta') === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Técnico (obrigatório para Treinador)</label><select class="input" name="staff_id"><option value="">—</option>@foreach ($staff as $s)<option value="{{ $s->id }}" @selected(old('staff_id') == $s->id)>{{ $s->displayName() }}</option>@endforeach</select></div>
            <div><label class="label">Palavra-passe inicial</label><input class="input" type="text" name="password" required autocomplete="off" minlength="10"><p class="mt-1 text-xs text-slate-500">Mínimo 10 caracteres, letras e números.</p></div>
            <button class="btn-primary w-full">Criar</button>
            <dl class="space-y-1 border-t border-slate-100 pt-3 text-xs text-slate-600">
                @foreach (Labels::ROLE_DESC as $k => $d)<div><dt class="inline font-semibold">{{ Labels::ROLES[$k] }}:</dt> <dd class="inline">{{ $d }}</dd></div>@endforeach
            </dl>
        </form>
    </div>

    <div class="card mt-4 p-4">
        <div class="flex items-center justify-between"><h2 class="font-semibold">Registo de acessos recente</h2><a class="text-sm text-brand-700" href="{{ route('gestao.utilizadores.registo') }}">Ver registo completo →</a></div>
        @include('gestao.partials.log-table', ['logs' => $recent])
    </div>

    <template x-if="e">
        <div class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" @click.self="e = null">
            <form method="POST" :action="'{{ url('gestao/utilizadores') }}/' + e.id" class="card w-full max-w-md space-y-3 p-5">
                @csrf @method('PUT')
                <h2 class="text-lg font-semibold">Editar utilizador</h2>
                <div><label class="label">Nome</label><input class="input" name="name" x-model="e.name" required></div>
                <div><label class="label">Email</label><input class="input" type="email" name="email" x-model="e.email" required></div>
                <div><label class="label">Perfil e permissões</label><select class="input" name="role" x-model="e.role">@foreach (Labels::ROLES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <div><label class="label">Técnico ligado</label><select class="input" name="staff_id" x-model="e.staff_id"><option value="">—</option>@foreach ($staff as $s)<option value="{{ $s->id }}">{{ $s->displayName() }}</option>@endforeach</select></div>
                <div><label class="label">Nova palavra-passe (opcional)</label><input class="input" type="text" name="password" autocomplete="off"></div>
                <div class="flex gap-2"><button class="btn-primary">Gravar</button><button type="button" class="btn-ghost" @click="e = null">Cancelar</button></div>
            </form>
        </div>
    </template>
</div>
</x-gestao-layout>
