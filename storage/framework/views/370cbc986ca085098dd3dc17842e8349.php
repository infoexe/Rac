<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Patrocinadores'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Patrocinadores e parceiros', 'sub' => 'Quem apoia o Rebordosa Atlético Clube.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto max-w-7xl px-4 py-12">
        <?php $__empty_1 = true; $__currentLoopData = $sponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tier => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <h2 class="mb-3 mt-6 text-xl font-bold text-brand-900"><?php echo e(\App\Support\Labels::TIERS[$tier] ?? $tier); ?></h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card p-5 text-center">
                        <?php if($s->logo_path): ?><img src="<?php echo e(asset('storage/'.$s->logo_path)); ?>" class="mx-auto h-16 object-contain" alt="<?php echo e($s->name); ?>"><?php endif; ?>
                        <div class="mt-2 font-semibold"><?php echo e($s->name); ?></div>
                        <?php if($s->description): ?><p class="mt-1 text-sm text-slate-500"><?php echo e($s->description); ?></p><?php endif; ?>
                        <?php if($s->website): ?><a href="<?php echo e($s->website); ?>" class="mt-2 inline-block text-sm text-brand-700" target="_blank" rel="noopener">Website ↗</a><?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Lista de patrocinadores a anunciar.</p> <?php endif; ?>
        <div class="card mt-10 bg-brand-50 p-6 text-center"><h3 class="font-semibold text-brand-900">Quer apoiar o clube?</h3><p class="mt-1 text-sm text-slate-600">Fale connosco sobre oportunidades de patrocínio.</p><a href="<?php echo e(route('site.contactos')); ?>" class="btn-primary mt-3">Contactar</a></div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5)): ?>
<?php $attributes = $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5; ?>
<?php unset($__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5)): ?>
<?php $component = $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5; ?>
<?php unset($__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/patrocinadores.blade.php ENDPATH**/ ?>