/**
 * pages.js — One render function per user story screen.
 *
 * Pattern (consistent across ALL roles):
 *   renderXxxList  — shows a table/list of titles + a "View" button per row
 *   renderXxxView  — shows full detail of one record (called by View button)
 *   renderXxxForm  — create / edit form
 *
 * Boundary rule: all API calls go through API.* only — no fetch() here.
 * Validation:    only the PHP boundary files validate; JS just shows errors.
 */

const Pages = (() => {
  const {
    money, date, statusBadge, roleBadge, catBadge,
    el, qs, qsa, html, on, val, modal,
  } = Utils;

  // ── Role guard ─────────────────────────────────────────────────────────────
  function guard(user, ...roles) {
    if (!user || !roles.includes(user.role)) {
      html('main-content', `
        <div class="access-denied">
          <div style="font-size:48px">🚫</div>
          <div class="section-title">Access Denied</div>
          <div class="text-muted">Your role (<strong>${user?.role || '?'}</strong>) cannot access this page.</div>
        </div>`);
      return false;
    }
    return true;
  }

  // ── Shared UI helpers ──────────────────────────────────────────────────────
  function pageHeader(title, backLabel, backFn, extraBtn = '') {
    return `
      <div class="page-header">
        <div class="section-title" style="margin:0">${title}</div>
        <div style="display:flex;gap:8px">
          ${extraBtn}
          ${backFn ? `<button class="btn" id="btn-back">${backLabel}</button>` : ''}
        </div>
      </div>`;
  }

  function searchRow(...fields) {
    return `<div class="search-row">${fields.join('')}</div>`;
  }

  function viewBtn(id, dataAttr = 'data-id') {
    return `<button class="btn sm btn-view" ${dataAttr}="${id}">View</button>`;
  }

  function detailRow(label, value) {
    return `<div class="detail-row"><span class="text-muted">${label}:</span> <strong>${value}</strong></div>`;
  }

  function detailCard(rows) {
    return `<div class="card" style="max-width:560px"><div style="display:grid;gap:10px">${rows}</div></div>`;
  }

  function progressBar(current, goal) {
    const pct = goal > 0 ? Math.min(100, Math.round((current / goal) * 100)) : 0;
    return `
      <div style="margin-top:4px">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
          <span>${money(current)} raised</span><span>${pct}% of ${money(goal)}</span>
        </div>
        <div style="background:var(--border);border-radius:4px;height:8px">
          <div style="width:${pct}%;background:var(--primary);border-radius:4px;height:8px"></div>
        </div>
      </div>`;
  }

  function errMsg(msg) { return `<div class="error-msg">${msg}</div>`; }

  // ════════════════════════════════════════════════════════════════
  // ADMIN — User Management  (Stories #1–#10)
  // ════════════════════════════════════════════════════════════════

  // Story #5 / #10 — List: title + View button only
  async function renderUserList(user) {
    if (!guard(user, 'admin')) return;
    html('main-content', `
      ${pageHeader('User Management', '', null, '<button class="btn primary" id="btn-create-user">+ Create User</button>')}
      <div id="user-summary" class="grid-4 mb-16"></div>
      ${searchRow(
        `<input id="user-search" placeholder="Search name or email…" style="flex:1"/>`,
        `<select id="user-role-filter" style="width:150px">
           <option value="">All Roles</option>
           <option>admin</option><option>platform</option><option>fundraiser</option><option>donee</option>
         </select>`,
        `<select id="user-status-filter" style="width:150px">
           <option value="">All Status</option>
           <option value="active">Active</option><option value="suspended">Suspended</option>
         </select>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
          <tbody id="user-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('user-search'))        p.search = val('user-search');
      if (val('user-role-filter'))   p.role   = val('user-role-filter');
      if (val('user-status-filter')) p.status = val('user-status-filter');
      const res = await API.searchUsers(p);
      const s   = res.summary || {};
      html('user-summary', `
        <div class="stat-card"><div class="stat-label">Total</div><div class="stat-num">${s.total || 0}</div></div>
        <div class="stat-card"><div class="stat-label">Active</div><div class="stat-num">${s.active || 0}</div></div>
        <div class="stat-card"><div class="stat-label">Fundraisers</div><div class="stat-num">${s.fundraiser || 0}</div></div>
        <div class="stat-card"><div class="stat-label">Donees</div><div class="stat-num">${s.donee || 0}</div></div>`);
      html('user-tbody', (res.data || []).map(u => `
        <tr>
          <td><div style="display:flex;align-items:center;gap:8px">
            <div class="avatar" style="width:28px;height:28px;font-size:11px">${u.initials || '?'}</div>
            <span class="fw-500">${u.name}</span>
          </div></td>
          <td>${roleBadge(u.role)}</td>
          <td><span class="badge ${u.active ? 'badge-green' : 'badge-red'}">${u.active ? 'Active' : 'Suspended'}</span></td>
          <td class="text-muted">${date(u.created_at)}</td>
          <td>${viewBtn(u.id)}</td>
        </tr>`).join('') || '<tr><td colspan="5" class="empty-state">No users found.</td></tr>');

      qsa('.btn-view').forEach(b => b.onclick = () => renderUserView(user, b.dataset.id));
    }

    on('user-search',        'input',  load);
    on('user-role-filter',   'change', load);
    on('user-status-filter', 'change', load);
    on('btn-create-user', 'click', () => renderUserForm(user));
    load();
  }

  // Story #2 / #7 — View full user detail
  async function renderUserView(user, targetId) {
    if (!guard(user, 'admin')) return;
    try {
      const u = (await API.viewUser(targetId)).data;
      html('main-content', `
        ${pageHeader('User Detail', '← Back to List', true)}
        <div class="card" style="max-width:480px">
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px">
            <div class="avatar lg">${u.initials || '?'}</div>
            <div>
              <div class="fw-500" style="font-size:17px">${u.name}</div>
              ${roleBadge(u.role)}
              <span class="badge ${u.active ? 'badge-green' : 'badge-red'}" style="margin-left:4px">
                ${u.active ? 'Active' : 'Suspended'}
              </span>
            </div>
          </div>
          <div class="divider"></div>
          <div style="margin-top:14px;display:grid;gap:10px">
            ${detailRow('Email', u.email)}
            ${detailRow('Role', u.role)}
            ${detailRow('Member since', date(u.created_at))}
          </div>
          <div style="margin-top:16px;display:flex;gap:8px">
            <button class="btn primary" id="btn-edit-user">Edit</button>
            ${u.active ? '<button class="btn danger" id="btn-suspend-user">Suspend</button>' : ''}
          </div>
        </div>`);
      on('btn-back',         'click', () => renderUserList(user));
      on('btn-edit-user',    'click', () => showEditUserModal(targetId, () => renderUserView(user, targetId)));
      on('btn-suspend-user', 'click', async () => { await API.suspendUser(targetId); renderUserView(user, targetId); });
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // Story #1 / #6 — Create user form
  function renderUserForm(user) {
    if (!guard(user, 'admin')) return;
    html('main-content', `
      ${pageHeader('Create User Account', '← Back', true)}
      <div class="card" style="max-width:480px">
        <div class="form-group"><label class="form-label">Full Name *</label><input id="cf-name"/></div>
        <div class="form-group"><label class="form-label">Email *</label><input id="cf-email" type="email"/></div>
        <div class="form-group"><label class="form-label">Password *</label><input id="cf-pw" type="password"/></div>
        <div class="form-group"><label class="form-label">Role *</label>
          <select id="cf-role">
            <option value="donee">Donee</option>
            <option value="fundraiser">Fundraiser</option>
            <option value="platform">Platform Manager</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div id="cf-err"></div>
        <button class="btn primary" id="cf-submit">Create Account</button>
      </div>`);
    on('btn-back',  'click', () => renderUserList(user));
    on('cf-submit', 'click', async () => {
      try {
        await API.createUser({ name: val('cf-name'), email: val('cf-email'), password: val('cf-pw'), role: val('cf-role') });
        renderUserList(user);
      } catch (e) { html('cf-err', errMsg(e.message)); }
    });
  }

  // Story #3 / #8 — Edit user modal
  function showEditUserModal(id, onDone) {
    API.viewUser(id).then(res => {
      const u = res.data;
      const m = modal(`
        <div class="modal-header"><span class="modal-title">Edit User</span><button class="modal-close btn ghost sm">×</button></div>
        <div class="form-group"><label class="form-label">Name</label><input id="eu-name" value="${u.name}"/></div>
        <div class="form-group"><label class="form-label">Email</label><input id="eu-email" type="email" value="${u.email}"/></div>
        <div class="form-group"><label class="form-label">Role</label>
          <select id="eu-role">
            <option value="admin"      ${u.role === 'admin'      ? 'selected' : ''}>Admin</option>
            <option value="fundraiser" ${u.role === 'fundraiser' ? 'selected' : ''}>Fundraiser</option>
            <option value="donee"      ${u.role === 'donee'      ? 'selected' : ''}>Donee</option>
            <option value="platform"   ${u.role === 'platform'   ? 'selected' : ''}>Platform Manager</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">New Password (leave blank to keep)</label><input id="eu-pw" type="password"/></div>
        <div id="eu-err"></div>
        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
          <button class="btn modal-close-btn">Cancel</button>
          <button class="btn primary" id="eu-save">Save Changes</button>
        </div>`);
      qs('.modal-close', m).onclick = qs('.modal-close-btn', m).onclick = () => m.remove();
      on('eu-save', 'click', async () => {
        try {
          await API.updateUser(id, { name: val('eu-name'), email: val('eu-email'), password: val('eu-pw'), role: val('eu-role') });
          m.remove(); onDone();
        } catch (e) { html('eu-err', errMsg(e.message)); }
      });
    });
  }

  // ════════════════════════════════════════════════════════════════
  // FUNDRAISER — FRA Management  (Stories #13–#17)
  // ════════════════════════════════════════════════════════════════

  // Story #17 — List: title + View button only
  async function renderMyFRAs(user) {
    if (!guard(user, 'fundraiser')) return;
    let cats = [];
    try { cats = (await API.searchCategories({ status: 'active' })).data || []; } catch (_) {}

    html('main-content', `
      ${pageHeader('My Fundraising Activities', '', null, '<button class="btn primary" id="btn-new-fra">+ Create FRA</button>')}
      ${searchRow(
        `<input id="fra-search" placeholder="Search campaigns…" style="flex:1"/>`,
        `<select id="fra-cat" style="width:160px">
           <option value="">All Categories</option>
           ${cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
         </select>`,
        `<select id="fra-status" style="width:150px">
           <option value="">All Status</option>
           <option>Active</option><option>Completed</option><option>Suspended</option>
         </select>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
          <tbody id="fra-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('fra-search')) p.search      = val('fra-search');
      if (val('fra-cat'))    p.category_id = val('fra-cat');
      if (val('fra-status')) p.status      = val('fra-status');
      const fras = (await API.searchFRAs(p)).data || [];
      html('fra-tbody', fras.map(f => `
        <tr>
          <td class="fw-500">${f.title}</td>
          <td>${catBadge(f.category_name || '')}</td>
          <td>${statusBadge(f.status)}</td>
          <td>${viewBtn(f.id)}</td>
        </tr>`).join('') || '<tr><td colspan="4" class="empty-state">No campaigns found.</td></tr>');

      qsa('.btn-view').forEach(b => b.onclick = () => renderFRAView(user, b.dataset.id));
    }

    on('fra-search', 'input',  load);
    on('fra-cat',    'change', load);
    on('fra-status', 'change', load);
    on('btn-new-fra', 'click', () => renderCreateFRA(user));
    load();
  }

  // Story #14 — View full FRA detail
  async function renderFRAView(user, fraId) {
    if (!guard(user, 'fundraiser')) return;
    try {
      const f = (await API.viewFRA(fraId)).data;
      html('main-content', `
        ${pageHeader('Campaign Detail', '← Back to My FRAs', true, f.status !== 'Suspended'
          ? `<button class="btn primary" id="btn-edit-fra">Edit</button>
             <button class="btn danger"  id="btn-suspend-fra">Suspend</button>`
          : '')}
        <div class="card" style="max-width:560px">
          <div class="fw-500" style="font-size:18px;margin-bottom:6px">${f.title}</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px">
            ${catBadge(f.category_name || '')} ${statusBadge(f.status)}
          </div>
          <div class="divider"></div>
          <div style="margin-top:14px;display:grid;gap:10px">
            ${detailRow('Description', f.description || '—')}
            ${detailRow('Category',    f.category_name || '—')}
            ${detailRow('Created',     date(f.created_at))}
            ${detailRow('End Date',    f.end_date ? date(f.end_date) : 'No end date')}
            ${detailRow('Days Remaining', f.days_remaining !== null ? f.days_remaining + ' days' : '—')}
          </div>
          <div style="margin-top:16px">
            <div class="text-muted" style="font-size:12px;margin-bottom:4px">Progress towards goal</div>
            ${progressBar(0, f.goal)}
          </div>
          <div style="margin-top:16px;display:flex;gap:16px;font-size:13px;color:var(--text-muted)">
            <span>👁 ${(f.views || 0).toLocaleString()} views</span>
            <span>♥ ${f.shortlists || 0} shortlists</span>
          </div>
        </div>`);
      on('btn-back',        'click', () => renderMyFRAs(user));
      on('btn-edit-fra',    'click', () => renderEditFRA(user, fraId));
      on('btn-suspend-fra', 'click', async () => {
        if (confirm('Suspend this campaign?')) { await API.suspendFRA(fraId); renderFRAView(user, fraId); }
      });
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // Story #13 — Create FRA form
  async function renderCreateFRA(user) {
    if (!guard(user, 'fundraiser')) return;
    let cats = [];
    try { cats = (await API.searchCategories({ status: 'active' })).data || []; } catch (_) {}

    html('main-content', `
      ${pageHeader('Create Fundraising Activity', '← Back', true)}
      <div class="card" style="max-width:560px">
        <div class="form-group"><label class="form-label">Title *</label>
          <input id="nf-title" placeholder="Give your campaign a clear title"/></div>
        <div class="form-group"><label class="form-label">Description</label>
          <textarea id="nf-desc" rows="4" placeholder="Describe your campaign…"></textarea></div>
        <div class="grid-2">
          <div class="form-group"><label class="form-label">Category *</label>
            <select id="nf-cat">
              <option value="">Select category…</option>
              ${cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
            </select></div>
          <div class="form-group"><label class="form-label">Goal ($) *</label>
            <input id="nf-goal" type="number" min="1" placeholder="e.g. 50000"/></div>
        </div>
        <div class="form-group"><label class="form-label">End Date</label>
          <input id="nf-end" type="date"/></div>
        <div id="nf-err"></div>
        <button class="btn primary" id="nf-submit">Submit Campaign</button>
        <div class="text-muted" style="font-size:11px;margin-top:8px">New campaigns need platform approval before going live.</div>
      </div>`);
    on('btn-back',  'click', () => renderMyFRAs(user));
    on('nf-submit', 'click', async () => {
      try {
        await API.createFRA({ title: val('nf-title'), description: val('nf-desc'), category_id: val('nf-cat'), goal: val('nf-goal'), end_date: val('nf-end') || null });
        renderMyFRAs(user);
      } catch (e) { html('nf-err', errMsg(e.message)); }
    });
  }

  // Story #15 — Edit FRA form
  async function renderEditFRA(user, fraId) {
    if (!guard(user, 'fundraiser')) return;
    let f, cats = [];
    try {
      [f, cats] = await Promise.all([
        API.viewFRA(fraId).then(r => r.data),
        API.searchCategories({ status: 'active' }).then(r => r.data || []),
      ]);
    } catch (e) { html('main-content', errMsg(e.message)); return; }

    html('main-content', `
      ${pageHeader('Edit Campaign', '← Back', true)}
      <div class="card" style="max-width:560px">
        <div class="form-group"><label class="form-label">Title</label>
          <input id="ef-title" value="${f.title}"/></div>
        <div class="form-group"><label class="form-label">Description</label>
          <textarea id="ef-desc" rows="4">${f.description}</textarea></div>
        <div class="grid-2">
          <div class="form-group"><label class="form-label">Category</label>
            <select id="ef-cat">
              ${cats.map(c => `<option value="${c.id}" ${c.id === f.category_id ? 'selected' : ''}>${c.name}</option>`).join('')}
            </select></div>
          <div class="form-group"><label class="form-label">Goal ($)</label>
            <input id="ef-goal" type="number" value="${f.goal}"/></div>
        </div>
        <div class="form-group"><label class="form-label">End Date</label>
          <input id="ef-end" type="date" value="${f.end_date || ''}"/></div>
        <div id="ef-err"></div>
        <button class="btn primary" id="ef-save">Save Changes</button>
      </div>`);
    on('btn-back', 'click', () => renderFRAView(user, fraId));
    on('ef-save',  'click', async () => {
      try {
        await API.updateFRA(fraId, { title: val('ef-title'), description: val('ef-desc'), category_id: val('ef-cat'), goal: val('ef-goal'), end_date: val('ef-end') || null });
        renderFRAView(user, fraId);
      } catch (e) { html('ef-err', errMsg(e.message)); }
    });
  }

  // ════════════════════════════════════════════════════════════════
  // FUNDRAISER — Tracking  (Stories #20–#21)
  // ════════════════════════════════════════════════════════════════

  async function renderTracking(user) {
    if (!guard(user, 'fundraiser')) return;
    html('main-content', `
      <div class="section-title">Activity Tracking</div>
      <div class="tabs mb-16">
        <div class="tab active" id="tab-views">Views</div>
        <div class="tab" id="tab-shortlists">Shortlists</div>
      </div>
      <div id="track-table"></div>`);

    async function loadViews() {
      try {
        const rows = (await API.getTrackViews()).data || [];
        renderTrackTable(rows, 'Views');
      } catch (e) { html('track-table', errMsg(e.message)); }
    }
    async function loadShortlists() {
      try {
        const rows = (await API.getTrackShortlists()).data || [];
        renderTrackTable(rows, 'Shortlists');
      } catch (e) { html('track-table', errMsg(e.message)); }
    }
    function renderTrackTable(rows, metric) {
      html('track-table', rows.length ? `
        <div class="card" style="padding:0;overflow:hidden">
          <table class="table">
            <thead><tr><th>Title</th><th>Category</th><th>Views</th><th>Shortlists</th><th>Goal</th><th>Status</th></tr></thead>
            <tbody>
              ${rows.map(f => `<tr>
                <td class="fw-500">${f.title}</td>
                <td>${catBadge(f.category_name || '')}</td>
                <td><strong>${(f.views || 0).toLocaleString()}</strong></td>
                <td><strong>${f.shortlists || 0}</strong></td>
                <td>${money(f.goal || 0)}</td>
                <td>${statusBadge(f.status)}</td>
              </tr>`).join('')}
            </tbody>
          </table>
        </div>` : '<div class="empty-state"><div class="empty-icon">📊</div>No campaigns yet.</div>');
    }

    on('tab-views',      'click', () => { qsa('.tab').forEach(t => t.classList.remove('active')); el('tab-views').classList.add('active');      loadViews(); });
    on('tab-shortlists', 'click', () => { qsa('.tab').forEach(t => t.classList.remove('active')); el('tab-shortlists').classList.add('active'); loadShortlists(); });
    loadViews();
  }

  // ════════════════════════════════════════════════════════════════
  // FUNDRAISER — Closed FRAs  (Stories #22–#23)
  // ════════════════════════════════════════════════════════════════

  // Story #22 — List: title + View button only
  async function renderClosedFRAs(user) {
    if (!guard(user, 'fundraiser')) return;
    let cats = [];
    try { cats = (await API.searchCategories()).data || []; } catch (_) {}

    html('main-content', `
      <div class="section-title">Completed / Expired Campaigns</div>
      ${searchRow(
        `<input id="cl-search" placeholder="Search closed campaigns…" style="flex:1"/>`,
        `<select id="cl-cat" style="width:160px">
           <option value="">All Categories</option>
           ${cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
         </select>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>End Date</th><th>Action</th></tr></thead>
          <tbody id="cl-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('cl-search')) p.search      = val('cl-search');
      if (val('cl-cat'))    p.category_id = val('cl-cat');
      const fras = (await API.searchClosedFRAs(p)).data || [];
      html('cl-tbody', fras.map(f => `
        <tr>
          <td class="fw-500">${f.title}</td>
          <td>${catBadge(f.category_name || '')}</td>
          <td>${statusBadge(f.status)}</td>
          <td class="text-muted">${f.end_date ? date(f.end_date) : '—'}</td>
          <td>${viewBtn(f.id)}</td>
        </tr>`).join('') || '<tr><td colspan="5" class="empty-state">No closed campaigns found.</td></tr>');
      qsa('.btn-view').forEach(b => b.onclick = () => renderClosedFRAView(user, b.dataset.id));
    }
    on('cl-search', 'input',  load);
    on('cl-cat',    'change', load);
    load();
  }

  // Story #23 — View full closed FRA detail
  async function renderClosedFRAView(user, fraId) {
    if (!guard(user, 'fundraiser')) return;
    try {
      const f = (await API.viewClosedFRA(fraId)).data;
      html('main-content', `
        ${pageHeader('Closed Campaign Detail', '← Back to Closed FRAs', true)}
        <div class="card" style="max-width:560px">
          <div class="fw-500" style="font-size:18px;margin-bottom:6px">${f.title}</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px">
            ${catBadge(f.category_name || '')} ${statusBadge(f.status)}
            <span class="badge badge-gray">Closed</span>
          </div>
          <div class="divider"></div>
          <div style="margin-top:14px;display:grid;gap:10px">
            ${detailRow('Description', f.description || '—')}
            ${detailRow('Category',    f.category_name || '—')}
            ${detailRow('Created',     date(f.created_at))}
            ${detailRow('End Date',    f.end_date ? date(f.end_date) : '—')}
          </div>
          <div style="margin-top:16px">
            <div class="text-muted" style="font-size:12px;margin-bottom:4px">Final progress towards goal</div>
            ${progressBar(0, f.goal)}
          </div>
          <div style="margin-top:16px;display:flex;gap:16px;font-size:13px;color:var(--text-muted)">
            <span>👁 ${(f.views || 0).toLocaleString()} views</span>
            <span>♥ ${f.shortlists || 0} shortlists</span>
          </div>
        </div>`);
      on('btn-back', 'click', () => renderClosedFRAs(user));
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // ════════════════════════════════════════════════════════════════
  // DONEE — Browse FRAs  (Stories #24–#25)
  // ════════════════════════════════════════════════════════════════

  // Story #24 — List: title + View button only
  async function renderBrowse(user) {
    if (!guard(user, 'donee')) return;
    let cats = [];
    try { cats = (await API.searchCategories({ status: 'active' })).data || []; } catch (_) {}

    html('main-content', `
      <div class="section-title">Browse Fundraising Activities</div>
      ${searchRow(
        `<input id="br-search" placeholder="Search campaigns…" style="flex:1"/>`,
        `<select id="br-cat" style="width:160px">
           <option value="">All Categories</option>
           ${cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
         </select>`
      )}
      <div id="br-count" class="text-muted mb-12"></div>
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Title</th><th>Category</th><th>Days Left</th><th>Action</th></tr></thead>
          <tbody id="br-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('br-search')) p.search      = val('br-search');
      if (val('br-cat'))    p.category_id = val('br-cat');
      try {
        const fras = (await API.searchDoneeFRAs(p)).data || [];
        html('br-count', `${fras.length} campaign${fras.length !== 1 ? 's' : ''} found`);
        html('br-tbody', fras.map(f => `
          <tr>
            <td class="fw-500">${f.title}</td>
            <td>${catBadge(f.category_name || '')}</td>
            <td class="text-muted">${f.days_remaining !== null ? f.days_remaining + 'd left' : '—'}</td>
            <td>${viewBtn(f.id)}</td>
          </tr>`).join('') || '<tr><td colspan="4" class="empty-state">No campaigns found.</td></tr>');
        qsa('.btn-view').forEach(b => b.onclick = () => renderDoneeFRAView(user, b.dataset.id));
      } catch (e) { html('br-tbody', `<tr><td colspan="4">${errMsg(e.message)}</td></tr>`); }
    }
    on('br-search', 'input',  load);
    on('br-cat',    'change', load);
    load();
  }

  // Story #25 — View full FRA detail (donee)
  async function renderDoneeFRAView(user, fraId) {
    if (!guard(user, 'donee')) return;
    try {
      const f = (await API.viewDoneeFRA(fraId)).data;
      html('main-content', `
        ${pageHeader('Campaign Detail', '← Back to Browse', true)}
        <div class="card" style="max-width:560px">
          <div class="fw-500" style="font-size:18px;margin-bottom:6px">${f.title}</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px">
            ${catBadge(f.category_name || '')} ${statusBadge(f.status)}
          </div>
          <div class="divider"></div>
          <div style="margin-top:14px;display:grid;gap:10px">
            ${detailRow('Description', f.description || '—')}
            ${detailRow('Category',    f.category_name || '—')}
            ${detailRow('Fundraiser',  f.fr_name || '—')}
            ${detailRow('Start Date',  date(f.created_at))}
            ${detailRow('End Date',    f.end_date ? date(f.end_date) : 'No end date')}
            ${detailRow('Days Remaining', f.days_remaining !== null ? f.days_remaining + ' days' : '—')}
          </div>
          <div style="margin-top:16px">
            <div class="text-muted" style="font-size:12px;margin-bottom:4px">Progress towards goal</div>
            ${progressBar(0, f.goal)}
          </div>
          <div style="margin-top:16px">
            <button class="btn primary" id="btn-save-fav">♥ Save to Favourites</button>
          </div>
        </div>`);
      on('btn-back',     'click', () => renderBrowse(user));
      on('btn-save-fav', 'click', async () => {
        try {
          await API.saveFavourite(fraId);
          el('btn-save-fav').textContent = '♥ Saved!';
          el('btn-save-fav').disabled = true;
        } catch (e) { alert(e.message); }
      });
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // ════════════════════════════════════════════════════════════════
  // DONEE — Favourites  (Stories #27–#28)
  // ════════════════════════════════════════════════════════════════

  // Story #27 — List: title + View button only
  async function renderFavourites(user) {
    if (!guard(user, 'donee')) return;
    let cats = [];
    try { cats = (await API.searchCategories({ status: 'active' })).data || []; } catch (_) {}

    html('main-content', `
      <div class="section-title">Saved Campaigns</div>
      ${searchRow(
        `<input id="fv-search" placeholder="Search saved campaigns…" style="flex:1"/>`,
        `<select id="fv-cat" style="width:160px">
           <option value="">All Categories</option>
           ${cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('')}
         </select>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Title</th><th>Category</th><th>Days Left</th><th>Action</th></tr></thead>
          <tbody id="fv-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('fv-search')) p.search      = val('fv-search');
      if (val('fv-cat'))    p.category_id = val('fv-cat');
      try {
        const fras = (await API.searchFavourites(p)).data || [];
        html('fv-tbody', fras.map(f => `
          <tr>
            <td class="fw-500">${f.title}</td>
            <td>${catBadge(f.category_name || '')}</td>
            <td class="text-muted">${f.days_remaining !== null ? f.days_remaining + 'd left' : '—'}</td>
            <td>${viewBtn(f.id)}</td>
          </tr>`).join('') || '<tr><td colspan="4" class="empty-state">No saved campaigns found.</td></tr>');
        qsa('.btn-view').forEach(b => b.onclick = () => renderDoneeFRAView(user, b.dataset.id));
      } catch (e) { html('fv-tbody', `<tr><td colspan="4">${errMsg(e.message)}</td></tr>`); }
    }
    on('fv-search', 'input',  load);
    on('fv-cat',    'change', load);
    load();
  }

  // ════════════════════════════════════════════════════════════════
  // DONEE — Donations  (Stories #31–#32)
  // ════════════════════════════════════════════════════════════════

  // Story #31 — List: campaign title + View button only
  async function renderPastDonations(user) {
    if (!guard(user, 'donee')) return;
    html('main-content', `
      <div class="section-title">Past Donations</div>
      ${searchRow(
        `<input id="don-search" placeholder="Search campaign name…" style="flex:1"/>`,
        `<select id="don-status" style="width:140px">
           <option value="">All Status</option>
           <option>Completed</option><option>Refunded</option>
         </select>`,
        `<input id="don-from" type="date" title="From date" style="width:155px"/>`,
        `<input id="don-to"   type="date" title="To date"   style="width:155px"/>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Campaign</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
          <tbody id="don-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('don-search')) p.search = val('don-search');
      if (val('don-status')) p.status = val('don-status');
      if (val('don-from'))   p.from   = val('don-from');
      if (val('don-to'))     p.to     = val('don-to');
      try {
        const dons = (await API.searchDonations(p)).data || [];
        html('don-tbody', dons.map(d => `
          <tr>
            <td class="fw-500">${d.fra_title}</td>
            <td class="fw-500">${money(d.amount)}</td>
            <td><span class="badge ${d.status === 'Completed' ? 'badge-green' : 'badge-red'}">${d.status}</span></td>
            <td class="text-muted">${date(d.created_at)}</td>
            <td>${viewBtn(d.id)}</td>
          </tr>`).join('') || '<tr><td colspan="5" class="empty-state">No donations found.</td></tr>');
        qsa('.btn-view').forEach(b => b.onclick = () => renderDonationView(user, b.dataset.id));
      } catch (e) { html('don-tbody', `<tr><td colspan="5">${errMsg(e.message)}</td></tr>`); }
    }
    on('don-search', 'input',  load);
    on('don-status', 'change', load);
    on('don-from',   'change', load);
    on('don-to',     'change', load);
    load();
  }

  // Story #32 — View full donation detail
  async function renderDonationView(user, donationId) {
    if (!guard(user, 'donee')) return;
    try {
      const d = (await API.viewDonation(donationId)).data;
      html('main-content', `
        ${pageHeader('Donation Detail', '← Back to Donations', true)}
        ${detailCard(`
          ${detailRow('Campaign',  d.fra_title)}
          ${detailRow('Category',  d.category)}
          ${detailRow('Amount',    money(d.amount))}
          ${detailRow('Status',    d.status)}
          ${detailRow('Date',      date(d.created_at))}
          ${detailRow('Fundraiser ID', d.fr_id)}
        `)}`);
      on('btn-back', 'click', () => renderPastDonations(user));
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // ════════════════════════════════════════════════════════════════
  // PLATFORM — Categories  (Stories #33–#37)
  // ════════════════════════════════════════════════════════════════

  // Story #37 — List: name + View button only
  async function renderCategories(user) {
    if (!guard(user, 'platform')) return;
    html('main-content', `
      ${pageHeader('FRA Categories', '', null, '<button class="btn primary" id="btn-new-cat">+ Create Category</button>')}
      ${searchRow(
        `<input id="cat-search" placeholder="Search categories…" style="flex:1"/>`,
        `<select id="cat-status-filter" style="width:160px">
           <option value="">All Status</option>
           <option value="active">Active</option>
           <option value="suspended">Suspended</option>
         </select>`
      )}
      <div class="card" style="padding:0;overflow:hidden">
        <table class="table">
          <thead><tr><th>Name</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
          <tbody id="cat-tbody"></tbody>
        </table>
      </div>`);

    async function load() {
      const p = {};
      if (val('cat-search'))        p.search = val('cat-search');
      if (val('cat-status-filter')) p.status = val('cat-status-filter');
      const cats = (await API.searchCategories(p)).data || [];
      html('cat-tbody', cats.map(c => `
        <tr>
          <td class="fw-500">${c.name}</td>
          <td><span class="badge ${c.active ? 'badge-green' : 'badge-red'}">${c.active ? 'Active' : 'Suspended'}</span></td>
          <td class="text-muted">${date(c.created_at)}</td>
          <td>${viewBtn(c.id)}</td>
        </tr>`).join('') || '<tr><td colspan="4" class="empty-state">No categories found.</td></tr>');
      qsa('.btn-view').forEach(b => b.onclick = () => renderCategoryView(user, b.dataset.id));
    }

    on('cat-search',        'input',  load);
    on('cat-status-filter', 'change', load);
    on('btn-new-cat', 'click', () => showCreateCatModal(load));
    load();
  }

  // Story #34 — View full category detail
  async function renderCategoryView(user, catId) {
    if (!guard(user, 'platform')) return;
    try {
      const c = (await API.viewCategory(catId)).data;
      html('main-content', `
        ${pageHeader('Category Detail', '← Back to Categories', true, c.active
          ? `<button class="btn primary" id="btn-edit-cat">Edit</button>
             <button class="btn danger"  id="btn-suspend-cat">Suspend</button>`
          : `<button class="btn primary" id="btn-edit-cat">Edit</button>`)}
        ${detailCard(`
          ${detailRow('Name',        c.name)}
          ${detailRow('Description', c.description || '—')}
          ${detailRow('Status',      c.active ? 'Active' : 'Suspended')}
          ${detailRow('Created',     date(c.created_at))}
        `)}`);
      on('btn-back',        'click', () => renderCategories(user));
      on('btn-edit-cat',    'click', () => showEditCatModal(catId, c.name, c.description || '', () => renderCategoryView(user, catId)));
      on('btn-suspend-cat', 'click', async () => {
        if (confirm('Suspend this category?')) { await API.suspendCategory(catId); renderCategoryView(user, catId); }
      });
    } catch (e) { html('main-content', errMsg(e.message)); }
  }

  // Story #33 — Create category modal
  function showCreateCatModal(onDone) {
    const m = modal(`
      <div class="modal-header"><span class="modal-title">Create Category</span><button class="modal-close btn ghost sm">×</button></div>
      <div class="form-group"><label class="form-label">Category Name *</label><input id="nc-name"/></div>
      <div class="form-group"><label class="form-label">Description</label><textarea id="nc-desc" rows="2"></textarea></div>
      <div id="nc-err"></div>
      <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
        <button class="btn modal-close-btn">Cancel</button>
        <button class="btn primary" id="nc-save">Create</button>
      </div>`);
    qs('.modal-close', m).onclick = qs('.modal-close-btn', m).onclick = () => m.remove();
    on('nc-save', 'click', async () => {
      try { await API.createCategory({ name: val('nc-name'), description: val('nc-desc') }); m.remove(); onDone(); }
      catch (e) { html('nc-err', errMsg(e.message)); }
    });
  }

  // Story #35 — Edit category modal
  function showEditCatModal(id, name, desc, onDone) {
    const m = modal(`
      <div class="modal-header"><span class="modal-title">Edit Category</span><button class="modal-close btn ghost sm">×</button></div>
      <div class="form-group"><label class="form-label">Name</label><input id="ec-name" value="${name}"/></div>
      <div class="form-group"><label class="form-label">Description</label><textarea id="ec-desc" rows="2">${desc}</textarea></div>
      <div id="ec-err"></div>
      <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
        <button class="btn modal-close-btn">Cancel</button>
        <button class="btn primary" id="ec-save">Save</button>
      </div>`);
    qs('.modal-close', m).onclick = qs('.modal-close-btn', m).onclick = () => m.remove();
    on('ec-save', 'click', async () => {
      try { await API.updateCategory(id, { name: val('ec-name'), description: val('ec-desc') }); m.remove(); onDone(); }
      catch (e) { html('ec-err', errMsg(e.message)); }
    });
  }

  // ════════════════════════════════════════════════════════════════
  // PLATFORM — Reports  (Stories #40–#42)
  // ════════════════════════════════════════════════════════════════

  async function renderReports(user) {
    if (!guard(user, 'platform')) return;
    const today       = new Date().toISOString().slice(0, 10);
    const thisWeekMon = (() => { const d = new Date(); d.setDate(d.getDate() - ((d.getDay() + 6) % 7)); return d.toISOString().slice(0, 10); })();
    const thisMonth   = today.slice(0, 7);

    html('main-content', `
      <div class="section-title">Platform Reports</div>
      <div class="tabs mb-16">
        <div class="tab active" data-period="daily">Daily</div>
        <div class="tab" data-period="weekly">Weekly</div>
        <div class="tab" data-period="monthly">Monthly</div>
      </div>
      <div id="rep-picker" class="card mb-16" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <div id="picker-daily" style="display:flex;align-items:center;gap:8px">
          <label class="form-label" style="margin:0">Date:</label>
          <input type="date" id="rep-date" value="${today}" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px"/>
        </div>
        <div id="picker-weekly" style="display:none;align-items:center;gap:8px">
          <label class="form-label" style="margin:0">Week starting (Monday):</label>
          <input type="date" id="rep-week" value="${thisWeekMon}" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px"/>
        </div>
        <div id="picker-monthly" style="display:none;align-items:center;gap:8px">
          <label class="form-label" style="margin:0">Month:</label>
          <input type="month" id="rep-month" value="${thisMonth}" style="padding:6px 10px;border:1px solid var(--border);border-radius:6px"/>
        </div>
        <button class="btn primary" id="rep-generate">Generate Report</button>
      </div>
      <div id="rep-body"></div>`);

    async function loadReport(period) {
      html('rep-body', '<div class="text-muted" style="padding:20px">Loading…</div>');
      try {
        let r;
        if (period === 'daily')   r = (await API.getDailyReport(val('rep-date'))).data;
        if (period === 'weekly')  r = (await API.getWeeklyReport(val('rep-week'))).data;
        if (period === 'monthly') r = (await API.getMonthlyReport(val('rep-month'))).data;
        html('rep-body', `
          <div class="fw-500 text-muted mb-12" style="font-size:13px">Report for: ${r.period}</div>
          <div class="grid-4 mb-16">
            <div class="stat-card"><div class="stat-label">New Campaigns</div><div class="stat-num">${r.new_fras}</div></div>
            <div class="stat-card"><div class="stat-label">Active</div><div class="stat-num">${r.active_fras}</div></div>
            <div class="stat-card"><div class="stat-label">Completed</div><div class="stat-num">${r.completed_fras}</div></div>
            <div class="stat-card"><div class="stat-label">Total Users</div><div class="stat-num">${r.total_users}</div></div>
          </div>
          <div class="card">
            <div class="fw-500 mb-12">Campaigns by Category</div>
            ${Object.entries(r.by_category || {}).map(([cat, count]) => `
              <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);font-size:13px">
                <span>${cat}</span><span class="text-muted">${count} campaign${count !== 1 ? 's' : ''}</span>
              </div>`).join('')}
          </div>`);
      } catch (e) { html('rep-body', errMsg(e.message)); }
    }

    function showPicker(period) {
      el('picker-daily').style.display   = period === 'daily'   ? 'flex' : 'none';
      el('picker-weekly').style.display  = period === 'weekly'  ? 'flex' : 'none';
      el('picker-monthly').style.display = period === 'monthly' ? 'flex' : 'none';
    }

    let current = 'daily';
    loadReport(current);

    qsa('.tab').forEach(t => t.onclick = () => {
      qsa('.tab').forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      current = t.dataset.period;
      showPicker(current);
    });
    on('rep-generate', 'click', () => loadReport(current));
  }

  // ════════════════════════════════════════════════════════════════
  // SHARED — My Profile  (all roles)
  // ════════════════════════════════════════════════════════════════

  function renderProfile(user) {
    html('main-content', `
      <div class="section-title">My Profile</div>
      <div class="card" style="max-width:440px">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px">
          <div class="avatar lg">${user.initials || '?'}</div>
          <div>
            <div class="fw-500" style="font-size:17px">${user.name}</div>
            ${roleBadge(user.role)}
          </div>
        </div>
        <div class="divider"></div>
        <div class="form-group" style="margin-top:16px"><label class="form-label">Display Name</label>
          <input id="pf-name" value="${user.name}"/></div>
        <div class="form-group"><label class="form-label">Email</label>
          <input id="pf-email" type="email" value="${user.email}"/></div>
        <div class="form-group"><label class="form-label">New Password (leave blank to keep)</label>
          <input id="pf-pw" type="password" placeholder="New password"/></div>
        <div id="pf-msg"></div>
        <button class="btn primary" id="pf-save">Save Changes</button>
      </div>`);
    on('pf-save', 'click', async () => {
      try {
        const d = { name: val('pf-name'), email: val('pf-email') };
        if (val('pf-pw')) d.password = val('pf-pw');
        await API.updateUser(user.id, d);
        user.name = d.name; user.email = d.email;
        el('nav-name').textContent = user.name;
        html('pf-msg', '<div style="color:var(--success);font-size:12px;margin-bottom:8px">✓ Profile updated successfully.</div>');
      } catch (e) { html('pf-msg', errMsg(e.message)); }
    });
  }

  // ── Public API ─────────────────────────────────────────────────────────────
  return {
    // Admin
    renderUserList, renderUserView, renderUserForm,
    // Fundraiser
    renderMyFRAs, renderFRAView, renderCreateFRA, renderEditFRA,
    renderTracking, renderClosedFRAs, renderClosedFRAView,
    // Donee
    renderBrowse, renderDoneeFRAView, renderFavourites,
    renderPastDonations, renderDonationView,
    // Platform
    renderCategories, renderCategoryView, renderReports,
    // Shared
    renderProfile,
  };
})();
