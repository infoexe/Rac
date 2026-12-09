<x-site-layout :title="$team->name">
    @include('site.partials.hero', ['h' => $team->name, 'sub' => trim(($team->ageGroup->name ?? '').' · '.($team->competition ?? 'Época '.$team->season), ' ·')])
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            @if ($team->photo_path)<img src="{{ asset('storage/'.$team->photo_path) }}" class="w-full rounded-xl" alt="">@endif
            @if ($team->public_description)<p class="text-slate-700">{{ $team->public_description }}</p>@endif
            <h2 class="pt-4 text-xl font-bold text-brand-900">Próximos jogos</h2>
            @forelse ($next as $g) @include('site.partials.game') @empty <p class="text-slate-500">Sem jogos anunciados.</p> @endforelse
        </div>
        <aside class="card h-fit p-5"><h3 class="font-semibold text-brand-900">Equipa técnica</h3>
            <ul class="mt-3 space-y-2 text-sm">@forelse ($coaches as $c)<li><strong>{{ $c->full_name }}</strong><br><span class="text-slate-500">{{ \App\Support\Labels::STAFF_ROLES[$c->pivot->role] ?? '' }}</span></li>@empty<li class="text-slate-500">A anunciar.</li>@endforelse</ul></aside>
    </div>
</x-site-layout>
