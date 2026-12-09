<?php use App\Models\SiteSetting; $f = SiteSetting::pick('facilities'); ?>
<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Estádio e Instalações'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Estádio e Instalações', 'sub' => $f['complex_name'] ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-3">
        <div class="prose-club lg:col-span-2">
            <?php if(! empty($f['photo_path'])): ?><img src="<?php echo e(asset('storage/'.$f['photo_path'])); ?>" class="mb-6 w-full rounded-xl" alt=""><?php endif; ?>
            <h2 class="mb-2 text-xl font-bold text-brand-900"><?php echo e($f['stadium_name'] ?? 'Estádio'); ?></h2>
            <?php echo $__env->make('site.partials.paras', ['text' => $f['stadium_text'] ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <h2 class="mb-2 mt-8 text-xl font-bold text-brand-900"><?php echo e($f['complex_name'] ?? 'Complexo desportivo'); ?></h2>
            <?php echo $__env->make('site.partials.paras', ['text' => $f['complex_text'] ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if(! empty($f['stadium_pending'])): ?><p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900"><?php echo e($f['stadium_pending']); ?></p><?php endif; ?>
        </div>
        <aside class="space-y-3">
            <h3 class="font-semibold text-brand-900">Os três campos</h3>
            <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card flex items-center gap-3 p-4"><span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['grid h-10 w-10 place-items-center rounded-lg font-bold text-white', 'bg-emerald-600' => $fl->surface === 'relva', 'bg-sky-600' => $fl->surface !== 'relva']); ?>"><?php echo e($fl->id); ?></span>
                    <div><div class="font-medium"><?php echo e($fl->name); ?></div><div class="text-sm text-slate-500"><?php echo e($fl->surface === 'relva' ? 'Relva natural' : 'Relva sintética'); ?></div></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if(! empty($f['fields_note'])): ?><p class="text-xs text-slate-500"><?php echo e($f['fields_note']); ?></p><?php endif; ?>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/estadio.blade.php ENDPATH**/ ?>