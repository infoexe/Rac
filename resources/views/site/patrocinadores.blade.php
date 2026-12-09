<x-site-layout title="Patrocinadores">
    @include('site.partials.hero', ['h' => 'Patrocinadores e parceiros', 'sub' => 'Quem apoia o Rebordosa Atlético Clube.'])
    <div class="mx-auto max-w-7xl px-4 py-12">
        @forelse ($sponsors as $tier => $list)
            <h2 class="mb-3 mt-6 text-xl font-bold text-brand-900">{{ \App\Support\Labels::TIERS[$tier] ?? $tier }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($list as $s)
                    <div class="card p-5 text-center">
                        @if ($s->logo_path)<img src="{{ asset('storage/'.$s->logo_path) }}" class="mx-auto h-16 object-contain" alt="{{ $s->name }}">@endif
                        <div class="mt-2 font-semibold">{{ $s->name }}</div>
                        @if ($s->description)<p class="mt-1 text-sm text-slate-500">{{ $s->description }}</p>@endif
                        @if ($s->website)<a href="{{ $s->website }}" class="mt-2 inline-block text-sm text-brand-700" target="_blank" rel="noopener">Website ↗</a>@endif
                    </div>
                @endforeach
            </div>
        @empty <p class="text-slate-500">Lista de patrocinadores a anunciar.</p> @endforelse
        <div class="card mt-10 bg-brand-50 p-6 text-center"><h3 class="font-semibold text-brand-900">Quer apoiar o clube?</h3><p class="mt-1 text-sm text-slate-600">Fale connosco sobre oportunidades de patrocínio.</p><a href="{{ route('site.contactos') }}" class="btn-primary mt-3">Contactar</a></div>
    </div>
</x-site-layout>
