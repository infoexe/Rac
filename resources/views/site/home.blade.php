@php use App\Models\SiteSetting; $home = SiteSetting::pick('home'); @endphp
<x-site-layout>
    <section class="relative overflow-hidden bg-brand-800 text-white">
        @if (! empty($home['hero_image_path']))<img src="{{ asset('storage/'.$home['hero_image_path']) }}" class="absolute inset-0 h-full w-full object-cover opacity-30" alt="">@endif
        <div class="relative mx-auto max-w-7xl px-4 py-20 md:py-28">
            <h1 class="max-w-3xl text-4xl font-extrabold tracking-tight md:text-6xl">{{ $home['hero_title'] ?? 'Rebordosa Atlético Clube' }}</h1>
            <p class="mt-4 max-w-2xl text-lg text-brand-100">{{ $home['hero_subtitle'] ?? '' }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('site.senior') }}" class="rounded-lg bg-white px-5 py-2.5 font-semibold text-brand-800 hover:bg-brand-50">Futebol Sénior</a>
                @if (! empty($home['cta_label']))<a href="{{ $home['cta_href'] ?? '#' }}" class="rounded-lg border border-white/50 px-5 py-2.5 font-semibold hover:bg-white/10">{{ $home['cta_label'] }}</a>@endif
            </div>
        </div>
    </section>
    @if (! empty($home['highlights']))
        <section class="border-b border-slate-200 bg-white"><div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 px-4 py-6 md:grid-cols-4">
            @foreach ($home['highlights'] as $h)<div><div class="text-xs uppercase tracking-wide text-slate-500">{{ $h['label'] }}</div><div class="font-semibold text-brand-800">{{ $h['value'] }}</div></div>@endforeach
        </div></section>
    @endif

    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 lg:grid-cols-2">
        <section>
            <h2 class="mb-4 text-2xl font-bold text-brand-900">Próximos jogos</h2>
            <div class="space-y-3">@forelse ($next as $g) @include('site.partials.game') @empty <p class="text-slate-500">Calendário a anunciar.</p> @endforelse</div>
        </section>
        <section>
            <h2 class="mb-4 text-2xl font-bold text-brand-900">Últimos resultados</h2>
            <div class="space-y-3">@forelse ($results as $g) @include('site.partials.game') @empty <p class="text-slate-500">Sem resultados registados.</p> @endforelse</div>
        </section>
    </div>

    <section class="bg-slate-50 py-12"><div class="mx-auto max-w-7xl px-4">
        <div class="mb-4 flex items-end justify-between"><h2 class="text-2xl font-bold text-brand-900">Notícias</h2><a href="{{ route('site.noticias') }}" class="text-sm font-medium text-brand-700">Todas as notícias →</a></div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($news as $n)
                <a href="{{ route('site.noticia', $n->slug) }}" class="card overflow-hidden hover:shadow-md">
                    @if ($n->cover_path)<img src="{{ asset('storage/'.$n->cover_path) }}" class="h-44 w-full object-cover" alt="">@else<div class="h-2 bg-brand-600"></div>@endif
                    <div class="p-4"><div class="text-xs text-slate-500">{{ $n->published_at?->translatedFormat('j \d\e F Y') }}</div><div class="mt-1 font-semibold">{{ $n->title }}</div><p class="mt-1 text-sm text-slate-600">{{ $n->excerpt }}</p></div>
                </a>
            @empty <p class="text-slate-500">Sem notícias publicadas.</p> @endforelse
        </div>
    </div></section>

    @if ($sponsors->count())
        <section class="mx-auto max-w-7xl px-4 py-12">
            <h2 class="mb-4 text-center text-sm font-semibold uppercase tracking-wider text-slate-500">Parceiros e patrocinadores</h2>
            <div class="flex flex-wrap items-center justify-center gap-6">
                @foreach ($sponsors as $s)
                    @if ($s->logo_path)<img src="{{ asset('storage/'.$s->logo_path) }}" alt="{{ $s->name }}" class="h-12 object-contain">@else<span class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">{{ $s->name }}</span>@endif
                @endforeach
            </div>
        </section>
    @endif
</x-site-layout>
