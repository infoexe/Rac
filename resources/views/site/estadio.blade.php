@php use App\Models\SiteSetting; $f = SiteSetting::pick('facilities'); @endphp
<x-site-layout title="Estádio e Instalações">
    @include('site.partials.hero', ['h' => 'Estádio e Instalações', 'sub' => $f['complex_name'] ?? null])
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-3">
        <div class="prose-club lg:col-span-2">
            @if (! empty($f['photo_path']))<img src="{{ asset('storage/'.$f['photo_path']) }}" class="mb-6 w-full rounded-xl" alt="">@endif
            <h2 class="mb-2 text-xl font-bold text-brand-900">{{ $f['stadium_name'] ?? 'Estádio' }}</h2>
            @include('site.partials.paras', ['text' => $f['stadium_text'] ?? ''])
            <h2 class="mb-2 mt-8 text-xl font-bold text-brand-900">{{ $f['complex_name'] ?? 'Complexo desportivo' }}</h2>
            @include('site.partials.paras', ['text' => $f['complex_text'] ?? ''])
            @if (! empty($f['stadium_pending']))<p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ $f['stadium_pending'] }}</p>@endif
        </div>
        <aside class="space-y-3">
            <h3 class="font-semibold text-brand-900">Os três campos</h3>
            @foreach ($fields as $fl)
                <div class="card flex items-center gap-3 p-4"><span @class(['grid h-10 w-10 place-items-center rounded-lg font-bold text-white', 'bg-emerald-600' => $fl->surface === 'relva', 'bg-sky-600' => $fl->surface !== 'relva'])>{{ $fl->id }}</span>
                    <div><div class="font-medium">{{ $fl->name }}</div><div class="text-sm text-slate-500">{{ $fl->surface === 'relva' ? 'Relva natural' : 'Relva sintética' }}</div></div></div>
            @endforeach
            @if (! empty($f['fields_note']))<p class="text-xs text-slate-500">{{ $f['fields_note'] }}</p>@endif
        </aside>
    </div>
</x-site-layout>
