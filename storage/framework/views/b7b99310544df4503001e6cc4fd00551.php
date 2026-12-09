<?php
    use App\Support\Labels;
    $u = auth()->user();
    $qs = fn (array $over = []) => array_merge(request()->except(['vista', 'data']), ['vista' => $view, 'data' => $date->format('Y-m-d')], $over);
    $title = match ($view) {
        'dia' => $date->translatedFormat('l, j \d\e F Y'),
        'semana' => $from->format('d/m').' – '.$to->subDay()->format('d/m/Y'),
        'mes' => ucfirst($date->translatedFormat('F Y')),
        'lista' => 'Próximos 60 dias desde '.$date->format('d/m/Y'),
    };
?>
<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => 'Jogos e Treinos'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <?php if(in_array($u->role, ['admin', 'coordenador', 'treinador'])): ?><a class="btn-primary" href="<?php echo e(route('gestao.marcacoes.create', ['data' => $date->format('Y-m-d')])); ?>">+ Nova marcação</a><?php endif; ?>
     <?php $__env->endSlot(); ?>

    <div class="card mb-4 flex flex-wrap items-center gap-2 p-3">
        <div class="inline-flex rounded-lg border border-slate-300 p-0.5">
            <?php $__currentLoopData = ['dia' => 'Dia', 'semana' => 'Semana', 'mes' => 'Mês', 'lista' => 'Lista']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('gestao.calendario', $qs(['vista' => $k]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['rounded-md px-3 py-1.5 text-sm', 'bg-brand-600 text-white' => $view === $k, 'text-slate-600' => $view !== $k]); ?>"><?php echo e($l); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a class="btn-secondary px-2.5" href="<?php echo e(route('gestao.calendario', $qs(['data' => $prev->format('Y-m-d')]))); ?>">‹</a>
        <a class="btn-secondary" href="<?php echo e(route('gestao.calendario', $qs(['data' => now()->format('Y-m-d')]))); ?>">Hoje</a>
        <a class="btn-secondary px-2.5" href="<?php echo e(route('gestao.calendario', $qs(['data' => $next->format('Y-m-d')]))); ?>">›</a>
        <span class="font-semibold"><?php echo e($title); ?></span>
        <span class="ml-auto text-sm text-slate-500"><?php echo e($acts->count()); ?> atividade(s)</span>
    </div>

    <form method="GET" class="card mb-4 grid grid-cols-2 gap-3 p-3 md:grid-cols-4 xl:grid-cols-7">
        <input type="hidden" name="vista" value="<?php echo e($view); ?>"><input type="hidden" name="data" value="<?php echo e($date->format('Y-m-d')); ?>">
        <div><label class="label">Tipo</label><select class="input" name="tipo"><option value="">Todos</option><?php $__currentLoopData = Labels::KINDS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('tipo') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Equipa</label><select class="input" name="equipa"><option value="">Todas</option><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(request('equipa') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->shortName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Escalão</label><select class="input" name="escalao"><option value="">Todos</option><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($g->id); ?>" <?php if(request('escalao') == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Treinador</label><select class="input" name="treinador"><option value="">Todos</option><?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>" <?php if(request('treinador') == $s->id): echo 'selected'; endif; ?>><?php echo e($s->displayName()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Campo</label><select class="input" name="campo"><option value="">Todos</option><?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f->id); ?>" <?php if(request('campo') == $f->id): echo 'selected'; endif; ?>><?php echo e($f->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="flex flex-col justify-end gap-1 text-sm">
            <label class="flex items-center gap-1.5"><input type="checkbox" class="rounded" name="cancelados" value="1" <?php if(request('cancelados')): echo 'checked'; endif; ?>> Cancelados</label>
            <?php if($u->isCoach()): ?><label class="flex items-center gap-1.5"><input type="checkbox" class="rounded" name="minhas" value="1" <?php if(request('minhas')): echo 'checked'; endif; ?>> Só as minhas equipas</label><?php endif; ?>
        </div>
        <div class="flex items-end gap-2"><button class="btn-primary">Filtrar</button><a class="btn-ghost" href="<?php echo e(route('gestao.calendario', ['vista' => $view, 'data' => $date->format('Y-m-d')])); ?>">Limpar</a></div>
    </form>

    <?php if($view === 'mes'): ?>
        <div class="card overflow-hidden">
            <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-xs font-semibold uppercase text-slate-500">
                <?php $__currentLoopData = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="py-2"><?php echo e($d); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="grid grid-cols-7">
                <?php for($d = $from; $d < $to; $d = $d->addDay()): ?>
                    <?php $list = $byDay[$d->format('Y-m-d')] ?? collect(); ?>
                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['min-h-28 border-b border-r border-slate-100 p-1.5', 'bg-slate-50/70 text-slate-400' => $d->month !== $date->month, 'bg-brand-50/60' => $d->isToday()]); ?>">
                        <a href="<?php echo e(route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['text-xs font-semibold', 'rounded-full bg-brand-600 px-1.5 text-white' => $d->isToday()]); ?>"><?php echo e($d->day); ?></a>
                        <div class="mt-1 space-y-1">
                            <?php $__currentLoopData = $list->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('partials.activity-chip', ['compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($list->count() > 3): ?><a class="block text-xs text-brand-700" href="<?php echo e(route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')]))); ?>">+<?php echo e($list->count() - 3); ?> mais</a><?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php elseif($view === 'semana'): ?>
        <div class="grid gap-3 md:grid-cols-7">
            <?php for($d = $from; $d < $to; $d = $d->addDay()): ?>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['card min-h-40 p-2', 'ring-2 ring-brand-300' => $d->isToday()]); ?>">
                    <a href="<?php echo e(route('gestao.calendario', $qs(['vista' => 'dia', 'data' => $d->format('Y-m-d')]))); ?>" class="mb-2 block text-sm font-semibold"><?php echo e(ucfirst($d->translatedFormat('D'))); ?> <?php echo e($d->format('d/m')); ?></a>
                    <div class="space-y-1.5"><?php $__empty_1 = true; $__currentLoopData = $byDay[$d->format('Y-m-d')] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('partials.activity-chip', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-xs text-slate-400">—</p> <?php endif; ?></div>
                </div>
            <?php endfor; ?>
        </div>
    <?php elseif($view === 'dia'): ?>
        <div class="card divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $acts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-4 p-3">
                    <div class="w-24 text-sm tabular-nums"><?php echo e($a->starts_at->format('H:i')); ?>–<?php echo e($a->ends_at->format('H:i')); ?></div>
                    <div class="flex-1"><?php echo $__env->make('partials.activity-chip', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                    <div class="w-40 text-sm text-slate-600"><?php echo e($a->coach?->displayName() ?? ''); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="p-6 text-center text-slate-500">Sem atividades neste dia.</p> <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="card overflow-x-auto">
            <table class="table-base">
                <thead><tr><th>Data</th><th>Hora</th><th>Tipo</th><th>Equipa</th><th>Adversário / título</th><th>Local</th><th>Resultado</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $acts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="whitespace-nowrap"><?php echo e($a->starts_at->translatedFormat('D, d/m/Y')); ?></td>
                        <td class="tabular-nums"><?php echo e($a->starts_at->format('H:i')); ?><?php if (! ($a->time_confirmed)): ?><span class="text-amber-700" title="Hora não confirmada">*</span><?php endif; ?></td>
                        <td><?php echo e($a->kindLabel()); ?></td><td><?php echo e($a->team?->shortName() ?? '—'); ?><?php if($a->is_demo): ?> <span class="badge bg-amber-100 text-amber-800">DEMO</span><?php endif; ?></td>
                        <td><?php echo e($a->kind === 'jogo' ? ($a->opponent ?? '—').($a->home_away ? ' ('.$a->home_away.')' : '') : ($a->title ?? '—')); ?></td>
                        <td><?php echo e($a->place()); ?></td>
                        <td class="tabular-nums"><?php echo e($a->goals_for !== null ? $a->goals_for.'–'.$a->goals_against : ''); ?></td>
                        <td><?php echo e(Labels::STATUSES[$a->status]); ?></td>
                        <td><?php if(\App\Services\ActivityService::canEdit($u, $a->kind, $a->team_id)): ?><a class="text-brand-700" href="<?php echo e(route('gestao.marcacoes.edit', $a)); ?>">Editar</a><?php endif; ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="9" class="py-6 text-center text-slate-500">Sem atividades.</td></tr> <?php endif; ?>
                </tbody>
            </table>
            <p class="p-3 text-xs text-slate-500">* Hora não publicada nas fontes consultadas; a confirmar.</p>
        </div>
    <?php endif; ?>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/gestao/calendario.blade.php ENDPATH**/ ?>