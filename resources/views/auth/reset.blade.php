@extends('layouts.auth', ['title' => 'Nova palavra-passe'])
@section('content')
    <h1 class="mb-4 text-xl font-semibold">Definir nova palavra-passe</h1>
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div><label class="label">Email</label><input class="input" name="email" type="email" value="{{ old('email', $email) }}" required></div>
        <div><label class="label">Nova palavra-passe</label><input class="input" name="password" type="password" required autocomplete="new-password">
            <p class="mt-1 text-xs text-slate-500">Mínimo de 10 caracteres, com letras e números.</p></div>
        <div><label class="label">Repetir palavra-passe</label><input class="input" name="password_confirmation" type="password" required autocomplete="new-password"></div>
        <button class="btn-primary w-full">Gravar</button>
    </form>
@endsection
