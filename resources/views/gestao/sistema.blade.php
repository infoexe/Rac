<x-gestao-layout title="Sistema e cópias de segurança">
    <div class="grid gap-4 lg:grid-cols-2">
        <div class="card p-5">
            <h2 class="font-semibold">Cópias de segurança</h2>
            <p class="mt-1 text-sm text-slate-600">É criada automaticamente uma cópia por dia às 03:30 (requer o agendador do Laravel ativo no servidor) e são mantidas as últimas 30. As palavras-passe não são incluídas. Recomenda-se também a cópia da base de dados pelo alojamento (mysqldump).</p>
            <a class="btn-primary mt-3" href="{{ route('gestao.sistema.backup') }}">Criar e descarregar cópia agora</a>
            <table class="table-base mt-4">
                <thead><tr><th>Ficheiro</th><th>Data</th><th>Tamanho</th><th></th></tr></thead>
                <tbody>
                @forelse ($backups as $b)
                    <tr><td class="text-xs">{{ $b['name'] }}</td><td class="text-xs">{{ date('d/m/Y H:i', $b['time']) }}</td><td class="text-xs">{{ number_format($b['size'] / 1024, 0, ',', ' ') }} KB</td>
                        <td><a class="text-brand-700" href="{{ route('gestao.sistema.backup', ['ficheiro' => $b['name']]) }}">Descarregar</a></td></tr>
                @empty <tr><td colspan="4" class="text-slate-500">Ainda não há cópias.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
        <div class="card p-5">
            <h2 class="font-semibold">Dados de demonstração</h2>
            <p class="mt-1 text-sm text-slate-600">Registos fictícios, marcados com “[DEMO]”, para experimentar a plataforma. Nunca aparecem no site público. Remova-os antes de começar a usar a plataforma com dados reais.</p>
            <ul class="mt-3 grid grid-cols-2 gap-1 text-sm">@foreach ($demo as $k => $n)<li class="flex justify-between rounded bg-slate-50 px-2 py-1"><span>{{ $k }}</span><span class="tabular-nums">{{ $n }}</span></li>@endforeach</ul>
            @if (array_sum($demo))
                <form method="POST" action="{{ route('gestao.sistema.purge') }}" class="mt-4 flex items-end gap-2">@csrf
                    <div><label class="label">Escreva REMOVER</label><input class="input" name="confirmacao" autocomplete="off"></div>
                    <button class="btn-danger">Remover dados demo</button></form>
            @else
                <p class="mt-4 text-sm text-emerald-700">✓ Não existem dados de demonstração.</p>
            @endif
        </div>
    </div>
</x-gestao-layout>
