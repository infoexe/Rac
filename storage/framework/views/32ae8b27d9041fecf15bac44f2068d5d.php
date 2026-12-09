<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => 'Visão Geral'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php $__currentLoopData = $totals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-4"><div class="text-sm text-slate-500"><?php echo e($label); ?></div><div class="mt-1 text-3xl font-semibold tabular-nums"><?php echo e($value); ?></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if(count($conflicts)): ?>
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <div class="font-semibold">⚠ Alertas de conflito nos próximos 30 dias</div>
            <ul class="mt-1 list-inside list-disc">
                <?php $__currentLoopData = $conflicts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$a, $b]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($a->starts_at->format('d/m')); ?>, <?php echo e($a->field->name ?? 'Campo '.$a->field_id); ?>: <?php echo e($a->label()); ?> (<?php echo e($a->starts_at->format('H:i')); ?>–<?php echo e($a->ends_at->format('H:i')); ?>) sobrepõe-se a <?php echo e($b->label()); ?> (<?php echo e($b->starts_at->format('H:i')); ?>–<?php echo e($b->ends_at->format('H:i')); ?>)</li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">✓ Sem conflitos de campo nos próximos 30 dias.</div>
    <?php endif; ?>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-4">
                <div class="flex items-center justify-between">
                    <div class="font-semibold"><?php echo e($f['field']->name); ?></div>
                    <?php if($f['busy_now']): ?><span class="badge bg-red-100 text-red-700">● Ocupado agora</span><?php else: ?><span class="badge bg-emerald-100 text-emerald-700">● Livre agora</span><?php endif; ?>
                </div>
                <?php $__currentLoopData = ['today' => 'Ocupação hoje', 'week' => 'Ocupação esta semana']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mt-3 flex justify-between text-xs text-slate-500"><span><?php echo e($l); ?></span><span class="tabular-nums"><?php echo e($f[$k]); ?>%</span></div>
                    <div class="mt-1 h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-brand-600" style="width: <?php echo e($f[$k]); ?>%"></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="mt-2 text-xs text-slate-500"><?php echo e($f['count_today']); ?> marcação(ões) hoje · janela 08:00–23:00</div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Hoje</h2><a href="<?php echo e(route('gestao.horarios')); ?>" class="text-sm text-brand-600 hover:underline">Horários →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $todayActs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('partials.activity-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <li class="py-3 text-sm text-slate-500">Sem atividades marcadas para hoje.</li> <?php endif; ?>
            </ul>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Próximos jogos</h2><a href="<?php echo e(route('gestao.calendario', ['vista' => 'lista', 'tipo' => 'jogo'])); ?>" class="text-sm text-brand-600 hover:underline">Ver todos →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingGames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('partials.activity-row', ['showDate' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <li class="py-3 text-sm text-slate-500">Sem jogos agendados.</li> <?php endif; ?>
            </ul>
        </div>
        <div class="card p-4">
            <div class="flex items-center justify-between"><h2 class="font-semibold">Próximos treinos</h2><a href="<?php echo e(route('gestao.calendario', ['vista' => 'lista', 'tipo' => 'treino'])); ?>" class="text-sm text-brand-600 hover:underline">Ver todos →</a></div>
            <ul class="mt-2 divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingTrainings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('partials.activity-row', ['showDate' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <li class="py-3 text-sm text-slate-500">Sem treinos agendados.</li> <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="card p-4 lg:col-span-2">
            <h2 class="font-semibold">Atletas por escalão</h2>
            <?php $max = max(1, $byGroup->max('athletes_count')); ?>
            <table class="mt-3 w-full text-sm">
                <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-500"><th class="pb-2 font-semibold">Escalão</th><th class="pb-2 font-semibold">Equipas</th><th class="w-1/2 pb-2 font-semibold">Atletas</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $byGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="py-1.5 pr-3"><?php echo e($g->name); ?></td>
                        <td class="py-1.5 tabular-nums text-slate-600"><?php echo e($g->teams_count); ?></td>
                        <td class="py-1.5"><div class="flex items-center gap-2">
                            <div class="h-3 rounded-r bg-brand-600" style="width: <?php echo e(max(0.5, $g->athletes_count / $max * 100)); ?>%"></div>
                            <span class="tabular-nums text-slate-700"><?php echo e($g->athletes_count); ?></span></div></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="card space-y-3 p-4">
            <h2 class="font-semibold">Pendentes</h2>
            <a href="<?php echo e(route('gestao.atletas.index', ['inscricao' => 'pendente'])); ?>" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm hover:bg-slate-100">
                <span>Inscrições pendentes</span><span class="font-semibold tabular-nums"><?php echo e($pendingReg); ?></span></a>
            <?php if($examsExpiring !== null): ?>
                <a href="<?php echo e(route('gestao.atletas.index', ['exame' => 'expira'])); ?>" class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm hover:bg-slate-100">
                    <span>Exames médicos a expirar (30 dias)</span><span class="font-semibold tabular-nums"><?php echo e($examsExpiring); ?></span></a>
            <?php endif; ?>
            <p class="text-xs text-slate-500">Os registos marcados como DEMO são fictícios e podem ser removidos em Sistema e cópias.</p>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b)): ?>
<?php $attributes = $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b; ?>
<?php unset($__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b)): ?>
<?php $component = $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b; ?>
<?php unset($__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/gestao/dashboard.blade.php ENDPATH**/ ?>