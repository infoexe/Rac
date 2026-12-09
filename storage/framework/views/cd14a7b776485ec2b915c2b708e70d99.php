<?php use App\Support\Labels; $u = auth()->user(); $q = request()->query(); ?>
<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => 'Atletas'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <a class="btn-secondary" href="<?php echo e(route('gestao.atletas.excel', $q)); ?>">Exportar Excel</a>
        <a class="btn-secondary" href="<?php echo e(route('gestao.atletas.pdf', $q)); ?>">Exportar PDF</a>
        <?php if($u->isManager()): ?>
            <a class="btn-secondary" href="<?php echo e(route('gestao.atletas.importar')); ?>">Importar</a>
            <a class="btn-primary" href="<?php echo e(route('gestao.atletas.create')); ?>">+ Novo atleta</a>
        <?php endif; ?>
     <?php $__env->endSlot(); ?>

    <form class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-3 xl:grid-cols-7" method="GET">
        <div class="col-span-2"><label class="label">Pesquisar</label><input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nome ou nº federação"></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>" <?php if(request('escalao') == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option>
            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(request('equipa') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Posição</label><select class="input" name="posicao"><option value="">Todas</option>
            <?php $__currentLoopData = Labels::POSITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('posicao') === $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Inscrição</label><select class="input" name="inscricao"><option value="">Todas</option>
            <?php $__currentLoopData = Labels::REGISTRATION; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('inscricao') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="flex items-end gap-2">
            <label class="flex items-center gap-1.5 pb-2 text-sm text-slate-600"><input type="checkbox" name="arquivo" value="1" <?php if(request('arquivo') === '1'): echo 'checked'; endif; ?> class="rounded"> Arquivados</label>
        </div>
        <div class="col-span-full flex gap-2"><button class="btn-primary">Filtrar</button><a class="btn-ghost" href="<?php echo e(route('gestao.atletas.index')); ?>">Limpar</a>
            <span class="ml-auto self-center text-sm text-slate-500"><?php echo e($athletes->total()); ?> atleta(s)</span></div>
    </form>

    <?php if (! ($u->canSeePersonalData())): ?>
        <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-600">Perfil Consulta: os contactos e dados dos encarregados de educação estão ocultos.</div>
    <?php endif; ?>

    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th></th><th>Nome</th><th>Idade</th><th>Escalão</th><th>Equipa</th><th>Posição</th><th>Nº FPF</th><th>Inscrição</th><?php if($u->canSeePersonalData()): ?><th>Encarregado / Contacto</th><?php endif; ?></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $athletes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50">
                    <td class="w-10"><?php if($a->photo_path): ?><img src="<?php echo e(route('gestao.atletas.foto', $a)); ?>" class="h-8 w-8 rounded-full object-cover" alt=""><?php else: ?><div class="grid h-8 w-8 place-items-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700"><?php echo e(mb_substr(str_replace('[DEMO] ', '', $a->full_name), 0, 1)); ?></div><?php endif; ?></td>
                    <td><a href="<?php echo e(route('gestao.atletas.show', $a)); ?>" class="font-medium text-brand-700 hover:underline"><?php echo e(str_replace('[DEMO] ', '', $a->full_name)); ?></a>
                        <?php if($a->is_demo): ?><span class="badge ml-1 bg-amber-100 text-amber-800">DEMO</span><?php endif; ?>
                        <?php if($a->isMinor() && ! $a->consent_data): ?><span class="badge ml-1 bg-red-100 text-red-700" title="Menor sem consentimento de tratamento de dados registado">sem consentimento</span><?php endif; ?></td>
                    <td class="tabular-nums"><?php echo e($a->age() ?? '—'); ?></td>
                    <td><?php echo e($a->ageGroup->name ?? '—'); ?></td>
                    <td><?php echo e($a->team?->shortName() ?? '—'); ?></td>
                    <td><?php echo e($a->position ?? '—'); ?></td>
                    <td class="tabular-nums"><?php echo e($a->federation_number ?? '—'); ?></td>
                    <td><?php echo $__env->make('gestao.atletas.status', ['s' => $a->registration_status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                    <?php if($u->canSeePersonalData()): ?><td class="text-xs text-slate-600"><?php echo e($a->guardian_name ?? ''); ?><br><?php echo e($a->guardian_phone ?? $a->phone); ?></td><?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="py-8 text-center text-slate-500">Nenhum atleta encontrado com estes filtros.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($athletes->links()); ?></div>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/gestao/atletas/index.blade.php ENDPATH**/ ?>