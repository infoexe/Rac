@extends('layouts.auth', ['title' => 'Recuperar acesso'])
@section('content')
    <h1 class="mb-1 text-xl font-semibold">Recuperar acesso</h1>
    <p class="mb-5 text-sm text-slate-500">Indique o seu email. Enviaremos uma ligação para definir uma nova palavra-passe.</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
        <button class="btn-primary w-full">Enviar ligação</button>
    </form>
    <a href="{{ route('login') }}" class="mt-4 block text-center text-sm text-brand-600 hover:underline">Voltar a entrar</a>
@endsection
