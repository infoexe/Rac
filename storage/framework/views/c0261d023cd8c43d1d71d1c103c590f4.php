<?php use App\Models\SiteSetting; $h = SiteSetting::pick('history'); $club = SiteSetting::pick('club'); ?>
<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'História'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'História', 'sub' => $h['intro'] ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 lg:grid-cols-3">
        <div class="prose-club lg:col-span-2">
            <?php echo $__env->make('site.partials.paras', ['text' => $h['body'] ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(! empty($h['nickname_note'])): ?><p class="italic"><?php echo e($h['nickname_note']); ?></p><?php endif; ?>
            <?php if($events->count()): ?>
                <h2 class="mt-10 mb-4 text-xl font-bold text-brand-900">Cronologia</h2>
                <ol class="relative space-y-6 border-l-2 border-brand-200 pl-6">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="relative"><span class="absolute -left-[33px] top-1 h-4 w-4 rounded-full border-2 border-white bg-brand-600"></span>
                            <div class="text-sm font-semibold text-brand-700"><?php echo e($e->date_label ?? $e->year); ?></div>
                            <div class="font-semibold"><?php echo e($e->title); ?></div>
                            <?php if($e->description): ?><p class="!mb-1 text-sm"><?php echo e($e->description); ?></p><?php endif; ?>
                            <?php if($e->source_url): ?><a class="text-xs text-slate-400 underline" href="<?php echo e($e->source_url); ?>" target="_blank" rel="noopener">Fonte<?php echo e($e->source_name ? ': '.$e->source_name : ''); ?></a><?php endif; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ol>
            <?php endif; ?>
        </div>
        <aside class="space-y-6">
            <div class="card p-5"><h3 class="font-semibold text-brand-900">Ficha do clube</h3>
                <dl class="mt-3 space-y-2 text-sm">
                    <div><dt class="text-slate-500">Fundação</dt><dd>20 de maio de 1966</dd></div>
                    <div><dt class="text-slate-500">Localidade</dt><dd><?php echo e($club['location'] ?? ''); ?></dd></div>
                    <?php if(! empty($club['nickname'])): ?><div><dt class="text-slate-500">Alcunha</dt><dd><?php echo e($club['nickname']); ?></dd></div><?php endif; ?>
                </dl></div>
            <?php if($officials->count()): ?><div class="card p-5"><h3 class="font-semibold text-brand-900">Presidentes</h3>
                <ul class="mt-3 space-y-1 text-sm"><?php $__currentLoopData = $officials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($o->full_name); ?> <span class="text-slate-500"><?php echo e($o->start_label); ?><?php echo e($o->end_label ? '–'.$o->end_label : ''); ?></span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php if($honours->count()): ?><div class="card p-5"><h3 class="font-semibold text-brand-900">Palmarés</h3>
                <ul class="mt-3 space-y-1 text-sm"><?php $__currentLoopData = $honours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><strong><?php echo e($o->season); ?></strong> · <?php echo e($o->achievement); ?> — <?php echo e($o->competition); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php if($competitions->count()): ?><div class="card p-5"><h3 class="font-semibold text-brand-900">Percurso competitivo</h3>
                <ul class="mt-3 space-y-1 text-sm"><?php $__currentLoopData = $competitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><strong><?php echo e($c->season); ?></strong> · <?php echo e($c->competition); ?><?php if($c->result): ?> — <?php echo e($c->result); ?><?php endif; ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php if($pending): ?><p class="rounded-lg bg-amber-50 p-3 text-xs text-amber-900">Há <?php echo e($pending); ?> elementos históricos a aguardar confirmação da direção do clube; serão publicados depois de confirmados.</p><?php endif; ?>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/historia.blade.php ENDPATH**/ ?>