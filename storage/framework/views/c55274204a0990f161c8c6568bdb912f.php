<?php
    use App\Models\SiteSetting; use App\Support\Labels;
    $club = SiteSetting::pick('club'); $contacts = SiteSetting::pick('contacts');
    $crest = ! empty($club['crest_path']) && in_array($club['crest_status'] ?? '', Labels::PUBLIC_STATUSES) ? asset('storage/'.$club['crest_path']) : null;
    $nav = [['Início', 'site.inicio'], ['História', 'site.historia'], ['Notícias', 'site.noticias'], ['Sénior', 'site.senior'], ['Formação', 'site.formacao'],
        ['Equipas', 'site.equipas'], ['Galeria', 'site.galeria'], ['Estádio', 'site.estadio'], ['Patrocinadores', 'site.patrocinadores'], ['Contactos', 'site.contactos']];
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ? $title.' · ' : ''); ?><?php echo e($club['name'] ?? 'Rebordosa Atlético Clube'); ?></title>
    <meta name="description" content="<?php echo e($description ?? 'Site oficial do Rebordosa Atlético Clube, fundado em 1966 em Rebordosa, Paredes.'); ?>">
    <meta property="og:title" content="<?php echo e($title ?? ($club['name'] ?? 'Rebordosa Atlético Clube')); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex min-h-screen flex-col" x-data="{ menu: false }">
    <header class="sticky top-0 z-40 bg-brand-800 text-white shadow">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4">
            <a href="<?php echo e(route('site.inicio')); ?>" class="flex items-center gap-3">
                <?php if($crest): ?><img src="<?php echo e($crest); ?>" alt="Emblema" class="h-10 w-10 object-contain">
                <?php else: ?><span class="grid h-10 w-10 place-items-center rounded-full bg-white text-xs font-black text-brand-800">RAC</span><?php endif; ?>
                <span class="leading-tight"><span class="block font-semibold">Rebordosa AC</span><span class="block text-[11px] text-brand-200">Desde 1966</span></span>
            </a>
            <nav class="ml-auto hidden items-center gap-1 xl:flex">
                <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l, $r]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($r)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['whitespace-nowrap rounded-md px-2.5 py-1.5 text-sm', 'bg-white/15 font-medium' => request()->routeIs($r), 'text-brand-100 hover:bg-white/10' => ! request()->routeIs($r)]); ?>"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('login')); ?>" class="ml-2 whitespace-nowrap rounded-md bg-white px-3 py-1.5 text-sm font-semibold text-brand-800 hover:bg-brand-50">Área Reservada</a>
            </nav>
            <button class="ml-auto rounded-md p-2 hover:bg-white/10 xl:hidden" @click="menu = !menu" aria-label="Menu">☰</button>
        </div>
        <nav class="border-t border-white/10 px-4 pb-3 xl:hidden" x-show="menu" x-cloak>
            <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l, $r]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($r)); ?>" class="block rounded-md px-2 py-2 text-sm hover:bg-white/10"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('login')); ?>" class="mt-2 block rounded-md bg-white px-3 py-2 text-center text-sm font-semibold text-brand-800">Área Reservada</a>
        </nav>
    </header>

    <main class="flex-1"><?php echo e($slot); ?></main>

    <footer class="mt-16 bg-brand-900 text-brand-100">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-3">
            <div><div class="font-semibold text-white"><?php echo e($club['name'] ?? 'Rebordosa Atlético Clube'); ?></div>
                <p class="mt-2 text-sm">Fundado a 20 de maio de 1966 · <?php echo e($club['location'] ?? 'Rebordosa, Paredes'); ?></p>
                <?php if(! empty($contacts['nif'])): ?><p class="text-sm">NIF <?php echo e($contacts['nif']); ?></p><?php endif; ?></div>
            <div class="text-sm"><div class="font-semibold text-white">Contactos</div>
                <?php if(in_array($contacts['address_status'] ?? '', Labels::PUBLIC_STATUSES)): ?><p class="mt-2"><?php echo e($contacts['address']); ?></p><?php endif; ?>
                <?php if(! empty($contacts['email'])): ?><p><?php echo e($contacts['email']); ?></p><?php endif; ?> <?php if(! empty($contacts['phone'])): ?><p><?php echo e($contacts['phone']); ?></p><?php endif; ?>
                <div class="mt-2 flex gap-3"><?php $__currentLoopData = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(! empty($contacts[$k])): ?><a class="underline hover:text-white" href="<?php echo e($contacts[$k]); ?>" target="_blank" rel="noopener"><?php echo e($l); ?></a><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
            <div class="text-xs text-brand-300">
                <p>A informação histórica e desportiva foi recolhida de fontes públicas, com a fonte e a data de consulta registadas. Conteúdos que dependem de confirmação da direção do clube só são publicados depois de confirmados.</p>
                <p class="mt-2">© <?php echo e(date('Y')); ?> Rebordosa Atlético Clube.</p></div>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/layouts/site.blade.php ENDPATH**/ ?>