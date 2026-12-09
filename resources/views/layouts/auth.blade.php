<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>{{ $title ?? 'Área Reservada' }} · Rebordosa AC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600 p-4">
    <div class="w-full max-w-sm">
        <a href="{{ route('site.inicio') }}" class="mb-6 flex items-center justify-center gap-3 text-white">
            <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-sm font-black text-brand-800">RAC</span>
            <span class="text-lg font-semibold">Rebordosa Atlético Clube</span>
        </a>
        <div class="card p-6">
            @include('partials.flash')
            @yield('content')
        </div>
        <p class="mt-4 text-center text-xs text-brand-200">Acesso reservado a dirigentes, coordenadores e treinadores do clube.</p>
    </div>
</body>
</html>
