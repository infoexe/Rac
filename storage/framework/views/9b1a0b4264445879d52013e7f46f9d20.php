<?php use App\Models\SiteSetting; $home = SiteSetting::pick('home'); ?>
<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <section class="relative overflow-hidden bg-brand-800 text-white">
        <?php if(! empty($home['hero_image_path'])): ?><img src="<?php echo e(asset('storage/'.$home['hero_image_path'])); ?>" class="absolute inset-0 h-full w-full object-cover opacity-30" alt=""><?php endif; ?>
        <div class="relative mx-auto max-w-7xl px-4 py-20 md:py-28">
            <h1 class="max-w-3xl text-4xl font-extrabold tracking-tight md:text-6xl"><?php echo e($home['hero_title'] ?? 'Rebordosa Atlético Clube'); ?></h1>
            <p class="mt-4 max-w-2xl text-lg text-brand-100"><?php echo e($home['hero_subtitle'] ?? ''); ?></p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?php echo e(route('site.senior')); ?>" class="rounded-lg bg-white px-5 py-2.5 font-semibold text-brand-800 hover:bg-brand-50">Futebol Sénior</a>
                <?php if(! empty($home['cta_label'])): ?><a href="<?php echo e($home['cta_href'] ?? '#'); ?>" class="rounded-lg border border-white/50 px-5 py-2.5 font-semibold hover:bg-white/10"><?php echo e($home['cta_label']); ?></a><?php endif; ?>
            </div>
        </div>
    </section>
    <?php if(! empty($home['highlights'])): ?>
        <section class="border-b border-slate-200 bg-white"><div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 px-4 py-6 md:grid-cols-4">
            <?php $__currentLoopData = $home['highlights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><div class="text-xs uppercase tracking-wide text-slate-500"><?php echo e($h['label']); ?></div><div class="font-semibold text-brand-800"><?php echo e($h['value']); ?></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div></section>
    <?php endif; ?>

    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 lg:grid-cols-2">
        <section>
            <h2 class="mb-4 text-2xl font-bold text-brand-900">Próximos jogos</h2>
            <div class="space-y-3"><?php $__empty_1 = true; $__currentLoopData = $next; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('site.partials.game', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Calendário a anunciar.</p> <?php endif; ?></div>
        </section>
        <section>
            <h2 class="mb-4 text-2xl font-bold text-brand-900">Últimos resultados</h2>
            <div class="space-y-3"><?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('site.partials.game', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Sem resultados registados.</p> <?php endif; ?></div>
        </section>
    </div>

    <section class="bg-slate-50 py-12"><div class="mx-auto max-w-7xl px-4">
        <div class="mb-4 flex items-end justify-between"><h2 class="text-2xl font-bold text-brand-900">Notícias</h2><a href="<?php echo e(route('site.noticias')); ?>" class="text-sm font-medium text-brand-700">Todas as notícias →</a></div>
        <div class="grid gap-4 md:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('site.noticia', $n->slug)); ?>" class="card overflow-hidden hover:shadow-md">
                    <?php if($n->cover_path): ?><img src="<?php echo e(asset('storage/'.$n->cover_path)); ?>" class="h-44 w-full object-cover" alt=""><?php else: ?><div class="h-2 bg-brand-600"></div><?php endif; ?>
                    <div class="p-4"><div class="text-xs text-slate-500"><?php echo e($n->published_at?->translatedFormat('j \d\e F Y')); ?></div><div class="mt-1 font-semibold"><?php echo e($n->title); ?></div><p class="mt-1 text-sm text-slate-600"><?php echo e($n->excerpt); ?></p></div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-500">Sem notícias publicadas.</p> <?php endif; ?>
        </div>
    </div></section>

    <?php if($sponsors->count()): ?>
        <section class="mx-auto max-w-7xl px-4 py-12">
            <h2 class="mb-4 text-center text-sm font-semibold uppercase tracking-wider text-slate-500">Parceiros e patrocinadores</h2>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <?php $__currentLoopData = $sponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($s->logo_path): ?><img src="<?php echo e(asset('storage/'.$s->logo_path)); ?>" alt="<?php echo e($s->name); ?>" class="h-12 object-contain"><?php else: ?><span class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700"><?php echo e($s->name); ?></span><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/home.blade.php ENDPATH**/ ?>