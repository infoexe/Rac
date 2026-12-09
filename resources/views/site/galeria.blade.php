<x-site-layout title="Galeria">
    @include('site.partials.hero', ['h' => 'Galeria'])
    <div class="mx-auto max-w-7xl px-4 py-12" x-data="{ open: null }">
        @forelse ($albums as $album => $items)
            <h2 class="mb-3 mt-6 text-xl font-bold text-brand-900">{{ $album }}</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach ($items as $m)
                    @if ($m->type === 'video' && $m->video_url)
                        <a href="{{ $m->video_url }}" target="_blank" rel="noopener" class="card grid aspect-video place-items-center bg-brand-900 p-3 text-center text-white">▶ {{ $m->title }}</a>
                    @elseif ($m->path)
                        <button class="group relative aspect-square overflow-hidden rounded-xl" @click="open = @js(['src' => asset('storage/'.$m->path), 'title' => $m->title, 'credits' => $m->credits])">
                            <img src="{{ asset('storage/'.$m->path) }}" class="h-full w-full object-cover transition group-hover:scale-105" alt="{{ $m->title }}" loading="lazy"></button>
                    @endif
                @endforeach
            </div>
        @empty
            <p class="text-slate-500">A galeria será atualizada com fotografias cedidas e autorizadas pelo clube.</p>
        @endforelse
        <template x-if="open"><div class="fixed inset-0 z-50 grid place-items-center bg-black/80 p-4" @click="open = null">
            <figure class="max-w-4xl"><img :src="open.src" class="max-h-[80vh] rounded-lg" :alt="open.title"><figcaption class="mt-2 text-center text-sm text-white"><span x-text="open.title"></span> <span class="opacity-70" x-show="open.credits" x-text="'· ' + open.credits"></span></figcaption></figure>
        </div></template>
    </div>
</x-site-layout>
