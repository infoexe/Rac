<?php

use App\Exceptions\FieldConflictException;
use App\Http\Middleware\EnsureActive;
use App\Http\Middleware\RequireRole;
use App\Services\ActivityService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['perfil' => RequireRole::class, 'ativo' => EnsureActive::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('gestao.inicio'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->expectsJson());
        // Conflito de campo: 409 com a lista de marcações em conflito
        $exceptions->render(function (FieldConflictException $e, Request $request) {
            $list = $e->conflicts->map(fn ($a) => ActivityService::describe($a))->all();
            $msg = 'Conflito de horário'.($e->date ? ' em '.\Carbon\Carbon::parse($e->date)->format('d/m/Y') : '').': '
                .($list ? 'o campo já está ocupado por '.implode('; ', $list).'.' : 'o campo já está ocupado nesse intervalo.');
            if ($request->expectsJson()) return response()->json(['message' => $msg, 'conflicts' => $list, 'date' => $e->date], 409);
            return back()->withInput()->withErrors(['field_id' => $msg]);
        });
    })->create();
