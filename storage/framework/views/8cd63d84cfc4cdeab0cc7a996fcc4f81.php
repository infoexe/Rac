<li class="flex items-center gap-3 py-2">
    <span class="h-8 w-1 shrink-0 rounded-full" style="background: <?php echo e($a->kind === 'bloqueio' ? '#475569' : ($a->team->color ?? '#0f766e')); ?>"></span>
    <div class="min-w-0 flex-1">
        <div class="truncate text-sm font-medium">
            <?php echo e($a->kindLabel()); ?> · <?php echo e($a->label()); ?><?php if($a->kind === 'jogo' && $a->opponent): ?> <span class="font-normal text-slate-500">vs <?php echo e(str_replace("[DEMO] ", "", $a->opponent)); ?></span><?php endif; ?>
            <?php if($a->is_demo): ?><span class="badge ml-1 bg-amber-100 text-amber-800">DEMO</span><?php endif; ?>
        </div>
        <div class="text-xs text-slate-500">
            <?php if($showDate ?? false): ?><?php echo e($a->starts_at->translatedFormat('D, d/m')); ?> · <?php endif; ?><?php echo e($a->starts_at->format('H:i')); ?>–<?php echo e($a->ends_at->format('H:i')); ?> · <?php echo e($a->place()); ?>

            <?php if (! ($a->time_confirmed)): ?><span class="text-amber-700">(hora a confirmar)</span><?php endif; ?>
        </div>
    </div>
</li>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/partials/activity-row.blade.php ENDPATH**/ ?>