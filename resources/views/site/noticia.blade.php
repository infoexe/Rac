<x-site-layout :title="$n->title" :description="$n->excerpt">
    <article class="mx-auto max-w-3xl px-4 py-12">
        <a href="{{ route('site.noticias') }}" class="text-sm text-brand-700">← Notícias</a>
        <div class="mt-4 text-sm text-slate-500">{{ $n->published_at?->translatedFormat('j \d\e F Y') }}</div>
        <h1 class="mt-1 text-3xl font-bold text-brand-900">{{ $n->title }}</h1>
        @if ($n->cover_path)<img src="{{ asset('storage/'.$n->cover_path) }}" class="mt-6 w-full rounded-xl" alt="">@endif
        <div class="prose-club mt-6">@if ($n->excerpt)<p class="text-lg">{{ $n->excerpt }}</p>@endif @include('site.partials.paras', ['text' => $n->body])</div>
        @if ($n->source_url)<p class="mt-6 text-sm"><a href="{{ $n->source_url }}" class="font-medium text-brand-700 underline" target="_blank" rel="noopener">Ler na fonte original ↗</a></p>@endif
    </article>
</x-site-layout>
