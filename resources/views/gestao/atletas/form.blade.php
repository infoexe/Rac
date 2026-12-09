@php use App\Support\Labels; $editing = $a->exists; @endphp
<x-gestao-layout :title="$editing ? 'Editar atleta' : 'Novo atleta'">
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('gestao.atletas.update', $a) : route('gestao.atletas.store') }}" class="space-y-4">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="card grid gap-4 p-5 md:grid-cols-3">
            <h2 class="font-semibold md:col-span-3">Identificação e dados desportivos</h2>
            <div class="md:col-span-2"><label class="label">Nome completo *</label><input class="input" name="full_name" value="{{ old('full_name', $a->full_name) }}" required></div>
            <div><label class="label">Data de nascimento</label><input class="input" type="date" name="birth_date" value="{{ old('birth_date', $a->birth_date?->format('Y-m-d')) }}"></div>
            <div><label class="label">Escalão</label><select class="input" name="age_group_id"><option value="">—</option>
                @foreach ($groups as $g)<option value="{{ $g->id }}" @selected(old('age_group_id', $a->age_group_id) == $g->id)>{{ $g->name }}</option>@endforeach</select></div>
            <div><label class="label">Equipa</label><select class="input" name="team_id"><option value="">—</option>
                @foreach ($teams as $t)<option value="{{ $t->id }}" @selected(old('team_id', $a->team_id) == $t->id)>{{ $t->shortName() }}</option>@endforeach</select></div>
            <div><label class="label">Posição</label><select class="input" name="position"><option value="">—</option>
                @foreach (Labels::POSITIONS as $p)<option @selected(old('position', $a->position) === $p)>{{ $p }}</option>@endforeach</select></div>
            <div><label class="label">Pé preferido</label><select class="input" name="preferred_foot"><option value="">—</option>
                @foreach (['direito' => 'Direito', 'esquerdo' => 'Esquerdo', 'ambos' => 'Ambos'] as $k => $l)<option value="{{ $k }}" @selected(old('preferred_foot', $a->preferred_foot) === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Nº camisola</label><input class="input" type="number" min="1" max="99" name="shirt_number" value="{{ old('shirt_number', $a->shirt_number) }}"></div>
            <div><label class="label">Nº federação (FPF)</label><input class="input" name="federation_number" value="{{ old('federation_number', $a->federation_number) }}"></div>
            <div><label class="label">Estado da inscrição *</label><select class="input" name="registration_status">
                @foreach (Labels::REGISTRATION as $k => $l)<option value="{{ $k }}" @selected(old('registration_status', $a->registration_status) === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label">Exame médico válido até</label><input class="input" type="date" name="medical_exam_until" value="{{ old('medical_exam_until', $a->medical_exam_until?->format('Y-m-d')) }}"></div>
            <div class="md:col-span-2"><label class="label">Fotografia</label><input class="input" type="file" name="photo" accept="image/*">
                <p class="mt-1 text-xs text-slate-500">Guardada em área privada, visível apenas na área de gestão. Requer consentimento de utilização de imagem.</p>
                @if ($a->photo_path)<label class="mt-1 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_photo" value="1" class="rounded"> Remover fotografia atual</label>@endif</div>
        </div>
        <div class="card grid gap-4 p-5 md:grid-cols-3">
            <h2 class="font-semibold md:col-span-3">Contactos e encarregado de educação</h2>
            <div><label class="label">Telefone</label><input class="input" name="phone" value="{{ old('phone', $a->phone) }}"></div>
            <div><label class="label">Email</label><input class="input" type="email" name="email" value="{{ old('email', $a->email) }}"></div>
            <div></div>
            <div><label class="label">Encarregado de educação</label><input class="input" name="guardian_name" value="{{ old('guardian_name', $a->guardian_name) }}"></div>
            <div><label class="label">Parentesco</label><input class="input" name="guardian_relation" value="{{ old('guardian_relation', $a->guardian_relation) }}"></div>
            <div><label class="label">Telefone EE</label><input class="input" name="guardian_phone" value="{{ old('guardian_phone', $a->guardian_phone) }}"></div>
            <div><label class="label">Email EE</label><input class="input" type="email" name="guardian_email" value="{{ old('guardian_email', $a->guardian_email) }}"></div>
            <div class="md:col-span-3"><label class="label">Notas</label><textarea class="input" name="notes" rows="3">{{ old('notes', $a->notes) }}</textarea></div>
        </div>
        <div class="card space-y-2 p-5">
            <h2 class="font-semibold">Consentimentos (RGPD)</h2>
            <input type="hidden" name="consent_data" value="0"><input type="hidden" name="consent_photos" value="0">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="consent_data" value="1" class="rounded" @checked(old('consent_data', $a->consent_data))> Consentimento para tratamento de dados pessoais (pelo encarregado de educação, se menor)</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="consent_photos" value="1" class="rounded" @checked(old('consent_photos', $a->consent_photos))> Consentimento para utilização de fotografias</label>
            <div class="w-60"><label class="label">Data do consentimento</label><input class="input" type="date" name="consent_date" value="{{ old('consent_date', $a->consent_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="flex gap-2"><button class="btn-primary">Gravar</button><a class="btn-ghost" href="{{ $editing ? route('gestao.atletas.show', $a) : route('gestao.atletas.index') }}">Cancelar</a></div>
    </form>
</x-gestao-layout>
