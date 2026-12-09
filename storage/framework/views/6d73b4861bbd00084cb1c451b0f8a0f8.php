<?php use App\Models\SiteSetting; use App\Support\Labels; $c = SiteSetting::pick('contacts'); ?>
<?php if (isset($component)) { $__componentOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf2a1b2b34b0a376d40858ac9c2a946a5 = $attributes; } ?>
<?php $component = App\View\Components\SiteLayout::resolve(['title' => 'Contactos'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SiteLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php echo $__env->make('site.partials.hero', ['h' => 'Contactos'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 lg:grid-cols-2">
        <div class="card space-y-4 p-6">
            <?php if(in_array($c['address_status'] ?? '', Labels::PUBLIC_STATUSES)): ?><div><div class="label">Morada</div><p><?php echo e($c['address']); ?></p></div><?php endif; ?>
            <?php if(! empty($c['email'])): ?><div><div class="label">Email</div><a class="text-brand-700" href="mailto:<?php echo e($c['email']); ?>"><?php echo e($c['email']); ?></a></div><?php endif; ?>
            <?php if(! empty($c['phone'])): ?><div><div class="label">Telefone</div><a class="text-brand-700" href="tel:<?php echo e(preg_replace('/\s+/', '', $c['phone'])); ?>"><?php echo e($c['phone']); ?></a></div><?php endif; ?>
            <?php if(! empty($c['hours'])): ?><div><div class="label">Horário</div><p class="whitespace-pre-line"><?php echo e($c['hours']); ?></p></div><?php endif; ?>
            <?php if(empty($c['email']) && empty($c['phone'])): ?><p class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">O email e o telefone oficiais serão publicados após confirmação pela direção do clube. Entretanto, pode contactar o clube pelas redes sociais.</p><?php endif; ?>
            <div class="flex gap-3"><?php $__currentLoopData = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(! empty($c[$k])): ?><a class="btn-secondary" href="<?php echo e($c[$k]); ?>" target="_blank" rel="noopener"><?php echo e($l); ?></a><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <?php if(! empty($c['nif'])): ?><p class="text-sm text-slate-500">NIF <?php echo e($c['nif']); ?></p><?php endif; ?>
        </div>
        <div class="card overflow-hidden">
            <?php if(! empty($c['map_embed_url']) && str_starts_with($c['map_embed_url'], 'https://')): ?>
                <iframe src="<?php echo e($c['map_embed_url']); ?>" class="h-full min-h-80 w-full" loading="lazy" referrerpolicy="no-referrer" title="Mapa"></iframe>
            <?php else: ?>
                <div class="grid h-full min-h-80 place-items-center bg-slate-50 p-6 text-center text-sm text-slate-500">Complexo Desportivo de Azevido, Rebordosa<br>(mapa disponível quando configurado em Conteúdos → Contactos)</div>
            <?php endif; ?>
        </div>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/contactos.blade.php ENDPATH**/ ?>