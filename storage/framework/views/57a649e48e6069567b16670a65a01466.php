<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => $n->title,'description' => $n->excerpt] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <article class="mx-auto max-w-3xl px-4 py-12">
        <a href="<?php echo e(route('site.noticias')); ?>" class="text-sm text-brand-700">← Notícias</a>
        <div class="mt-4 text-sm text-slate-500"><?php echo e($n->published_at?->translatedFormat('j \d\e F Y')); ?></div>
        <h1 class="mt-1 text-3xl font-bold text-brand-900"><?php echo e($n->title); ?></h1>
        <?php if($n->cover_path): ?><img src="<?php echo e(asset('storage/'.$n->cover_path)); ?>" class="mt-6 w-full rounded-xl" alt=""><?php endif; ?>
        <div class="prose-club mt-6"><?php if($n->excerpt): ?><p class="text-lg"><?php echo e($n->excerpt); ?></p><?php endif; ?> <?php echo $__env->make('site.partials.paras', ['text' => $n->body], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <?php if($n->source_url): ?><p class="mt-6 text-sm"><a href="<?php echo e($n->source_url); ?>" class="font-medium text-brand-700 underline" target="_blank" rel="noopener">Ler na fonte original ↗</a></p><?php endif; ?>
    </article>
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
<?php /**PATH C:\Rac\rac-laravel\rac-laravel\resources\views/site/noticia.blade.php ENDPATH**/ ?>