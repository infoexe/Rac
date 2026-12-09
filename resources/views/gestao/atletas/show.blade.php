@php use App\Support\Labels; $u = auth()->user(); $name = str_replace('[DEMO] ', '', $a->full_name); @endphp
<x-gestao-layout :title="$name">
    <x-slot:actions>
        <a class="btn-ghost" href="{{ route('gestao.atletas.index') }}">← Lista</a>
        @if ($u->isManager())
            <a class="btn-secondary" href="{{ route('gestao.atletas.edit', $a) }}">Editar</a>
            <form method="POST" action="{{ route('gestao.atletas.arquivar', $a) }}">@csrf<button class="btn-secondary">{{ $a->archived_at ? 'Reativar' : 'Arquivar' }}</button></form>
        @endif
    </x-slot:actions>
    @if ($a->is_demo)<div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm text-amber-800">Registo de demonstração (fictício).</div>@endif
    @if ($a->archived_at)<div class="mb-4 rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-sm">Arquivado em {{ $a->archived_at->format('d/m/Y') }}.</div>@endif

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                @if ($a->photo_path)<img src="{{ route('gestao.atletas.foto', $a) }}" class="h-24 w-24 rounded-xl object-cover" alt="Fotografia">
                @else<div class="grid h-24 w-24 place-items-center rounded-xl bg-brand-100 text-3xl font-semibold text-brand-700">{{ mb_substr($name, 0, 1) }}</div>@endif
                <div>
                    <div class="text-lg font-semibold">{{ $name }}</div>
                    <div class="text-sm text-slate-500">{{ $a->position ?? 'Posição por definir' }}@if ($a->shirt_number) · nº {{ $a->shirt_number }}@endif</div>
                    <div class="mt-1">@include('gestao.atletas.status', ['s' => $a->registration_status])</div>
                </div>
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div><dt class="label">Data de nascimento</dt><dd>{{ $a->birth_date?->format('d/m/Y') ?? '—' }} @if ($a->age() !== null)({{ $a->age() }} anos)@endif</dd></div>
                <div><dt class="label">Escalão</dt><dd>{{ $a->ageGroup->name ?? '—' }}</dd></div>
                <div><dt class="label">Equipa</dt><dd>{{ $a->team?->shortName() ?? '—' }}</dd></div>
                <div><dt class="label">Nº federação</dt><dd>{{ $a->federation_number ?? '—' }}</dd></div>
                <div><dt class="label">Pé preferido</dt><dd>{{ $a->preferred_foot ? ucfirst($a->preferred_foot) : '—' }}</dd></div>
            </dl>
        </div>

        <div class="card p-5">
            <h2 class="font-semibold">Contactos e encarregado de educação</h2>
            @if ($personal)
                <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                    <div><dt class="label">Telefone</dt><dd>{{ $a->phone ?? '—' }}</dd></div>
                    <div><dt class="label">Email</dt><dd class="break-all">{{ $a->email ?? '—' }}</dd></div>
                    <div><dt class="label">Encarregado</dt><dd>{{ $a->guardian_name ?? '—' }} @if ($a->guardian_relation)({{ $a->guardian_relation }})@endif</dd></div>
                    <div><dt class="label">Telefone EE</dt><dd>{{ $a->guardian_phone ?? '—' }}</dd></div>
                    <div class="col-span-2"><dt class="label">Email EE</dt><dd class="break-all">{{ $a->guardian_email ?? '—' }}</dd></div>
                    <div><dt class="label">Exame médico até</dt><dd @class(['text-red-700 font-medium' => $a->medical_exam_until && $a->medical_exam_until->isPast()])>{{ $a->medical_exam_until?->format('d/m/Y') ?? '—' }}</dd></div>
                </dl>
                @if ($a->notes)<div class="mt-3 text-sm"><div class="label">Notas</div><p class="whitespace-pre-line">{{ $a->notes }}</p></div>@endif
            @else
                <p class="mt-3 text-sm text-slate-500">Dados pessoais ocultos para o perfil Consulta.</p>
            @endif
        </div>

        <div class="card p-5">
            <h2 class="font-semibold">Consentimentos (RGPD)</h2>
            <ul class="mt-3 space-y-2 text-sm">
                <li>{{ $a->consent_data ? '✓' : '✗' }} Tratamento de dados pessoais</li>
                <li>{{ $a->consent_photos ? '✓' : '✗' }} Utilização de fotografias</li>
                <li class="text-slate-500">Data do consentimento: {{ $a->consent_date?->format('d/m/Y') ?? '—' }}</li>
            </ul>
            @if ($a->isMinor())<p class="mt-3 rounded-lg bg-slate-50 p-2 text-xs text-slate-600">Atleta menor de idade: o consentimento deve ser dado pelo encarregado de educação. Os dados deste atleta nunca são publicados no site.</p>@endif
            @if ($u->isAdmin())
                <form method="POST" action="{{ route('gestao.atletas.destroy', $a) }}" class="mt-4" onsubmit="return confirm('Eliminar definitivamente este atleta e todos os seus dados? Esta ação não pode ser anulada.')">
                    @csrf @method('DELETE')<button class="text-xs text-red-600 underline">Eliminar definitivamente (direito ao apagamento)</button></form>
            @endif
        </div>
    </div>

    <div class="card mt-4 p-5">
        <h2 class="font-semibold">Historial desportivo</h2>
        <table class="table-base mt-3">
            <thead><tr><th>Época</th><th>Clube</th><th>Equipa</th><th>Jogos</th><th>Golos</th><th>Notas</th>@if ($u->isManager())<th></th>@endif</tr></thead>
            <tbody>
            @forelse ($a->histories as $h)
                <tr><td>{{ $h->season }}</td><td>{{ $h->club }}</td><td>{{ $h->team_name ?? '—' }}</td><td class="tabular-nums">{{ $h->games ?? '—' }}</td><td class="tabular-nums">{{ $h->goals ?? '—' }}</td><td>{{ $h->notes }}</td>
                    @if ($u->isManager())<td><form method="POST" action="{{ route('gestao.atletas.historial.destroy', $h) }}">@csrf @method('DELETE')<button class="text-xs text-red-600">Remover</button></form></td>@endif</tr>
            @empty
                <tr><td colspan="7" class="text-slate-500">Sem registos.</td></tr>
            @endforelse
            </tbody>
        </table>
        @if ($u->isManager())
            <form method="POST" action="{{ route('gestao.atletas.historial.store', $a) }}" class="mt-4 grid grid-cols-2 gap-2 md:grid-cols-7">
                @csrf
                <input class="input" name="season" placeholder="2025/26" required>
                <input class="input md:col-span-2" name="club" value="Rebordosa AC" required>
                <input class="input" name="team_name" placeholder="Equipa">
                <input class="input" name="games" type="number" min="0" placeholder="Jogos">
                <input class="input" name="goals" type="number" min="0" placeholder="Golos">
                <button class="btn-secondary">Adicionar</button>
            </form>
        @endif
    </div>
</x-gestao-layout>
