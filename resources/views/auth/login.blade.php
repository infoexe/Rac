@extends('layouts.auth', ['title' => 'Entrar'])
@section('content')
    <h1 class="mb-1 text-xl font-semibold">Área Reservada</h1>
    <p class="mb-5 text-sm text-slate-500">Entre com o email e a palavra-passe fornecidos pelo clube.</p>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
        <div><label class="label" for="password">Palavra-passe</label><input class="input" id="password" name="password" type="password" required autocomplete="current-password"></div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded"> Manter sessão iniciada</label>
        <button class="btn-primary w-full">Entrar</button>
    </form>
    <a href="{{ route('password.request') }}" class="mt-4 block text-center text-sm text-brand-600 hover:underline">Esqueci-me da palavra-passe</a>
@endsection
