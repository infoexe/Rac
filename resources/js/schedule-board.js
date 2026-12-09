// Grelha de horários dos três campos (Alpine.js)
// Datas/horas são sempre de Lisboa e circulam como texto: "AAAA-MM-DD" e "HH:MM".

const DAY_START = 8 * 60;
const DAY_END = 23 * 60;
const SNAP = 15;
const DAY_NAMES = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];

export const toMin = (hhmm) => { const [h, m] = hhmm.split(':').map(Number); return h * 60 + m; };
export const toHHMM = (m) => `${String(Math.floor(m / 60)).padStart(2, '0')}:${String(m % 60).padStart(2, '0')}`;
export const addDays = (key, n) => { const [y, m, d] = key.split('-').map(Number); return new Date(Date.UTC(y, m - 1, d + n)).toISOString().slice(0, 10); };
export const mondayOf = (key) => { const [y, m, d] = key.split('-').map(Number); const dow = new Date(Date.UTC(y, m - 1, d)).getUTCDay(); return addDays(key, dow === 0 ? -6 : 1 - dow); };
const dayName = (key) => DAY_NAMES[(new Date(key + 'T12:00:00Z').getUTCDay() + 6) % 7];
const ddmm = (key) => `${key.slice(8, 10)}/${key.slice(5, 7)}`;
const overlaps = (a, b) => a.date === b.date && toMin(a.start) < toMin(b.end) && toMin(b.start) < toMin(a.end);

export default function scheduleBoard(cfg) {
    return {
        ...cfg, // teams, staff, fields, ageGroups, teamStaff, role, myTeamIds, today, urls
        DAY_START, DAY_END,
        view: 'semana',
        week: mondayOf(cfg.today),
        day: cfg.today,
        activities: [],
        loading: true,
        error: null,
        flash: null,
        f: { team: '', ageGroup: '', coach: '', field: '' },
        showCancelled: false,
        showAvail: false,
        px: 1.1,
        modal: null,       // rascunho em edição
        modalErr: null,
        modalConflicts: [],
        seriesConflicts: null,
        saving: false,
        drag: null,
        pending: null,     // movimento a confirmar
        avail: { date: cfg.today, start: '18:00', end: '19:30', rows: null },

        init() {
            this.load();
            this.$watch('week', () => this.load());
            this.$watch('day', () => { if (this.view === 'dia') this.load(); });
            this.$watch('view', () => this.load());
            setInterval(() => { if (!this.modal && !this.drag && !this.pending) this.load(true); }, 30000); // atualização periódica
        },

        // ---------------- dados ----------------
        get days() { return this.view === 'semana' ? [0, 1, 2, 3, 4, 5, 6].map((i) => addDays(this.week, i)) : [this.day]; },
        get visibleFields() { return this.fields.filter((fl) => !this.f.field || String(fl.id) === this.f.field); },
        get cols() { const out = []; for (const d of this.days) for (const fl of this.visibleFields) out.push({ key: `${d}-${fl.id}`, day: d, field: fl }); return out; },
        get gridStyle() { return `grid-template-columns: 56px repeat(${this.cols.length}, minmax(${this.colMin}px, 1fr))`; },
        get rangeLabel() {
            const fmt = (k) => new Date(k + 'T12:00:00Z').toLocaleDateString('pt-PT', { day: 'numeric', month: 'long', timeZone: 'UTC' });
            return this.view === 'semana' ? `${fmt(this.days[0])} – ${fmt(this.days[6])} ${this.days[6].slice(0, 4)}` : `${dayName(this.day)}, ${fmt(this.day)} ${this.day.slice(0, 4)}`;
        },
        teamName(id) { return this.team(Number(id))?.name ?? ''; },
        blockTitle(a) {
            return `${a.label} · ${a.start}–${a.end}` + (a.kind === 'jogo' && a.opponent ? ` · vs ${a.opponent}` : '') + (a.coach ? ` · ${a.coach}` : '') + (a.status === 'cancelado' ? ' · CANCELADO' : '');
        },
        get hours() { const out = []; for (let m = DAY_START; m <= DAY_END; m += 60) out.push(m); return out; },
        get height() { return (DAY_END - DAY_START) * this.px; },
        get colMin() { return this.view === 'semana' ? 64 : 220; },
        get filtering() { return !!(this.f.team || this.f.ageGroup || this.f.coach); },
        get canCreate() { return ['admin', 'coordenador', 'treinador'].includes(this.role); },
        get isManager() { return ['admin', 'coordenador'].includes(this.role); },

        async load(silent = false) {
            if (!silent) this.loading = true;
            const from = this.days[0], to = addDays(this.days[this.days.length - 1], 1);
            const r = await window.api(`${this.urls.data}?inicio=${from}&fim=${to}`);
            if (r.ok) this.activities = r.data.activities; else this.error = 'Não foi possível carregar a grelha.';
            this.loading = false;
        },

        team(id) { return this.teams.find((t) => t.id === id); },
        colActs(dayKey, fieldId) {
            return this.activities.filter((a) => a.field_id === fieldId && a.date === dayKey && (this.showCancelled || a.status !== 'cancelado'));
        },
        matches(a) {
            const t = a.team_id ? this.team(a.team_id) : null;
            if (this.f.team && String(a.team_id) !== this.f.team) return false;
            if (this.f.ageGroup && String(t?.age_group_id) !== this.f.ageGroup) return false;
            if (this.f.coach && String(a.coach_id) !== this.f.coach) return false;
            return true;
        },
        color(a) { return a.kind === 'bloqueio' ? '#475569' : (this.team(a.team_id)?.color ?? '#0f766e'); },
        canEdit(a) {
            if (this.isManager) return true;
            return this.role === 'treinador' && a.kind === 'treino' && this.myTeamIds.includes(a.team_id);
        },
        localConflicts(c) {
            if (!c.field_id || c.status === 'cancelado' || !c.start || !c.end || toMin(c.end) <= toMin(c.start)) return [];
            return this.activities.filter((a) => a.id !== c.id && a.field_id === Number(c.field_id) && a.status !== 'cancelado' && overlaps(a, c));
        },
        get existingConflicts() {
            const act = this.activities.filter((a) => a.status !== 'cancelado');
            const out = [];
            for (let i = 0; i < act.length; i++) for (let j = i + 1; j < act.length; j++)
                if (act[i].field_id === act[j].field_id && overlaps(act[i], act[j])) out.push([act[i], act[j]]);
            return out;
        },
        occupancy(fieldId) {
            const total = this.days.length * (DAY_END - DAY_START);
            const mins = this.activities.filter((a) => a.field_id === fieldId && a.status !== 'cancelado').reduce((s, a) => s + toMin(a.end) - toMin(a.start), 0);
            return Math.min(100, Math.round((mins / total) * 100));
        },
        top(a) { return (Math.max(DAY_START, toMin(a.start)) - DAY_START) * this.px; },
        blockHeight(a) { return Math.max(18, (Math.min(DAY_END, toMin(a.end)) - Math.max(DAY_START, toMin(a.start))) * this.px - 2); },
        dayName, ddmm, toHHMM,
        fieldShort(id) { return `C${id}`; },

        // ---------------- navegação ----------------
        prev() { if (this.view === 'semana') this.week = addDays(this.week, -7); else this.day = addDays(this.day, -1); },
        next() { if (this.view === 'semana') this.week = addDays(this.week, 7); else this.day = addDays(this.day, 1); },
        goToday() { this.week = mondayOf(this.today); this.day = this.today; },
        pickDate(v) { if (!v) return; this.week = mondayOf(v); this.day = v; },
        setView(v) {
            if (v === 'dia' && (this.day < this.week || this.day > addDays(this.week, 6))) this.day = this.week;
            if (v === 'semana') this.week = mondayOf(this.day);
            this.view = v;
        },

        // ---------------- modal ----------------
        headCoach(teamId) { return this.teamStaff.find((ts) => ts.team_id === Number(teamId) && ts.role === 'treinador_principal')?.staff_id ?? null; },
        openNew(extra = {}) {
            const team = this.role === 'treinador' ? (this.myTeamIds[0] ?? null) : (this.f.team ? Number(this.f.team) : null);
            this.openModal({ kind: 'treino', team_id: team, coach_id: team ? this.headCoach(team) : null, field_id: 1,
                date: this.view === 'dia' ? this.day : this.today, start: '18:00', end: '19:30', status: 'agendado', notes: '', repeat_until: '', ...extra });
        },
        openModal(d) { this.modal = { ...d }; this.modalErr = null; this.seriesConflicts = null; },
        openEdit(a) { this.openModal({ ...a, repeat_until: '' }); },
        onTeamChange() { if (!this.modal.id) this.modal.coach_id = this.headCoach(this.modal.team_id); },
        get modalEditable() { return !this.modal?.id || this.canEdit(this.modal); },
        get modalLocalConflicts() { return this.modal ? this.localConflicts({ ...this.modal, field_id: this.modal.field_id ? Number(this.modal.field_id) : null }) : []; },
        get allowedKinds() { return this.isManager ? ['treino', 'jogo', 'bloqueio', 'evento'] : ['treino']; },
        get allowedTeams() { return this.isManager ? this.teams : this.teams.filter((t) => this.myTeamIds.includes(t.id)); },
        coachOptions() {
            const ids = new Set(this.teamStaff.filter((ts) => ts.team_id === Number(this.modal?.team_id)).map((ts) => ts.staff_id));
            return [...this.staff].sort((a, b) => Number(ids.has(b.id)) - Number(ids.has(a.id)) || a.full_name.localeCompare(b.full_name))
                .map((s) => ({ ...s, inTeam: ids.has(s.id) }));
        },
        payload(skip = false) {
            const m = this.modal;
            return {
                kind: m.kind, title: m.title || null, team_id: m.kind === 'bloqueio' ? null : (m.team_id ? Number(m.team_id) : null),
                coach_id: m.kind === 'bloqueio' ? null : (m.coach_id ? Number(m.coach_id) : null),
                field_id: m.field_id ? Number(m.field_id) : null, location: m.field_id ? null : (m.location || null),
                date: m.date, start: m.start, end: m.end, opponent: m.opponent || null, competition: m.competition || null,
                home_away: m.kind === 'jogo' ? (m.home_away || 'casa') : null,
                goals_for: m.goals_for === '' || m.goals_for == null ? null : Number(m.goals_for),
                goals_against: m.goals_against === '' || m.goals_against == null ? null : Number(m.goals_against),
                status: m.status || 'agendado', notes: m.notes || null, repeat_until: m.repeat_until || null, skip_conflicting: skip,
            };
        },
        async save(skip = false) {
            this.saving = true; this.modalErr = null;
            const url = this.modal.id ? `${this.urls.activities}/${this.modal.id}` : this.urls.activities;
            const r = await window.api(url, this.modal.id ? 'PUT' : 'POST', this.payload(skip));
            this.saving = false;
            if (r.ok) {
                const sk = Object.keys(r.data.skipped ?? {}).length;
                this.flash = `Marcação gravada${r.data.saved > 1 ? ` (${r.data.saved} datas)` : ''}.${sk ? ` ${sk} data(s) com conflito não foram criadas.` : ''}`;
                this.modal = null; this.load(true); return;
            }
            if (r.status === 409) {
                this.modalErr = r.data.message;
                this.seriesConflicts = r.data.series ?? null;
                return;
            }
            this.modalErr = r.data?.message ?? 'Ocorreu um erro.';
            if (r.data?.errors) this.modalErr = Object.values(r.data.errors).flat().join(' ');
        },
        async setStatus(status) {
            const r = await window.api(`${this.urls.activities}/${this.modal.id}/estado`, 'PATCH', { status });
            if (r.ok) { this.modal = null; this.flash = 'Estado atualizado.'; this.load(true); } else this.modalErr = r.data?.message;
        },
        async remove(series = false) {
            if (!confirm(series ? 'Eliminar esta e as próximas ocorrências da série?' : 'Eliminar esta marcação?')) return;
            const r = await window.api(`${this.urls.activities}/${this.modal.id}${series ? '?serie=1' : ''}`, 'DELETE');
            if (r.ok) { this.modal = null; this.flash = 'Eliminado.'; this.load(true); } else this.modalErr = r.data?.message;
        },
        onColumnClick(ev, dayKey, fieldId) {
            if (!this.canCreate) return;
            const rect = ev.currentTarget.getBoundingClientRect();
            let s = Math.floor(((ev.clientY - rect.top) / this.px + DAY_START) / 30) * 30;
            s = Math.max(DAY_START, Math.min(DAY_END - 30, s));
            this.openNew({ field_id: fieldId, date: dayKey, start: toHHMM(s), end: toHHMM(Math.min(DAY_END, s + 90)) });
        },

        // ---------------- arrastar e largar ----------------
        onBlockDown(ev, a) {
            if (ev.button !== 0) return;
            ev.preventDefault(); // evita seleção de texto e arrastar nativo do navegador
            window.getSelection()?.removeAllRanges();
            const rect = ev.currentTarget.getBoundingClientRect();
            this.drag = { id: a.id, offsetMin: (ev.clientY - rect.top) / this.px, dur: toMin(a.end) - toMin(a.start),
                sx: ev.clientX, sy: ev.clientY, moving: false, target: null };
            const move = (e) => this.onDragMove(e);
            const up = () => { window.removeEventListener('pointermove', move); this.onDragEnd(); };
            window.addEventListener('pointermove', move);
            window.addEventListener('pointerup', up, { once: true });
        },
        onDragMove(e) {
            const d = this.drag; if (!d) return;
            if (!d.moving && Math.abs(e.clientX - d.sx) + Math.abs(e.clientY - d.sy) < 6) return;
            d.moving = true;
            const col = document.elementsFromPoint(e.clientX, e.clientY).find((el) => el.dataset?.col);
            if (!col) return;
            const rect = col.getBoundingClientRect();
            let s = Math.round(((e.clientY - rect.top) / this.px + DAY_START - d.offsetMin) / SNAP) * SNAP;
            s = Math.max(DAY_START, Math.min(DAY_END - d.dur, s));
            d.target = { date: col.dataset.day, field: Number(col.dataset.field), start: s };
        },
        targetFor(dayKey, fieldId) {
            const d = this.drag;
            return d?.moving && d.target && d.target.date === dayKey && d.target.field === fieldId ? d.target : null;
        },
        targetConflict(t) {
            if (!t || !this.drag) return false;
            return this.localConflicts({ id: this.drag.id, field_id: t.field, date: t.date, start: toHHMM(t.start), end: toHHMM(t.start + this.drag.dur), status: 'agendado' }).length > 0;
        },
        async onDragEnd() {
            const d = this.drag; this.drag = null;
            if (!d) return;
            const a = this.activities.find((x) => x.id === d.id);
            if (!a) return;
            if (!d.moving || !d.target) { this.openEdit(a); return; }
            const t = d.target;
            if (t.date === a.date && t.field === a.field_id && toHHMM(t.start) === a.start) return;
            if (!this.canEdit(a)) { this.error = 'Sem permissão para alterar esta marcação.'; return; }
            const move = { activity: a, date: t.date, field_id: t.field, start: toHHMM(t.start), end: toHHMM(t.start + d.dur), checking: true, conflicts: [] };
            this.pending = move;
            const r = await window.api(this.urls.check, 'POST', { field_id: move.field_id, date: move.date, start: move.start, end: move.end, exclude_id: a.id });
            this.pending = { ...move, checking: false, conflicts: r.ok ? r.data.conflicts : [{ label: 'Erro na validação' }] };
        },
        async confirmMove() {
            const p = this.pending; this.pending = null;
            const a = p.activity;
            const body = { ...a, field_id: p.field_id, date: p.date, start: p.start, end: p.end };
            Object.assign(a, { field_id: p.field_id, date: p.date, start: p.start, end: p.end }); // otimista
            const r = await window.api(`${this.urls.activities}/${a.id}`, 'PUT', body);
            if (r.ok) this.flash = 'Horário alterado e validado sem conflitos.';
            else this.error = r.data?.message ?? 'Não foi possível gravar.';
            this.load(true);
        },

        // ---------------- disponibilidade ----------------
        async checkAvail() {
            const rows = [];
            for (const fl of this.fields) {
                const r = await window.api(this.urls.check, 'POST', { field_id: fl.id, date: this.avail.date, start: this.avail.start, end: this.avail.end });
                rows.push({ field: fl, busy: r.ok ? r.data.conflicts : [] });
            }
            this.avail.rows = rows;
        },
    };
}
