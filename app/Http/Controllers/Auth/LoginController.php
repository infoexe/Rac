<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class LoginController extends Controller
{
    public function show() { return view('auth.login'); }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $key = 'login:'.Str::lower($cred['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Demasiadas tentativas. Tente novamente dentro de '.RateLimiter::availableIn($key).' segundos.'])->onlyInput('email');
        }
        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            AccessLog::record('login_falhado', ['email' => $cred['email']], User::where('email', $cred['email'])->first());
            return back()->withErrors(['email' => 'Email ou palavra-passe incorretos.'])->onlyInput('email');
        }
        $user = Auth::user();
        if (! $user->active) {
            Auth::logout();
            AccessLog::record('login_falhado', ['email' => $cred['email'], 'motivo' => 'conta desativada'], $user);
            return back()->withErrors(['email' => 'A sua conta está desativada. Contacte o administrador.'])->onlyInput('email');
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        AccessLog::record('login', [], $user);
        return redirect()->intended(route('gestao.inicio'));
    }

    public function logout(Request $request)
    {
        AccessLog::record('logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'Sessão terminada.');
    }

    public function forgot() { return view('auth.forgot'); }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));
        // Resposta igual exista ou não a conta (não revela emails registados)
        return back()->with('status', 'Se o email estiver registado, receberá uma ligação para definir nova palavra-passe.');
    }

    public function resetForm(Request $request, string $token) { return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]); }

    public function reset(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => ['required', 'confirmed', PasswordRule::min(10)->letters()->numbers()]]);
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            AccessLog::record('reposicao_palavra_passe', [], $user);
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Palavra-passe alterada. Já pode entrar.')
            : back()->withErrors(['email' => 'A ligação é inválida ou expirou.']);
    }
}
