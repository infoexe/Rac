<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Futebol Sénior'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Futebol Sénior', 'sub' => $team ? trim(($team->competition ?? '').' · Época '.$team->season, ' ·') : null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto max-w-7xl px-4 py-12">
        <?php if(! $team): ?>
            <p class="text-slate-500">Informação da equipa sénior em breve.</p>
        <?php else: ?>
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    <?php if($team->photo_path): ?><img src="<?php echo e(asset('storage/'.$team->photo_path)); ?>" class="w-full rounded-xl" alt="Equipa sénior"><?php endif; ?>
                    <?php if($team->public_description): ?><p class="text-slate-700"><?php echo e($team->public_description); ?></p><?php endif; ?>
                    <h2 class="pt-4 text-xl font-bold text-brand-900">Próximos jogos</h2>
                    <?php $__empty_1 = true; $__currentLoopData = $next; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('site.partials.game', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Calendário a anunciar.</p> <?php endif; ?>
                    <h2 class="pt-6 text-xl font-bold text-brand-900">Resultados</h2>
                    <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('site.partials.game', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Sem resultados registados.</p> <?php endif; ?>
                </div>
                <aside class="space-y-4">
                    <div class="card p-5"><h3 class="font-semibold text-brand-900">Equipa técnica</h3>
                        <ul class="mt-3 space-y-2 text-sm"><?php $__empty_1 = true; $__currentLoopData = $coaches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><li><strong><?php echo e($c->full_name); ?></strong><br><span class="text-slate-500"><?php echo e(\App\Support\Labels::STAFF_ROLES[$c->pivot->role] ?? ''); ?></span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="text-slate-500">A anunciar.</li><?php endif; ?></ul></div>
                    <div class="card p-5 text-sm text-slate-600"><h3 class="font-semibold text-brand-900">Plantel</h3><p class="mt-2">O plantel será publicado pelo clube com a autorização dos jogadores.</p></div>
                    <p class="text-xs text-slate-500">Resultados e calendário recolhidos de fontes públicas (ligação “fonte” em cada jogo). Jogos sem hora publicada aparecem como “hora a confirmar”.</p>
                </aside>
            </div>
        <?php endif; ?>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/senior.blade.php ENDPATH**/ ?>