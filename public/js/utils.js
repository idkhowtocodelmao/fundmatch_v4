/**
 * utils.js — DOM helpers and formatting utilities.
 * No business logic, no API calls.
 */
const Utils = (() => {
  // ── Formatters ─────────────────────────────────────────────────────────────
  const money = n => '$' + Number(n).toLocaleString('en-SG', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
  const date  = iso => iso ? new Date(iso).toLocaleDateString('en-SG', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';

  // ── Badge helpers ───────────────────────────────────────────────────────────
  const STATUS_CLS  = { Active: 'badge-green', Completed: 'badge-gray', Suspended: 'badge-red' };
  const ROLE_CLS    = { admin: 'badge-red', platform: 'badge-blue', fundraiser: 'badge-green', donee: 'badge-teal' };
  const statusBadge = s => `<span class="badge ${STATUS_CLS[s] || 'badge-gray'}">${s}</span>`;
  const roleBadge   = r => `<span class="badge ${ROLE_CLS[r]   || 'badge-gray'}">${r}</span>`;
  const catBadge    = c => `<span class="badge badge-blue">${c}</span>`;

  // ── DOM helpers ─────────────────────────────────────────────────────────────
  const el   = id       => document.getElementById(id);
  const qs   = (s, p)   => (p || document).querySelector(s);
  const qsa  = (s, p)   => [...(p || document).querySelectorAll(s)];
  const html = (id, c)  => { const n = typeof id === 'string' ? el(id) : id; if (n) n.innerHTML = c; };
  const show = id       => { const n = typeof id === 'string' ? el(id) : id; if (n) n.classList.remove('hidden'); };
  const hide = id       => { const n = typeof id === 'string' ? el(id) : id; if (n) n.classList.add('hidden'); };
  const on   = (id, ev, fn) => { const n = typeof id === 'string' ? el(id) : id; if (n) n.addEventListener(ev, fn); };
  const val  = id       => (el(id) || {}).value || '';

  // ── Modal ───────────────────────────────────────────────────────────────────
  function modal(innerHtml) {
    const ov = document.createElement('div');
    ov.className = 'modal-overlay';
    ov.innerHTML = `<div class="modal">${innerHtml}</div>`;
    ov.addEventListener('click', e => { if (e.target === ov) ov.remove(); });
    document.body.appendChild(ov);
    return ov;
  }

  return { money, date, statusBadge, roleBadge, catBadge, el, qs, qsa, html, show, hide, on, val, modal };
})();
