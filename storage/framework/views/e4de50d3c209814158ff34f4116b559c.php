<?php $editable = \App\Services\ActivityService::canEdit(auth()->user(), $a->kind, $a->team_id); $tag = $editable ? 'a' : 'div'; ?>
<<?php echo e($tag); ?> <?php if($editable): ?> href="<?php echo e(route('gestao.marcacoes.edit', $a)); ?>" <?php endif; ?> title="<?php echo e($a->kindLabel()); ?> · <?php echo e($a->label()); ?> · <?php echo e($a->place()); ?>"
    class="<?php echo \Illuminate\Support\Arr::toCssClasses(['block rounded-md border-l-4 bg-white px-2 py-1 text-xs shadow-sm ring-1 ring-slate-200', 'hover:ring-brand-300' => $editable, 'line-through opacity-60' => $a->status === 'cancelado']); ?>"
    style="border-left-color: <?php echo e($a->kind === 'bloqueio' ? '#475569' : ($a->team->color ?? '#0f766e')); ?>">
    <div class="flex items-center gap-1"><span class="tabular-nums text-slate-500"><?php echo e($a->starts_at->format('H:i')); ?></span>
        <span class="truncate font-medium"><?php echo e($a->kind === 'jogo' ? '⚽ ' : ''); ?><?php echo e($a->label()); ?></span></div>
    <?php if (! ($compact ?? false)): ?>
        <div class="truncate text-slate-500"><?php echo e($a->kindLabel()); ?><?php if($a->kind === 'jogo' && $a->opponent): ?> vs <?php echo e($a->opponent); ?><?php endif; ?> · <?php echo e($a->field ? 'C'.$a->field_id : ($a->location ?? '—')); ?>

            <?php if($a->status === 'realizado' && $a->goals_for !== null): ?><strong class="text-slate-800"><?php echo e($a->goals_for); ?>–<?php echo e($a->goals_against); ?></strong><?php endif; ?></div>
    <?php endif; ?>
</<?php echo e($tag); ?>>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/partials/activity-chip.blade.php ENDPATH**/ ?>