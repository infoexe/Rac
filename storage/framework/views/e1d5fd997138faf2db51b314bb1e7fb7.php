<?php use App\Models\SiteSetting; $r = SiteSetting::pick('recruitment'); $public = in_array($r['status'] ?? '', \App\Support\Labels::PUBLIC_STATUSES); ?>
<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Formação'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Formação', 'sub' => 'O futebol de formação do Rebordosa Atlético Clube.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="mb-4 text-xl font-bold text-brand-900">Equipas de formação</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <?php $__empty_1 = true; $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('site.equipa', $t)); ?>" class="card flex items-center gap-3 p-4 hover:shadow-md"><span class="h-10 w-1.5 rounded-full" style="background: <?php echo e($t->color); ?>"></span>
                        <div><div class="font-semibold"><?php echo e($t->name); ?></div><div class="text-sm text-slate-500"><?php echo e($t->ageGroup->name ?? ''); ?> · <?php echo e($t->season); ?></div></div></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-slate-500 sm:col-span-2">As equipas de formação da época serão apresentadas em breve.</p>
                <?php endif; ?>
            </div>
            <h2 class="mt-10 mb-4 text-xl font-bold text-brand-900">Escalões</h2>
            <div class="flex flex-wrap gap-2"><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="rounded-full bg-brand-50 px-3 py-1 text-sm text-brand-800"><?php echo e($g->name); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </div>
        <aside class="card h-fit p-5">
            <h3 class="font-semibold text-brand-900">Inscrições e captações</h3>
            <p class="mt-2 text-sm text-slate-700"><?php echo e($public ? $r['text'] : 'Para informações sobre inscrições, contacte o clube.'); ?></p>
            <?php if($public && ! empty($r['contact'])): ?><p class="mt-2 text-sm font-medium"><?php echo e($r['contact']); ?></p><?php endif; ?>
            <a href="<?php echo e(route('site.contactos')); ?>" class="btn-primary mt-4">Contactos</a>
            <p class="mt-4 text-xs text-slate-500">Por proteção dos menores, o site não publica nomes, fotografias ou dados dos jovens atletas sem autorização dos encarregados de educação.</p>
        </aside>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/formacao.blade.php ENDPATH**/ ?>