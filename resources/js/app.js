import './bootstrap';

// Mobile sidebar toggle (starter kit).
const sidebar = document.getElementById('sidebar');
const scrim = document.getElementById('scrim');
const toggle = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    if (scrim) scrim.hidden = !open;
};
document.getElementById('menu-btn')?.addEventListener('click', () => toggle(true));
scrim?.addEventListener('click', () => toggle(false));

// Confirm destructive actions: <form data-confirm="...">
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// <select data-autosubmit> submits its form on change.
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form.requestSubmit();
});

// KPR (mortgage) estimate: fixed-rate annuity.
document.querySelectorAll('[data-kpr]').forEach((box) => {
    const get = (k) => parseFloat(box.querySelector(`[data-k="${k}"]`).value) || 0;
    const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const calc = () => {
        const loan = get('price') * (1 - Math.min(get('dp'), 90) / 100);
        const r = get('rate') / 100 / 12;
        const n = get('years') * 12;
        const monthly = r === 0 ? loan / n : (loan * r) / (1 - Math.pow(1 + r, -n));
        box.querySelector('[data-out="monthly"]').textContent = fmt(monthly);
        box.querySelector('[data-out="loan"]').textContent = fmt(loan);
    };
    box.addEventListener('input', calc);
    calc();
});
