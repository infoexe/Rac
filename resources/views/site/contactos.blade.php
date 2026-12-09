@php use App\Models\SiteSetting; use App\Support\Labels; $c = SiteSetting::pick('contacts'); @endphp
<x-site-layout title="Contactos">
    @include('site.partials.hero', ['h' => 'Contactos'])
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-2">
        <div class="card space-y-4 p-6">
            @if (in_array($c['address_status'] ?? '', Labels::PUBLIC_STATUSES))<div><div class="label">Morada</div><p>{{ $c['address'] }}</p></div>@endif
            @if (! empty($c['email']))<div><div class="label">Email</div><a class="text-brand-700" href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></div>@endif
            @if (! empty($c['phone']))<div><div class="label">Telefone</div><a class="text-brand-700" href="tel:{{ preg_replace('/\s+/', '', $c['phone']) }}">{{ $c['phone'] }}</a></div>@endif
            @if (! empty($c['hours']))<div><div class="label">Horário</div><p class="whitespace-pre-line">{{ $c['hours'] }}</p></div>@endif
            @if (empty($c['email']) && empty($c['phone']))<p class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">O email e o telefone oficiais serão publicados após confirmação pela direção do clube. Entretanto, pode contactar o clube pelas redes sociais.</p>@endif
            <div class="flex gap-3">@foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $k => $l) @if (! empty($c[$k]))<a class="btn-secondary" href="{{ $c[$k] }}" target="_blank" rel="noopener">{{ $l }}</a>@endif @endforeach</div>
            @if (! empty($c['nif']))<p class="text-sm text-slate-500">NIF {{ $c['nif'] }}</p>@endif
        </div>
        <div class="card overflow-hidden">
            @if (! empty($c['map_embed_url']) && str_starts_with($c['map_embed_url'], 'https://'))
                <iframe src="{{ $c['map_embed_url'] }}" class="h-full min-h-80 w-full" loading="lazy" referrerpolicy="no-referrer" title="Mapa"></iframe>
            @else
                <div class="grid h-full min-h-80 place-items-center bg-slate-50 p-6 text-center text-sm text-slate-500">Complexo Desportivo de Azevido, Rebordosa<br>(mapa disponível quando configurado em Conteúdos → Contactos)</div>
            @endif
        </div>
    </div>
</x-site-layout>
