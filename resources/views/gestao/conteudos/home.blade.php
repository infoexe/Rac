<x-gestao-layout title="Conteúdos do site">
    @if ($pending)
        <a href="{{ route('gestao.conteudos.index', ['pesquisa', 'estado' => 'por_confirmar']) }}" class="mb-4 block rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            {{ $pending }} informação(ões) recolhida(s) aguardam confirmação da direção do clube. Só os conteúdos confirmados ou de fonte única são mostrados no site. →</a>
    @endif
    <h2 class="mb-2 font-semibold">Textos das páginas</h2>
    <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($settings as $k => [$label])
            <a href="{{ route('gestao.conteudos.definicoes', $k) }}" class="card p-4 hover:ring-2 hover:ring-brand-200"><div class="font-medium">{{ $label }}</div><div class="text-xs text-slate-500">Editar textos e imagens</div></a>
        @endforeach
    </div>
    <h2 class="mb-2 font-semibold">Listas de conteúdos</h2>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($types as $k => $t)
            <a href="{{ route('gestao.conteudos.index', $k) }}" class="card p-4 hover:ring-2 hover:ring-brand-200"><div class="font-medium">{{ $t['label'] }}</div><div class="text-xs text-slate-500">{{ $t['count'] }} registo(s)</div></a>
        @endforeach
        <a href="{{ route('gestao.equipas.index') }}" class="card p-4 hover:ring-2 hover:ring-brand-200"><div class="font-medium">Equipas (informação pública)</div><div class="text-xs text-slate-500">Descrição, foto e visibilidade no site</div></a>
        <a href="{{ route('gestao.staff.index') }}" class="card p-4 hover:ring-2 hover:ring-brand-200"><div class="font-medium">Treinadores no site</div><div class="text-xs text-slate-500">Opção “Mostrar no site” em cada técnico</div></a>
    </div>
</x-gestao-layout>
