<x-gestao-layout title="Importar atletas">
    <div class="card max-w-2xl p-5">
        <ol class="list-inside list-decimal space-y-1 text-sm text-slate-700">
            <li>Descarregue o <a class="text-brand-700 underline" href="{{ route('gestao.atletas.modelo') }}">modelo Excel</a> (ou use uma exportação da plataforma).</li>
            <li>Preencha uma linha por atleta. Datas no formato DD/MM/AAAA; escalão e equipa com o nome exato usado na plataforma.</li>
            <li>Atletas com o mesmo Nº de federação (ou mesmo nome e data de nascimento) são atualizados; os restantes são criados.</li>
        </ol>
        <form method="POST" enctype="multipart/form-data" class="mt-5 flex items-end gap-3">
            @csrf
            <div class="flex-1"><label class="label">Ficheiro .xlsx</label><input class="input" type="file" name="file" accept=".xlsx" required></div>
            <button class="btn-primary">Importar</button>
        </form>
        @if (session('importErrors'))
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                <strong>Linhas não importadas:</strong>
                <ul class="mt-1 list-inside list-disc">@foreach (session('importErrors') as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <a class="mt-5 inline-block text-sm text-brand-700" href="{{ route('gestao.atletas.index') }}">← Voltar aos atletas</a>
    </div>
</x-gestao-layout>
