<?php use App\Support\Labels; $u = auth()->user(); $name = str_replace('[DEMO] ', '', $a->full_name); ?>
<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => $name] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <a class="btn-ghost" href="<?php echo e(route('gestao.atletas.index')); ?>">← Lista</a>
        <?php if($u->isManager()): ?>
            <a class="btn-secondary" href="<?php echo e(route('gestao.atletas.edit', $a)); ?>">Editar</a>
            <form method="POST" action="<?php echo e(route('gestao.atletas.arquivar', $a)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary"><?php echo e($a->archived_at ? 'Reativar' : 'Arquivar'); ?></button></form>
        <?php endif; ?>
     <?php $__env->endSlot(); ?>
    <?php if($a->is_demo): ?><div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-sm text-amber-800">Registo de demonstração (fictício).</div><?php endif; ?>
    <?php if($a->archived_at): ?><div class="mb-4 rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-sm">Arquivado em <?php echo e($a->archived_at->format('d/m/Y')); ?>.</div><?php endif; ?>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <?php if($a->photo_path): ?><img src="<?php echo e(route('gestao.atletas.foto', $a)); ?>" class="h-24 w-24 rounded-xl object-cover" alt="Fotografia">
                <?php else: ?><div class="grid h-24 w-24 place-items-center rounded-xl bg-brand-100 text-3xl font-semibold text-brand-700"><?php echo e(mb_substr($name, 0, 1)); ?></div><?php endif; ?>
                <div>
                    <div class="text-lg font-semibold"><?php echo e($name); ?></div>
                    <div class="text-sm text-slate-500"><?php echo e($a->position ?? 'Posição por definir'); ?><?php if($a->shirt_number): ?> · nº <?php echo e($a->shirt_number); ?><?php endif; ?></div>
                    <div class="mt-1"><?php echo $__env->make('gestao.atletas.status', ['s' => $a->registration_status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                </div>
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                <div><dt class="label">Data de nascimento</dt><dd><?php echo e($a->birth_date?->format('d/m/Y') ?? '—'); ?> <?php if($a->age() !== null): ?>(<?php echo e($a->age()); ?> anos)<?php endif; ?></dd></div>
                <div><dt class="label">Escalão</dt><dd><?php echo e($a->ageGroup->name ?? '—'); ?></dd></div>
                <div><dt class="label">Equipa</dt><dd><?php echo e($a->team?->shortName() ?? '—'); ?></dd></div>
                <div><dt class="label">Nº federação</dt><dd><?php echo e($a->federation_number ?? '—'); ?></dd></div>
                <div><dt class="label">Pé preferido</dt><dd><?php echo e($a->preferred_foot ? ucfirst($a->preferred_foot) : '—'); ?></dd></div>
            </dl>
        </div>

        <div class="card p-5">
            <h2 class="font-semibold">Contactos e encarregado de educação</h2>
            <?php if($personal): ?>
                <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                    <div><dt class="label">Telefone</dt><dd><?php echo e($a->phone ?? '—'); ?></dd></div>
                    <div><dt class="label">Email</dt><dd class="break-all"><?php echo e($a->email ?? '—'); ?></dd></div>
                    <div><dt class="label">Encarregado</dt><dd><?php echo e($a->guardian_name ?? '—'); ?> <?php if($a->guardian_relation): ?>(<?php echo e($a->guardian_relation); ?>)<?php endif; ?></dd></div>
                    <div><dt class="label">Telefone EE</dt><dd><?php echo e($a->guardian_phone ?? '—'); ?></dd></div>
                    <div class="col-span-2"><dt class="label">Email EE</dt><dd class="break-all"><?php echo e($a->guardian_email ?? '—'); ?></dd></div>
                    <div><dt class="label">Exame médico até</dt><dd class="<?php echo \Illuminate\Support\Arr::toCssClasses(['text-red-700 font-medium' => $a->medical_exam_until && $a->medical_exam_until->isPast()]); ?>"><?php echo e($a->medical_exam_until?->format('d/m/Y') ?? '—'); ?></dd></div>
                </dl>
                <?php if($a->notes): ?><div class="mt-3 text-sm"><div class="label">Notas</div><p class="whitespace-pre-line"><?php echo e($a->notes); ?></p></div><?php endif; ?>
            <?php else: ?>
                <p class="mt-3 text-sm text-slate-500">Dados pessoais ocultos para o perfil Consulta.</p>
            <?php endif; ?>
        </div>

        <div class="card p-5">
            <h2 class="font-semibold">Consentimentos (RGPD)</h2>
            <ul class="mt-3 space-y-2 text-sm">
                <li><?php echo e($a->consent_data ? '✓' : '✗'); ?> Tratamento de dados pessoais</li>
                <li><?php echo e($a->consent_photos ? '✓' : '✗'); ?> Utilização de fotografias</li>
                <li class="text-slate-500">Data do consentimento: <?php echo e($a->consent_date?->format('d/m/Y') ?? '—'); ?></li>
            </ul>
            <?php if($a->isMinor()): ?><p class="mt-3 rounded-lg bg-slate-50 p-2 text-xs text-slate-600">Atleta menor de idade: o consentimento deve ser dado pelo encarregado de educação. Os dados deste atleta nunca são publicados no site.</p><?php endif; ?>
            <?php if($u->isAdmin()): ?>
                <form method="POST" action="<?php echo e(route('gestao.atletas.destroy', $a)); ?>" class="mt-4" onsubmit="return confirm('Eliminar definitivamente este atleta e todos os seus dados? Esta ação não pode ser anulada.')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="text-xs text-red-600 underline">Eliminar definitivamente (direito ao apagamento)</button></form>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mt-4 p-5">
        <h2 class="font-semibold">Historial desportivo</h2>
        <table class="table-base mt-3">
            <thead><tr><th>Época</th><th>Clube</th><th>Equipa</th><th>Jogos</th><th>Golos</th><th>Notas</th><?php if($u->isManager()): ?><th></th><?php endif; ?></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $a->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><?php echo e($h->season); ?></td><td><?php echo e($h->club); ?></td><td><?php echo e($h->team_name ?? '—'); ?></td><td class="tabular-nums"><?php echo e($h->games ?? '—'); ?></td><td class="tabular-nums"><?php echo e($h->goals ?? '—'); ?></td><td><?php echo e($h->notes); ?></td>
                    <?php if($u->isManager()): ?><td><form method="POST" action="<?php echo e(route('gestao.atletas.historial.destroy', $h)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="text-xs text-red-600">Remover</button></form></td><?php endif; ?></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-slate-500">Sem registos.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        <?php if($u->isManager()): ?>
            <form method="POST" action="<?php echo e(route('gestao.atletas.historial.store', $a)); ?>" class="mt-4 grid grid-cols-2 gap-2 md:grid-cols-7">
                <?php echo csrf_field(); ?>
                <input class="input" name="season" placeholder="2025/26" required>
                <input class="input md:col-span-2" name="club" value="Rebordosa AC" required>
                <input class="input" name="team_name" placeholder="Equipa">
                <input class="input" name="games" type="number" min="0" placeholder="Jogos">
                <input class="input" name="goals" type="number" min="0" placeholder="Golos">
                <button class="btn-secondary">Adicionar</button>
            </form>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b)): ?>
<?php $attributes = $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b; ?>
<?php unset($__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b)): ?>
<?php $component = $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b; ?>
<?php unset($__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b); ?>
<?php endif; ?>
<?php /**PATH C:\Rac\rac-laravel\rac-laravel\resources\views/gestao/atletas/show.blade.php ENDPATH**/ ?>