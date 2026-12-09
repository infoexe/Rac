<!DOCTYPE html>
<html lang="pt-PT"><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0f172a; }
    h1 { font-size: 15px; color: #1e3a8a; margin: 0; } .meta { color: #64748b; margin: 2px 0 10px; }
    table { width: 100%; border-collapse: collapse; } th { background: #1e3a8a; color: #fff; text-align: left; padding: 4px; }
    td { border-bottom: 1px solid #e2e8f0; padding: 3px 4px; } tr:nth-child(even) td { background: #f8fafc; }
    .foot { margin-top: 10px; color: #64748b; font-size: 8px; }
</style></head>
<body>
    <h1>Rebordosa Atlético Clube — Atletas</h1>
    <div class="meta">Gerado em {{ now()->format('d/m/Y H:i') }} por {{ auth()->user()->name }} · {{ $athletes->count() }} atleta(s)</div>
    <table>
        <thead><tr><th>Nome</th><th>Nasc.</th><th>Escalão</th><th>Equipa</th><th>Posição</th><th>Nº FPF</th><th>Inscrição</th>@if ($personal)<th>Encarregado</th><th>Contacto</th>@endif</tr></thead>
        <tbody>
        @foreach ($athletes as $a)
            <tr><td>{{ str_replace('[DEMO] ', '', $a->full_name) }}@if ($a->is_demo) (demo)@endif</td><td>{{ $a->birth_date?->format('d/m/Y') }}</td><td>{{ $a->ageGroup->name ?? '' }}</td>
                <td>{{ $a->team?->shortName() }}</td><td>{{ $a->position }}</td><td>{{ $a->federation_number }}</td><td>{{ \App\Support\Labels::REGISTRATION[$a->registration_status] ?? '' }}</td>
                @if ($personal)<td>{{ $a->guardian_name }}</td><td>{{ $a->guardian_phone ?? $a->phone }}</td>@endif</tr>
        @endforeach
        </tbody>
    </table>
    <div class="foot">Documento com dados pessoais (RGPD). Uso interno do clube; não divulgar.</div>
</body></html>
