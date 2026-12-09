import Alpine from 'alpinejs';
import scheduleBoard from './schedule-board';

window.Alpine = Alpine;
Alpine.data('scheduleBoard', scheduleBoard);

// Token CSRF para pedidos JSON
window.api = async (url, method = 'GET', body = null) => {
    const res = await fetch(url, {
        method,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: body ? JSON.stringify(body) : null,
    });
    let data = null;
    try { data = await res.json(); } catch { /* sem corpo */ }
    return { ok: res.ok, status: res.status, data };
};

Alpine.start();
