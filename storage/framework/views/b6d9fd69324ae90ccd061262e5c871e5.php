<?php if (isset($component)) { $__componentOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d26dc0321ff2ab3c33c4bc2bd402c0b = $attributes; } ?>
<?php $component = App\View\Components\GestaoLayout::resolve(['title' => 'Gestão de Horários'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gestao-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GestaoLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<div x-data="scheduleBoard(<?php echo \Illuminate\Support\Js::from($cfg)->toHtml() ?>)" class="space-y-4" @keydown.escape.window="modal = null; pending = null">

    
    <div class="card flex flex-wrap items-center gap-2 p-3">
        <div class="inline-flex rounded-lg border border-slate-300 p-0.5">
            <button class="rounded-md px-3 py-1.5 text-sm" :class="view === 'semana' ? 'bg-brand-600 text-white' : 'text-slate-600'" @click="setView('semana')">Semana</button>
            <button class="rounded-md px-3 py-1.5 text-sm" :class="view === 'dia' ? 'bg-brand-600 text-white' : 'text-slate-600'" @click="setView('dia')">Dia</button>
        </div>
        <button class="btn-secondary px-2.5" @click="prev()" aria-label="Anterior">‹</button>
        <button class="btn-secondary" @click="goToday()">Hoje</button>
        <button class="btn-secondary px-2.5" @click="next()" aria-label="Seguinte">›</button>
        <input type="date" class="input w-auto" :value="view === 'semana' ? week : day" @change="pickDate($event.target.value)" aria-label="Ir para data">
        <span class="font-semibold text-slate-800" x-text="rangeLabel"></span>
        <span x-show="loading" class="text-xs text-slate-400">a carregar…</span>
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <label class="flex items-center gap-1.5 text-xs text-slate-600"><input type="checkbox" x-model="showCancelled" class="rounded"> Mostrar cancelados</label>
            <label class="flex items-center gap-1.5 text-xs text-slate-600">Zoom <input type="range" min="0.7" max="2" step="0.1" x-model.number="px" class="w-20"></label>
            <button class="btn-secondary" @click="showAvail = !showAvail">Disponibilidade</button>
            <template x-if="canCreate"><button class="btn-primary" @click="openNew()">+ Nova marcação</button></template>
        </div>
    </div>

    
    <div class="card grid grid-cols-2 gap-3 p-3 md:grid-cols-4">
        <div><label class="label">Equipa</label>
            <select class="input" x-model="f.team"><option value="">Todas</option>
                <template x-for="t in teams" :key="t.id"><option :value="String(t.id)" x-text="t.name"></option></template></select></div>
        <div><label class="label">Escalão</label>
            <select class="input" x-model="f.ageGroup"><option value="">Todos</option>
                <template x-for="g in ageGroups" :key="g.id"><option :value="String(g.id)" x-text="g.name"></option></template></select></div>
        <div><label class="label">Treinador</label>
            <select class="input" x-model="f.coach"><option value="">Todos</option>
                <template x-for="s in staff" :key="s.id"><option :value="String(s.id)" x-text="s.full_name"></option></template></select></div>
        <div><label class="label">Campo</label>
            <select class="input" x-model="f.field"><option value="">Os três campos</option>
                <template x-for="fl in fields" :key="fl.id"><option :value="String(fl.id)" x-text="fl.name"></option></template></select></div>
    </div>

    
    <div x-show="flash" x-cloak class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">
        <span x-text="flash"></span><button class="float-right" @click="flash = null">×</button></div>
    <div x-show="error" x-cloak class="rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-800">
        <span x-text="error"></span><button class="float-right" @click="error = null">×</button></div>
    <template x-if="existingConflicts.length">
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm text-amber-900">
            <strong>Alerta de sobreposição:</strong>
            <template x-for="[a, b] in existingConflicts"><span class="ml-1" x-text="`${ddmm(a.date)} C${a.field_id}: ${a.label} ${a.start}–${a.end} × ${b.label} ${b.start}–${b.end};`"></span></template>
        </div>
    </template>

    
    <div x-show="showAvail" x-cloak class="card p-4">
        <h2 class="mb-3 font-semibold">Verificar disponibilidade dos campos</h2>
        <div class="flex flex-wrap items-end gap-3">
            <div><label class="label">Data</label><input type="date" class="input" x-model="avail.date"></div>
            <div><label class="label">Início</label><input type="time" step="900" class="input" x-model="avail.start"></div>
            <div><label class="label">Fim</label><input type="time" step="900" class="input" x-model="avail.end"></div>
            <button class="btn-primary" @click="checkAvail()">Verificar</button>
        </div>
        <div class="mt-4 grid gap-3 md:grid-cols-3" x-show="avail.rows">
            <template x-for="r in avail.rows ?? []" :key="r.field.id">
                <div class="rounded-lg border p-3" :class="r.busy.length ? 'border-red-200 bg-red-50' : 'border-emerald-200 bg-emerald-50'">
                    <div class="font-medium" x-text="r.field.name"></div>
                    <div class="text-sm" :class="r.busy.length ? 'text-red-700' : 'text-emerald-700'" x-text="r.busy.length ? 'Ocupado' : 'Livre'"></div>
                    <template x-for="b in r.busy"><div class="text-xs text-red-700" x-text="`${b.label} ${b.start}–${b.end}`"></div></template>
                    <template x-if="!r.busy.length && canCreate"><button class="mt-2 text-xs text-brand-700 underline" @click="openNew({ field_id: r.field.id, date: avail.date, start: avail.start, end: avail.end })">Marcar aqui</button></template>
                </div>
            </template>
        </div>
    </div>

    
    <div class="grid gap-3 sm:grid-cols-3">
        <template x-for="fl in fields" :key="fl.id">
            <div class="card p-3">
                <div class="flex items-center justify-between text-sm"><span class="font-medium" x-text="fl.name"></span><span class="tabular-nums text-slate-600" x-text="occupancy(fl.id) + '%'"></span></div>
                <div class="mt-2 h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-brand-600" :style="`width:${occupancy(fl.id)}%`"></div></div>
                <div class="mt-1 text-xs text-slate-500" x-text="`Ocupação ${view === 'semana' ? 'da semana' : 'do dia'} (08:00–23:00)`"></div>
            </div>
        </template>
    </div>

    
    <div class="card overflow-x-auto" :class="drag?.moving && 'select-none'">
        <div class="grid min-w-max" :style="gridStyle">
            
            <div class="sticky left-0 z-10 border-b border-slate-200 bg-white"></div>
            <template x-for="d in days" :key="d">
                <div class="border-b border-l border-slate-200 px-2 py-1.5 text-center text-sm font-semibold"
                     :class="d === today ? 'bg-brand-50 text-brand-800' : 'bg-slate-50 text-slate-700'"
                     :style="`grid-column: span ${visibleFields.length}`" x-text="`${dayName(d)} ${ddmm(d)}`"></div>
            </template>
            
            <div class="sticky left-0 z-10 border-b border-slate-200 bg-white"></div>
            <template x-for="c in cols" :key="'h' + c.key">
                <div class="border-b border-l border-slate-200 bg-white px-1 py-1 text-center text-[11px] leading-tight"
                     :class="c.field.surface === 'relva' ? 'text-emerald-700' : 'text-sky-700'" :title="c.field.name">
                    <span class="font-semibold" x-text="'Campo ' + c.field.id"></span><br><span x-text="c.field.surface === 'relva' ? 'Relva' : 'Sintético'"></span>
                </div>
            </template>
            
            <div class="sticky left-0 z-10 bg-white" :style="`height:${height}px`">
                <div class="relative h-full">
                    <template x-for="h in hours"><div class="absolute right-1 -translate-y-1/2 text-[11px] tabular-nums text-slate-400" :style="`top:${(h - DAY_START) * px}px`" x-text="toHHMM(h)"></div></template>
                </div>
            </div>
            
            <template x-for="c in cols" :key="c.key">
                <div class="relative border-l border-slate-200" :class="[c.day === today && 'bg-brand-50/40', canCreate && 'cursor-cell', c.field.id === 1 && 'border-l-slate-400']"
                     :style="`height:${height}px; background-image: repeating-linear-gradient(to bottom, #e2e8f0 0 1px, transparent 1px ${60 * px}px)`"
                     :data-col="c.key" :data-day="c.day" :data-field="c.field.id"
                     @click.self="onColumnClick($event, c.day, c.field.id)">
                    <template x-for="a in colActs(c.day, c.field.id)" :key="a.id">
                        <div class="absolute inset-x-0.5 touch-none select-none overflow-hidden rounded-md px-1 py-0.5 text-[11px] leading-tight text-white shadow-sm ring-2 ring-white"
                             :class="[canEdit(a) ? 'cursor-grab active:cursor-grabbing' : 'cursor-pointer', drag?.id === a.id && drag?.moving && 'opacity-40',
                                      a.status === 'cancelado' && 'line-through opacity-60', !matches(a) && filtering && 'opacity-20']"
                             :style="`top:${top(a)}px; height:${blockHeight(a)}px; background:${color(a)}; ${a.kind === 'bloqueio' ? 'background-image: repeating-linear-gradient(45deg, rgba(255,255,255,.18) 0 6px, transparent 6px 12px)' : ''}`"
                             :title="blockTitle(a)" @pointerdown="canEdit(a) ? onBlockDown($event, a) : null" @click.stop="!canEdit(a) && openEdit(a)">
                            <div class="truncate font-semibold"><span x-show="a.kind === 'jogo'">⚽ </span><span x-text="a.label"></span></div>
                            <div class="truncate opacity-90" x-text="`${a.start}–${a.end}`"></div>
                            <div class="truncate opacity-80" x-show="view === 'dia'" x-text="a.kind === 'jogo' ? 'vs ' + (a.opponent ?? '') : (a.coach ?? '')"></div>
                            <div class="truncate text-[10px] opacity-70" x-show="a.is_demo">DEMO</div>
                        </div>
                    </template>
                    
                    <template x-if="targetFor(c.day, c.field.id)">
                        <div class="pointer-events-none absolute inset-x-0.5 z-10 rounded-md border-2 border-dashed text-[11px] font-semibold"
                             :class="targetConflict(drag.target) ? 'border-red-500 bg-red-100/80 text-red-700' : 'border-emerald-500 bg-emerald-100/80 text-emerald-700'"
                             :style="`top:${(drag.target.start - DAY_START) * px}px; height:${drag.dur * px}px`">
                            <span class="px-1" x-text="`${toHHMM(drag.target.start)}–${toHHMM(drag.target.start + drag.dur)}`"></span>
                            <span class="block px-1" x-show="targetConflict(drag.target)">Conflito</span>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>
    <p class="text-xs text-slate-500">Clique num espaço livre para criar uma marcação. Arraste um bloco para mudar o dia, a hora ou o campo: a alteração é validada antes de ser gravada. Blocos riscados a cinzento são bloqueios do campo.</p>

    
    <template x-if="pending">
        <div class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4">
            <div class="card w-full max-w-md p-5">
                <h2 class="text-lg font-semibold">Confirmar alteração de horário</h2>
                <p class="mt-2 text-sm text-slate-600">
                    <strong x-text="pending.activity.label"></strong>:
                    <span x-text="`${ddmm(pending.activity.date)} ${pending.activity.start}–${pending.activity.end}, Campo ${pending.activity.field_id}`"></span><br>
                    → <span class="font-medium" x-text="`${dayName(pending.date)} ${ddmm(pending.date)} ${pending.start}–${pending.end}, Campo ${pending.field_id}`"></span></p>
                <div class="mt-3 text-sm" x-show="pending.checking">A validar disponibilidade…</div>
                <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800" x-show="!pending.checking && pending.conflicts.length">
                    <strong>Não é possível mover: o campo está ocupado.</strong>
                    <template x-for="c in pending.conflicts"><div x-text="`${c.label} (${c.start}–${c.end})`"></div></template>
                </div>
                <div class="mt-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" x-show="!pending.checking && !pending.conflicts.length">Campo livre nesse horário.</div>
                <div class="mt-5 flex justify-end gap-2">
                    <button class="btn-secondary" @click="pending = null">Cancelar</button>
                    <button class="btn-primary" :disabled="pending.checking || pending.conflicts.length > 0" @click="confirmMove()">Gravar alteração</button>
                </div>
            </div>
        </div>
    </template>

    
    <template x-if="modal">
        <div class="fixed inset-0 z-50 grid place-items-center overflow-y-auto bg-black/40 p-4" @click.self="modal = null">
            <div class="card my-8 w-full max-w-2xl p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold" x-text="modal.id ? (modalEditable ? 'Editar marcação' : 'Marcação') : 'Nova marcação'"></h2>
                    <span class="badge bg-amber-100 text-amber-800" x-show="modal.is_demo">Dados de demonstração</span>
                </div>
                <fieldset :disabled="!modalEditable" class="grid gap-3 sm:grid-cols-2">
                    <div><label class="label">Tipo</label>
                        <select class="input" x-model="modal.kind">
                            <template x-for="k in allowedKinds"><option :value="k" x-text="{treino:'Treino',jogo:'Jogo',bloqueio:'Bloqueio do campo',evento:'Evento'}[k]" :selected="k === modal.kind"></option></template>
                        </select></div>
                    <div x-show="modal.kind !== 'bloqueio'"><label class="label">Equipa</label>
                        <select class="input" x-model="modal.team_id" @change="onTeamChange()"><option value="">—</option>
                            <template x-for="t in allowedTeams" :key="t.id"><option :value="t.id" x-text="t.name" :selected="Number(modal.team_id) === t.id"></option></template></select></div>
                    <div x-show="modal.kind === 'bloqueio' || modal.kind === 'evento'"><label class="label">Título / motivo</label><input class="input" x-model="modal.title" placeholder="Ex.: Manutenção do relvado"></div>
                    <div x-show="modal.kind !== 'bloqueio'"><label class="label">Treinador responsável</label>
                        <select class="input" x-model="modal.coach_id"><option value="">—</option>
                            <template x-for="s in coachOptions()" :key="s.id"><option :value="s.id" x-text="s.full_name + (s.inTeam ? ' ★' : '')" :selected="Number(modal.coach_id) === s.id"></option></template></select></div>
                    <div><label class="label">Campo</label>
                        <select class="input" x-model="modal.field_id">
                            <template x-for="fl in fields" :key="fl.id"><option :value="fl.id" x-text="fl.name" :selected="Number(modal.field_id) === fl.id"></option></template>
                            <option value="" x-show="modal.kind === 'jogo' || modal.kind === 'evento'">Fora do complexo</option>
                        </select></div>
                    <div x-show="!modal.field_id"><label class="label">Local</label><input class="input" x-model="modal.location" placeholder="Ex.: Estádio do adversário"></div>
                    <div><label class="label">Data</label><input type="date" class="input" x-model="modal.date"></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="label">Início</label><input type="time" step="900" class="input" x-model="modal.start"></div>
                        <div><label class="label">Fim</label><input type="time" step="900" class="input" x-model="modal.end"></div>
                    </div>
                    <template x-if="modal.kind === 'jogo'">
                        <div class="contents">
                            <div><label class="label">Adversário</label><input class="input" x-model="modal.opponent"></div>
                            <div><label class="label">Competição</label><input class="input" x-model="modal.competition"></div>
                            <div><label class="label">Casa / Fora</label><select class="input" x-model="modal.home_away"><option value="casa">Casa</option><option value="fora">Fora</option><option value="neutro">Neutro</option></select></div>
                            <div class="grid grid-cols-2 gap-3" x-show="modal.status === 'realizado'">
                                <div><label class="label">Golos RAC</label><input type="number" min="0" class="input" x-model="modal.goals_for"></div>
                                <div><label class="label">Golos adv.</label><input type="number" min="0" class="input" x-model="modal.goals_against"></div>
                            </div>
                        </div>
                    </template>
                    <div x-show="modal.id"><label class="label">Estado</label><select class="input" x-model="modal.status"><option value="agendado">Agendado</option><option value="realizado">Realizado</option><option value="cancelado">Cancelado</option></select></div>
                    <div x-show="!modal.id"><label class="label">Repetir semanalmente até</label><input type="date" class="input" x-model="modal.repeat_until"></div>
                    <div class="sm:col-span-2"><label class="label">Notas</label><textarea class="input" rows="2" x-model="modal.notes"></textarea></div>
                </fieldset>

                <div class="mt-3 rounded-lg border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900" x-show="modalEditable && modalLocalConflicts.length">
                    <strong>Atenção: sobreposição neste campo.</strong>
                    <template x-for="c in modalLocalConflicts"><div x-text="`${c.label} ${c.start}–${c.end}`"></div></template>
                </div>
                <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800" x-show="modalErr" x-text="modalErr"></div>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <template x-if="modal.id && modalEditable">
                        <div class="flex flex-wrap gap-2">
                            <button class="btn-secondary" x-show="modal.status !== 'cancelado'" @click="setStatus('cancelado')">Cancelar marcação</button>
                            <button class="btn-secondary" x-show="modal.status === 'cancelado'" @click="setStatus('agendado')">Reativar</button>
                            <button class="btn-ghost text-red-600" @click="remove(false)">Eliminar</button>
                            <button class="btn-ghost text-red-600" x-show="modal.series_id" @click="remove(true)">Eliminar série</button>
                        </div>
                    </template>
                    <div class="ml-auto flex gap-2">
                        <button class="btn-secondary" @click="modal = null">Fechar</button>
                        <button class="btn-secondary" x-show="seriesConflicts" @click="save(true)">Criar ignorando conflitos</button>
                        <button class="btn-primary" x-show="modalEditable" :disabled="saving || modalLocalConflicts.length > 0" @click="save()">Gravar</button>
                    </div>
                </div>
            </div>
        </div>
    </template>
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
<?php /**PATH C:\laragon\www\rac-laravel\rac-laravel\resources\views/gestao/horarios.blade.php ENDPATH**/ ?>