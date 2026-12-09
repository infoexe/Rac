<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Galeria'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Galeria'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto max-w-7xl px-4 py-12" x-data="{ open: null }">
        <?php $__empty_1 = true; $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <h2 class="mb-3 mt-6 text-xl font-bold text-brand-900"><?php echo e($album); ?></h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($m->type === 'video' && $m->video_url): ?>
                        <a href="<?php echo e($m->video_url); ?>" target="_blank" rel="noopener" class="card grid aspect-video place-items-center bg-brand-900 p-3 text-center text-white">▶ <?php echo e($m->title); ?></a>
                    <?php elseif($m->path): ?>
                        <button class="group relative aspect-square overflow-hidden rounded-xl" @click="open = <?php echo \Illuminate\Support\Js::from(['src' => asset('storage/'.$m->path), 'title' => $m->title, 'credits' => $m->credits])->toHtml() ?>">
                            <img src="<?php echo e(asset('storage/'.$m->path)); ?>" class="h-full w-full object-cover transition group-hover:scale-105" alt="<?php echo e($m->title); ?>" loading="lazy"></button>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-slate-500">A galeria será atualizada com fotografias cedidas e autorizadas pelo clube.</p>
        <?php endif; ?>
        <template x-if="open"><div class="fixed inset-0 z-50 grid place-items-center bg-black/80 p-4" @click="open = null">
            <figure class="max-w-4xl"><img :src="open.src" class="max-h-[80vh] rounded-lg" :alt="open.title"><figcaption class="mt-2 text-center text-sm text-white"><span x-text="open.title"></span> <span class="opacity-70" x-show="open.credits" x-text="'· ' + open.credits"></span></figcaption></figure>
        </div></template>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/galeria.blade.php ENDPATH**/ ?>