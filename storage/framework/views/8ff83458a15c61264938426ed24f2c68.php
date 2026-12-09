<?php $home = $g->home_away !== 'fora'; $rac = 'Rebordosa AC'; ?>
<div class="card flex items-center gap-4 p-4">
    <div class="w-20 text-center"><div class="text-xs uppercase text-slate-500"><?php echo e($g->starts_at->translatedFormat('D')); ?></div><div class="text-xl font-bold"><?php echo e($g->starts_at->format('d/m')); ?></div>
        <div class="text-xs text-slate-500"><?php echo e($g->time_confirmed ? $g->starts_at->format('H:i') : 'hora a confirmar'); ?></div></div>
    <div class="flex-1">
        <div class="font-semibold"><?php echo e($home ? $rac : $g->opponent); ?> <span class="text-slate-400">vs</span> <?php echo e($home ? $g->opponent : $rac); ?></div>
        <div class="text-sm text-slate-500"><?php echo e($g->competition); ?> · <?php echo e($g->place()); ?></div>
    </div>
    <?php if($g->status === 'realizado' && $g->goals_for !== null): ?>
        <?php $res = $g->goals_for <=> $g->goals_against; ?>
        <div class="text-right"><div class="text-2xl font-bold tabular-nums"><?php echo e($home ? $g->goals_for.'–'.$g->goals_against : $g->goals_against.'–'.$g->goals_for); ?></div>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['badge', 'bg-emerald-100 text-emerald-800' => $res > 0, 'bg-slate-100 text-slate-700' => $res === 0, 'bg-red-100 text-red-700' => $res < 0]); ?>"><?php echo e($res > 0 ? 'Vitória' : ($res === 0 ? 'Empate' : 'Derrota')); ?></span></div>
    <?php endif; ?>
    <?php if($g->source_url): ?><a href="<?php echo e($g->source_url); ?>" target="_blank" rel="noopener" class="text-xs text-slate-400 hover:text-brand-600" title="Fonte">fonte</a><?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/site/partials/game.blade.php ENDPATH**/ ?>