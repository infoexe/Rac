<x-site-layout title="Equipas">
    @include('site.partials.hero', ['h' => 'Equipas'])
    <div class="mx-auto grid max-w-7xl gap-4 px-4 py-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($teams as $t)
            <a href="{{ route('site.equipa', $t) }}" class="card overflow-hidden hover:shadow-md">
                @if ($t->photo_path)<img src="{{ asset('storage/'.$t->photo_path) }}" class="h-40 w-full object-cover" alt="">@else<div class="h-2" style="background: {{ $t->color }}"></div>@endif
                <div class="p-4"><div class="font-semibold">{{ $t->name }}</div><div class="text-sm text-slate-500">{{ $t->ageGroup->name ?? '' }} · {{ $t->competition ?? 'Época '.$t->season }}</div></div>
            </a>
        @empty <p class="text-slate-500">Equipas a anunciar.</p> @endforelse
    </div>
</x-site-layout>
