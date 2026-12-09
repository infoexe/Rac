<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Termina a sessão de contas desativadas. */
class EnsureActive
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if ($u && ! $u->active) {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')->withErrors(['email' => 'A sua conta está desativada. Contacte o administrador.']);
        }
        return $next($request);
    }
}
