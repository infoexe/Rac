<?php
    $u = auth()->user();
    $menu = [
        ['1', 'Visão Geral', 'gestao.inicio', 'gestao.inicio', 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['2', 'Atletas', 'gestao.atletas.index', 'gestao.atletas.*', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21v-1a6 6 0 0112 0v1'],
        ['3', 'Equipas Técnicas', 'gestao.staff.index', 'gestao.staff.*', 'M17 20h5v-2a3 3 0 00-5-2M9 20H2v-2a4 4 0 017-3m8-8a3 3 0 11-6 0 3 3 0 016 0z'],
        ['4', 'Jogos e Treinos', 'gestao.calendario', 'gestao.calendario|gestao.marcacoes.*', 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['5', 'Gestão de Horários', 'gestao.horarios', 'gestao.horarios', 'M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    if ($u->isAdmin()) $menu[] = ['6', 'Gestão de Utilizadores', 'gestao.utilizadores.index', 'gestao.utilizadores.*', 'M12 11c1.7 0 3-1.3 3-3s-1.3-3-3-3-3 1.3-3 3 1.3 3 3 3zm-7 9a7 7 0 0114 0'];
    $extra = [['Equipas e Escalões', 'gestao.equipas.index', 'gestao.equipas.*']];
    if ($u->isAdmin()) {
        $extra[] = ['Conteúdos do site', 'gestao.conteudos.home', 'gestao.conteudos.*'];
        $extra[] = ['Sistema e cópias', 'gestao.sistema.index', 'gestao.sistema.*'];
    }
    $isActive = fn ($pattern) => collect(explode('|', $pattern))->contains(fn ($p) => request()->routeIs($p));
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="noindex">
    <title><?php echo e($title ?? 'Gestão'); ?> · Rebordosa AC</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-slate-50" x-data="{ nav: false }">
<div class="flex min-h-screen">
    <aside class="no-print fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-brand-900 text-brand-100 transition lg:translate-x-0" :class="nav && 'translate-x-0'">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
            <div class="grid h-9 w-9 place-items-center rounded-full bg-white text-sm font-black text-brand-800">RAC</div>
            <div class="leading-tight"><div class="font-semibold text-white">Rebordosa AC</div><div class="text-xs text-brand-300">Área de gestão</div></div>
        </div>
        <nav class="space-y-1 p-3">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n, $label, $route, $pattern, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                    'bg-white text-brand-900' => $isActive($pattern), 'hover:bg-white/10' => ! $isActive($pattern)]); ?>">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($icon); ?>"/></svg>
                    <span class="flex-1"><?php echo e($label); ?></span><span class="text-xs opacity-50"><?php echo e($n); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="px-3 pt-5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-brand-300">Mais</div>
            <?php $__currentLoopData = $extra; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $route, $pattern]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route($route)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['block rounded-lg px-3 py-2 text-sm transition', 'bg-white text-brand-900 font-medium' => $isActive($pattern), 'hover:bg-white/10' => ! $isActive($pattern)]); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('site.inicio')); ?>" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10" target="_blank">Ver site público ↗</a>
        </nav>
        <div class="absolute inset-x-0 bottom-0 border-t border-white/10 p-4 text-sm">
            <div class="truncate font-medium text-white"><?php echo e($u->name); ?></div>
            <div class="text-xs text-brand-300"><?php echo e(\App\Support\Labels::ROLES[$u->role]); ?></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2"><?php echo csrf_field(); ?><button class="text-xs text-brand-200 underline hover:text-white">Terminar sessão</button></form>
        </div>
    </aside>
    <div class="fixed inset-0 z-30 bg-black/40 lg:hidden" x-show="nav" x-cloak @click="nav = false"></div>

    <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
        <header class="no-print sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur lg:px-8">
            <button class="btn-ghost lg:hidden" @click="nav = true" aria-label="Abrir menu">☰</button>
            <h1 class="truncate text-lg font-semibold text-slate-900"><?php echo e($title ?? ''); ?></h1>
            <div class="ml-auto flex items-center gap-2"><?php echo e($actions ?? ''); ?></div>
        </header>
        <main class="flex-1 p-4 lg:p-8">
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo e($slot); ?>

        </main>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/layouts/gestao.blade.php ENDPATH**/ ?>