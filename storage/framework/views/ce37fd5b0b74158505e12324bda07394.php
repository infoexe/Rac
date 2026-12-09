<?php use App\Support\Labels; $u = auth()->user(); $m = $u->isManager(); ?>
<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => 'Equipas Técnicas'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<div x-data="{ edit: null, blank: { id: null, full_name: '', email: '', phone: '', qualification: '', license_number: '', notes: '', show_on_site: false, active: true } }">
    <form class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-6" method="GET">
        <div class="col-span-2"><label class="label">Pesquisar</label><input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nome"></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option>
            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(request('equipa') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>" <?php if(request('escalao') == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Função</label><select class="input" name="funcao"><option value="">Todas</option>
            <?php $__currentLoopData = Labels::STAFF_ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('funcao') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="flex items-end gap-2"><label class="flex items-center gap-1.5 pb-2 text-sm"><input type="checkbox" name="inativos" value="1" class="rounded" <?php if(request('inativos')): echo 'checked'; endif; ?>> Inativos</label><button class="btn-primary">Filtrar</button></div>
    </form>
    <?php if($m): ?><div class="mb-4"><button class="btn-primary" @click="edit = { ...blank }">+ Novo técnico</button></div><?php endif; ?>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['card p-4', 'opacity-60' => ! $s->active]); ?>">
                <div class="flex items-start gap-3">
                    <?php if($s->photo_path): ?><img src="<?php echo e(asset('storage/'.$s->photo_path)); ?>" class="h-12 w-12 rounded-full object-cover" alt="">
                    <?php else: ?><div class="grid h-12 w-12 place-items-center rounded-full bg-brand-100 font-semibold text-brand-700"><?php echo e(mb_substr($s->displayName(), 0, 1)); ?></div><?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <div class="font-semibold"><?php echo e($s->displayName()); ?>

                            <?php if($s->is_demo): ?><span class="badge bg-amber-100 text-amber-800">DEMO</span><?php endif; ?>
                            <?php if (! ($s->active)): ?><span class="badge bg-slate-200">Inativo</span><?php endif; ?>
                            <?php if($s->user): ?><span class="badge bg-brand-50 text-brand-700" title="Tem conta na plataforma">conta</span><?php endif; ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($s->qualification); ?><?php if($s->license_number): ?> · Licença <?php echo e($s->license_number); ?><?php endif; ?></div>
                        <?php if($personal && ($s->email || $s->phone)): ?><div class="mt-0.5 text-xs text-slate-600"><?php echo e($s->email); ?> <?php echo e($s->phone); ?></div><?php endif; ?>
                    </div>
                    <?php if($m): ?><button class="btn-ghost px-2 text-xs" @click="edit = <?php echo \Illuminate\Support\Js::from($s->only(['id', 'full_name', 'email', 'phone', 'qualification', 'license_number', 'notes', 'show_on_site', 'active']))->toHtml() ?>">Editar</button><?php endif; ?>
                </div>
                <ul class="mt-3 space-y-1 text-sm">
                    <?php $__empty_2 = true; $__currentLoopData = $s->teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full" style="background: <?php echo e($t->color); ?>"></span>
                            <span class="flex-1"><strong><?php echo e(Labels::STAFF_ROLES[$t->pivot->role] ?? $t->pivot->role); ?></strong> · <?php echo e($t->shortName()); ?></span>
                            <?php if($m): ?><form method="POST" action="<?php echo e(route('gestao.staff.unassign', $s)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="team_id" value="<?php echo e($t->id); ?>"><input type="hidden" name="role" value="<?php echo e($t->pivot->role); ?>"><button class="text-xs text-red-600" title="Remover função">✕</button></form><?php endif; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?> <li class="text-slate-500">Sem equipa atribuída.</li> <?php endif; ?>
                    <?php if($s->ageGroups->count()): ?><li class="text-slate-600">Coordena: <?php echo e($s->ageGroups->pluck('name')->join(', ')); ?></li><?php endif; ?>
                </ul>
                <?php if($m): ?>
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer text-brand-700">Atribuir função / coordenação</summary>
                        <form method="POST" action="<?php echo e(route('gestao.staff.assign', $s)); ?>" class="mt-2 flex gap-2"><?php echo csrf_field(); ?>
                            <select class="input" name="team_id" required><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>"><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                            <select class="input" name="role"><?php $__currentLoopData = Labels::STAFF_ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                            <button class="btn-secondary">OK</button></form>
                        <form method="POST" action="<?php echo e(route('gestao.staff.coordinate', $s)); ?>" class="mt-2"><?php echo csrf_field(); ?>
                            <div class="flex flex-wrap gap-x-3 gap-y-1"><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="flex items-center gap-1 text-xs"><input type="checkbox" class="rounded" name="age_groups[]" value="<?php echo e($g->id); ?>" <?php if($s->ageGroups->contains($g)): echo 'checked'; endif; ?>><?php echo e($g->name); ?></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                            <button class="btn-secondary mt-2">Gravar escalões coordenados</button></form>
                    </details>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-slate-500">Nenhum técnico encontrado.</p>
        <?php endif; ?>
    </div>

    <?php if($m): ?>
    <template x-if="edit">
        <div class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" @click.self="edit = null">
            <form method="POST" enctype="multipart/form-data" :action="edit.id ? '<?php echo e(url('gestao/equipas-tecnicas')); ?>/' + edit.id : '<?php echo e(route('gestao.staff.store')); ?>'" class="card grid w-full max-w-xl gap-3 p-5 sm:grid-cols-2">
                <?php echo csrf_field(); ?> <template x-if="edit.id"><input type="hidden" name="_method" value="PUT"></template>
                <h2 class="text-lg font-semibold sm:col-span-2" x-text="edit.id ? 'Editar técnico' : 'Novo técnico'"></h2>
                <div class="sm:col-span-2"><label class="label">Nome completo *</label><input class="input" name="full_name" x-model="edit.full_name" required></div>
                <div><label class="label">Email</label><input class="input" type="email" name="email" x-model="edit.email"></div>
                <div><label class="label">Telefone</label><input class="input" name="phone" x-model="edit.phone"></div>
                <div><label class="label">Habilitação / grau</label><input class="input" name="qualification" x-model="edit.qualification" placeholder="Ex.: UEFA B"></div>
                <div><label class="label">Nº licença</label><input class="input" name="license_number" x-model="edit.license_number"></div>
                <template x-if="!edit.id"><div class="contents">
                    <div><label class="label">Equipa</label><select class="input" name="team_id"><option value="">—</option><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>"><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div><label class="label">Função</label><select class="input" name="role"><?php $__currentLoopData = Labels::STAFF_ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                </div></template>
                <div class="sm:col-span-2"><label class="label">Fotografia</label><input class="input" type="file" name="photo" accept="image/*"></div>
                <div class="sm:col-span-2"><label class="label">Notas</label><textarea class="input" name="notes" rows="2" x-model="edit.notes"></textarea></div>
                <input type="hidden" name="show_on_site" value="0"><input type="hidden" name="active" value="0">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="show_on_site" value="1" x-model="edit.show_on_site"> Mostrar no site (nome e função)</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="rounded" name="active" value="1" x-model="edit.active"> Ativo</label>
                <div class="flex gap-2 sm:col-span-2"><button class="btn-primary">Gravar</button><button type="button" class="btn-ghost" @click="edit = null">Cancelar</button></div>
            </form>
        </div>
    </template>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/gestao/staff.blade.php ENDPATH**/ ?>