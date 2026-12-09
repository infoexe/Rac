@php use App\Models\SiteSetting; $h = SiteSetting::pick('history'); $club = SiteSetting::pick('club'); @endphp
<x-site-layout title="História">
    @include('site.partials.hero', ['h' => 'História', 'sub' => $h['intro'] ?? null])
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 lg:grid-cols-3">
        <div class="prose-club lg:col-span-2">
            @include('site.partials.paras', ['text' => $h['body'] ?? ''])
            @if (! empty($h['nickname_note']))<p class="italic">{{ $h['nickname_note'] }}</p>@endif
            @if ($events->count())
                <h2 class="mt-10 mb-4 text-xl font-bold text-brand-900">Cronologia</h2>
                <ol class="relative space-y-6 border-l-2 border-brand-200 pl-6">
                    @foreach ($events as $e)
                        <li class="relative"><span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-2 border-white bg-brand-600"></span>
                            <div class="text-sm font-semibold text-brand-700">{{ $e->date_label ?? $e->year }}</div>
                            <div class="font-semibold">{{ $e->title }}</div>
                            @if ($e->description)<p class="!mb-1 text-sm">{{ $e->description }}</p>@endif
                            @if ($e->source_url)<a class="text-xs text-slate-400 underline" href="{{ $e->source_url }}" target="_blank" rel="noopener">Fonte{{ $e->source_name ? ': '.$e->source_name : '' }}</a>@endif</li>
                    @endforeach
                </ol>
            @endif
        </div>
        <aside class="space-y-6">
            <div class="card p-5"><h3 class="font-semibold text-brand-900">Ficha do clube</h3>
                <dl class="mt-3 space-y-2 text-sm">
                    <div><dt class="text-slate-500">Fundação</dt><dd>20 de maio de 1966</dd></div>
                    <div><dt class="text-slate-500">Localidade</dt><dd>{{ $club['location'] ?? '' }}</dd></div>
                    @if (! empty($club['nickname']))<div><dt class="text-slate-500">Alcunha</dt><dd>{{ $club['nickname'] }}</dd></div>@endif
                </dl></div>
            @if ($officials->count())<div class="card p-5"><h3 class="font-semibold text-brand-900">Presidentes</h3>
                <ul class="mt-3 space-y-1 text-sm">@foreach ($officials as $o)<li>{{ $o->full_name }} <span class="text-slate-500">{{ $o->start_label }}{{ $o->end_label ? '–'.$o->end_label : '' }}</span></li>@endforeach</ul></div>@endif
            @if ($honours->count())<div class="card p-5"><h3 class="font-semibold text-brand-900">Palmarés</h3>
                <ul class="mt-3 space-y-1 text-sm">@foreach ($honours as $o)<li><strong>{{ $o->season }}</strong> · {{ $o->achievement }} — {{ $o->competition }}</li>@endforeach</ul></div>@endif
            @if ($competitions->count())<div class="card p-5"><h3 class="font-semibold text-brand-900">Percurso competitivo</h3>
                <ul class="mt-3 space-y-1 text-sm">@foreach ($competitions as $c)<li><strong>{{ $c->season }}</strong> · {{ $c->competition }}@if ($c->result) — {{ $c->result }}@endif</li>@endforeach</ul></div>@endif
            @if ($pending)<p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900">Há {{ $pending }} elementos históricos a aguardar confirmação da direção do clube; serão publicados depois de confirmados.</p>@endif
        </aside>
    </div>
</x-site-layout>
