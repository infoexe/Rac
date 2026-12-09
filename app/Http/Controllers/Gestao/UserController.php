<?php

namespace App\Http\Controllers\Gestao;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\Staff;
use App\Models\User;
use App\Support\Labels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** 6. Gestão de Utilizadores (apenas Administrador). */
class UserController extends Controller
{
    public function index()
    {
        return view('gestao.utilizadores', [
            'users' => User::with('staff')->orderByDesc('active')->orderBy('name')->get(),
            'staff' => Staff::where('active', true)->orderBy('full_name')->get(),
            'recent' => AccessLog::with('user')->latest('created_at')->limit(10)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name' => 'required|string|max:150', 'email' => 'required|email|max:150|unique:users,email',
            'role' => ['required', Rule::in(array_keys(Labels::ROLES))], 'staff_id' => 'nullable|exists:staff,id',
            'password' => ['required', PasswordRule::min(10)->letters()->numbers()],
        ]);
        if ($v['role'] === 'treinador' && empty($v['staff_id'])) return back()->withInput()->withErrors(['staff_id' => 'Um treinador tem de estar ligado a um técnico (Equipas Técnicas) para ver as suas equipas.']);
        $v['email'] = strtolower($v['email']);
        $u = User::create($v + ['active' => true]);
        AccessLog::record('criar_utilizador', ['utilizador' => $u->email, 'perfil' => $u->role]);
        return back()->with('ok', "Utilizador {$u->email} criado. Comunique-lhe a palavra-passe inicial por um canal seguro.");
    }

    public function update(Request $request, User $user)
    {
        $v = $request->validate([
            'name' => 'required|string|max:150', 'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(Labels::ROLES))], 'staff_id' => 'nullable|exists:staff,id',
            'password' => ['nullable', PasswordRule::min(10)->letters()->numbers()],
        ]);
        if ($user->id === $request->user()->id && $v['role'] !== 'admin') return back()->withErrors(['role' => 'Não pode retirar o perfil de administrador à sua própria conta.']);
        if ($v['role'] === 'treinador' && empty($v['staff_id'])) return back()->withErrors(['staff_id' => 'Um treinador tem de estar ligado a um técnico.']);
        $changes = array_keys(array_diff_assoc(collect($v)->except('password')->map(fn ($x) => (string) $x)->all(), collect($user->only(['name', 'email', 'role', 'staff_id']))->map(fn ($x) => (string) $x)->all()));
        if (empty($v['password'])) unset($v['password']); else $changes[] = 'palavra-passe';
        $user->update($v);
        AccessLog::record('alterar_utilizador', ['utilizador' => $user->email, 'alterações' => $changes, 'perfil' => $user->role]);
        return back()->with('ok', 'Utilizador atualizado.');
    }

    public function toggle(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 422, 'Não pode desativar a sua própria conta.');
        $user->update(['active' => ! $user->active]);
        AccessLog::record($user->active ? 'alterar_utilizador' : 'desativar_utilizador', ['utilizador' => $user->email, 'ativo' => $user->active]);
        return back()->with('ok', $user->active ? 'Conta reativada.' : 'Conta desativada: o utilizador já não consegue entrar.');
    }

    public function sendReset(User $user)
    {
        Password::sendResetLink(['email' => $user->email]);
        AccessLog::record('reposicao_palavra_passe', ['utilizador' => $user->email, 'pedido_por_admin' => true]);
        return back()->with('ok', "Enviada ligação de reposição para {$user->email}.");
    }

    public function log(Request $request)
    {
        $q = AccessLog::with('user')->latest('created_at');
        if ($request->filled('evento')) $q->where('event', $request->input('evento'));
        if ($request->filled('utilizador')) $q->where('user_id', $request->input('utilizador'));
        if ($request->filled('desde')) $q->where('created_at', '>=', $request->date('desde'));
        return view('gestao.registo-acessos', ['logs' => $q->paginate(50)->withQueryString(), 'users' => User::orderBy('name')->get()]);
    }
}
