@php use App\Models\SiteSetting; $r = SiteSetting::pick('recruitment'); $public = in_array($r['status'] ?? '', \App\Support\Labels::PUBLIC_STATUSES); @endphp
<x-site-layout title="Formação">
    @include('site.partials.hero', ['h' => 'Formação', 'sub' => 'O futebol de formação do Rebordosa Atlético Clube.'])
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="mb-4 text-xl font-bold text-brand-900">Equipas de formação</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                @forelse ($teams as $t)
                    <a href="{{ route('site.equipa', $t) }}" class="card flex items-center gap-3 p-4 hover:shadow-md"><span class="h-10 w-1.5 rounded-full" style="background: {{ $t->color }}"></span>
                        <div><div class="font-semibold">{{ $t->name }}</div><div class="text-sm text-slate-500">{{ $t->ageGroup->name ?? '' }} · {{ $t->season }}</div></div></a>
                @empty
                    <p class="text-slate-500 sm:col-span-2">As equipas de formação da época serão apresentadas em breve.</p>
                @endforelse
            </div>
            <h2 class="mt-10 mb-4 text-xl font-bold text-brand-900">Escalões</h2>
            <div class="flex flex-wrap gap-2">@foreach ($groups as $g)<span class="rounded-full bg-brand-50 px-3 py-1 text-sm text-brand-800">{{ $g->name }}</span>@endforeach</div>
        </div>
        <aside class="card h-fit p-5">
            <h3 class="font-semibold text-brand-900">Inscrições e captações</h3>
            <p class="mt-2 text-sm text-slate-700">{{ $public ? $r['text'] : 'Para informações sobre inscrições, contacte o clube.' }}</p>
            @if ($public && ! empty($r['contact']))<p class="mt-2 text-sm font-medium">{{ $r['contact'] }}</p>@endif
            <a href="{{ route('site.contactos') }}" class="btn-primary mt-4">Contactos</a>
            <p class="mt-4 text-xs text-slate-500">Por proteção dos menores, o site não publica nomes, fotografias ou dados dos jovens atletas sem autorização dos encarregados de educação.</p>
        </aside>
    </div>
</x-site-layout>
