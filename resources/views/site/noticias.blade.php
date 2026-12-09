<x-site-layout title="Notícias">
    @include('site.partials.hero', ['h' => 'Notícias'])
    <div class="mx-auto max-w-7xl px-4 py-12">
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($news as $n)
                <a href="{{ route('site.noticia', $n->slug) }}" class="card overflow-hidden hover:shadow-md">
                    @if ($n->cover_path)<img src="{{ asset('storage/'.$n->cover_path) }}" class="h-44 w-full object-cover" alt="">@else<div class="h-2 bg-brand-600"></div>@endif
                    <div class="p-4"><div class="text-xs text-slate-500">{{ $n->published_at?->translatedFormat('j \d\e F Y') }}</div><div class="mt-1 font-semibold">{{ $n->title }}</div><p class="mt-1 text-sm text-slate-600">{{ $n->excerpt }}</p></div>
                </a>
            @empty <p class="text-slate-500">Sem notícias publicadas.</p> @endforelse
        </div>
        <div class="mt-6">{{ $news->links() }}</div>
    </div>
</x-site-layout>
