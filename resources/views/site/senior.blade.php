<x-site-layout title="Futebol Sénior">
    @include('site.partials.hero', ['h' => 'Futebol Sénior', 'sub' => $team ? trim(($team->competition ?? '').' · Época '.$team->season, ' ·') : null])
    <div class="mx-auto max-w-7xl px-4 py-12">
        @if (! $team)
            <p class="text-slate-500">Informação da equipa sénior em breve.</p>
        @else
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    @if ($team->photo_path)<img src="{{ asset('storage/'.$team->photo_path) }}" class="w-full rounded-xl" alt="Equipa sénior">@endif
                    @if ($team->public_description)<p class="text-slate-700">{{ $team->public_description }}</p>@endif
                    <h2 class="pt-4 text-xl font-bold text-brand-900">Próximos jogos</h2>
                    @forelse ($next as $g) @include('site.partials.game') @empty <p class="text-slate-500">Calendário a anunciar.</p> @endforelse
                    <h2 class="pt-6 text-xl font-bold text-brand-900">Resultados</h2>
                    @forelse ($results as $g) @include('site.partials.game') @empty <p class="text-slate-500">Sem resultados registados.</p> @endforelse
                </div>
                <aside class="space-y-4">
                    <div class="card p-5"><h3 class="font-semibold text-brand-900">Equipa técnica</h3>
                        <ul class="mt-3 space-y-2 text-sm">@forelse ($coaches as $c)<li><strong>{{ $c->full_name }}</strong><br><span class="text-slate-500">{{ \App\Support\Labels::STAFF_ROLES[$c->pivot->role] ?? '' }}</span></li>@empty<li class="text-slate-500">A anunciar.</li>@endforelse</ul></div>
                    <div class="card p-5 text-sm text-slate-600"><h3 class="font-semibold text-brand-900">Plantel</h3><p class="mt-2">O plantel será publicado pelo clube com a autorização dos jogadores.</p></div>
                    <p class="text-xs text-slate-500">Resultados e calendário recolhidos de fontes públicas (ligação “fonte” em cada jogo). Jogos sem hora publicada aparecem como “hora a confirmar”.</p>
                </aside>
            </div>
        @endif
    </div>
</x-site-layout>
