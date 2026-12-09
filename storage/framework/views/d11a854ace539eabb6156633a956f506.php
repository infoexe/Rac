<?php use App\Support\Labels; $editing = $a->exists; ?>
<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => $editing ? 'Editar atleta' : 'Novo atleta'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <form method="POST" enctype="multipart/form-data" action="<?php echo e($editing ? route('gestao.atletas.update', $a) : route('gestao.atletas.store')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <div class="card grid gap-4 p-5 md:grid-cols-3">
            <h2 class="font-semibold md:col-span-3">Identificação e dados desportivos</h2>
            <div class="md:col-span-2"><label class="label">Nome completo *</label><input class="input" name="full_name" value="<?php echo e(old('full_name', $a->full_name)); ?>" required></div>
            <div><label class="label">Data de nascimento</label><input class="input" type="date" name="birth_date" value="<?php echo e(old('birth_date', $a->birth_date?->format('Y-m-d'))); ?>"></div>
            <div><label class="label">Escalão</label><select class="input" name="age_group_id"><option value="">—</option>
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>" <?php if(old('age_group_id', $a->age_group_id) == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Equipa</label><select class="input" name="team_id"><option value="">—</option>
                <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(old('team_id', $a->team_id) == $t->id): echo 'selected'; endif; ?>><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Posição</label><select class="input" name="position"><option value="">—</option>
                <?php $__currentLoopData = Labels::POSITIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(old('position', $a->position) === $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Pé preferido</label><select class="input" name="preferred_foot"><option value="">—</option>
                <?php $__currentLoopData = ['direito' => 'Direito', 'esquerdo' => 'Esquerdo', 'ambos' => 'Ambos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('preferred_foot', $a->preferred_foot) === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Nº camisola</label><input class="input" type="number" min="1" max="99" name="shirt_number" value="<?php echo e(old('shirt_number', $a->shirt_number)); ?>"></div>
            <div><label class="label">Nº federação (FPF)</label><input class="input" name="federation_number" value="<?php echo e(old('federation_number', $a->federation_number)); ?>"></div>
            <div><label class="label">Estado da inscrição *</label><select class="input" name="registration_status">
                <?php $__currentLoopData = Labels::REGISTRATION; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('registration_status', $a->registration_status) === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Exame médico válido até</label><input class="input" type="date" name="medical_exam_until" value="<?php echo e(old('medical_exam_until', $a->medical_exam_until?->format('Y-m-d'))); ?>"></div>
            <div class="md:col-span-2"><label class="label">Fotografia</label><input class="input" type="file" name="photo" accept="image/*">
                <p class="mt-1 text-xs text-slate-500">Guardada em área privada, visível apenas na área de gestão. Requer consentimento de utilização de imagem.</p>
                <?php if($a->photo_path): ?><label class="mt-1 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_photo" value="1" class="rounded"> Remover fotografia atual</label><?php endif; ?></div>
        </div>
        <div class="card grid gap-4 p-5 md:grid-cols-3">
            <h2 class="font-semibold md:col-span-3">Contactos e encarregado de educação</h2>
            <div><label class="label">Telefone</label><input class="input" name="phone" value="<?php echo e(old('phone', $a->phone)); ?>"></div>
            <div><label class="label">Email</label><input class="input" type="email" name="email" value="<?php echo e(old('email', $a->email)); ?>"></div>
            <div></div>
            <div><label class="label">Encarregado de educação</label><input class="input" name="guardian_name" value="<?php echo e(old('guardian_name', $a->guardian_name)); ?>"></div>
            <div><label class="label">Parentesco</label><input class="input" name="guardian_relation" value="<?php echo e(old('guardian_relation', $a->guardian_relation)); ?>"></div>
            <div><label class="label">Telefone EE</label><input class="input" name="guardian_phone" value="<?php echo e(old('guardian_phone', $a->guardian_phone)); ?>"></div>
            <div><label class="label">Email EE</label><input class="input" type="email" name="guardian_email" value="<?php echo e(old('guardian_email', $a->guardian_email)); ?>"></div>
            <div class="md:col-span-3"><label class="label">Notas</label><textarea class="input" name="notes" rows="3"><?php echo e(old('notes', $a->notes)); ?></textarea></div>
        </div>
        <div class="card space-y-2 p-5">
            <h2 class="font-semibold">Consentimentos (RGPD)</h2>
            <input type="hidden" name="consent_data" value="0"><input type="hidden" name="consent_photos" value="0">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="consent_data" value="1" class="rounded" <?php if(old('consent_data', $a->consent_data)): echo 'checked'; endif; ?>> Consentimento para tratamento de dados pessoais (pelo encarregado de educação, se menor)</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="consent_photos" value="1" class="rounded" <?php if(old('consent_photos', $a->consent_photos)): echo 'checked'; endif; ?>> Consentimento para utilização de fotografias</label>
            <div class="w-60"><label class="label">Data do consentimento</label><input class="input" type="date" name="consent_date" value="<?php echo e(old('consent_date', $a->consent_date?->format('Y-m-d'))); ?>"></div>
        </div>
        <div class="flex gap-2"><button class="btn-primary">Gravar</button><a class="btn-ghost" href="<?php echo e($editing ? route('gestao.atletas.show', $a) : route('gestao.atletas.index')); ?>">Cancelar</a></div>
    </form>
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
<?php /**PATH C:\Rac\rac-laravel\rac-laravel\resources\views/gestao/atletas/form.blade.php ENDPATH**/ ?>