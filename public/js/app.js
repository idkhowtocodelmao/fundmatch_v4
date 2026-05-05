/**
 * app.js — Session management, navigation, and role-based routing.
 *
 * Each role has EXACTLY the pages defined in the spec:
 *
 * ADMIN      → User Management, My Profile
 * FUNDRAISER → My Campaigns, Create Campaign, Tracking, Closed Campaigns, My Profile
 * DONEE      → Browse Campaigns, Saved Campaigns, My Profile
 * PLATFORM   → Categories, Reports, My Profile
 */
const App = (() => {
  const { el, qs, qsa, show, hide, on } = Utils;

  // ── Exact nav per role ────────────────────────────────────────────────────────
  const NAV = {
    admin: [
      { id:'users',   label:'👥 User Management' },
      { id:'profile', label:'👤 My Profile' },
    ],
    fundraiser: [
      { id:'my-fras',    label:'📋 My Campaigns' },
      { id:'create-fra', label:'➕ Create Campaign' },
      { id:'tracking',   label:'📊 Activity Tracking' },
      { id:'closed-fras',label:'✅ Closed Campaigns' },
    ],
    donee: [
      { id:'browse',     label:'🔍 Browse Campaigns' },
      { id:'favourites', label:'♥ Saved Campaigns' },
      { id:'donations',  label:'🧾 Past Donations' },
    ],
    platform: [
      { id:'categories',label:'🗂 Categories' },
      { id:'reports',   label:'📈 Reports' },
    ],
  };

  // Allowed pages per role (used to block direct navigation)
  const ALLOWED = {
    admin:      ['users','profile'],
    fundraiser: ['my-fras','create-fra','tracking','closed-fras'],
    donee:      ['browse','favourites','donations'],
    platform:   ['categories','reports'],
  };

  const ROLE_CLS = { admin:'badge-red', platform:'badge-blue', fundraiser:'badge-green', donee:'badge-teal' };

  let currentUser = null;

  // ── Init ──────────────────────────────────────────────────────────────────────
  async function init() {
    try { const r = await API.me(); setUser(r.data); }
    catch(_) { showLogin(); }

    on('login-btn','click', doLogin);
    on('login-password','keydown', e => { if(e.key==='Enter') doLogin(); });
    on('logout-btn','click', doLogout);
  }

  async function doLogin() {
    hide('login-error');
    try {
      const r = await API.login(el('login-email').value.trim(), el('login-password').value);
      setUser(r.data);
    } catch(e) {
      el('login-error').textContent = e.message;
      show('login-error');
    }
  }

  async function doLogout() {
    try { await API.logout(); } catch(_) {}
    currentUser = null;
    el('main-content').innerHTML = '';
    el('nav-list').innerHTML = '';
    showLogin();
  }

  // ── Set up shell after login ──────────────────────────────────────────────────
  function setUser(user) {
    currentUser = user;
    el('nav-avatar').textContent = user.initials || (user.name||'?')[0].toUpperCase();
    el('nav-name').textContent   = user.name;
    el('nav-role').className     = `badge ${ROLE_CLS[user.role]||'badge-gray'}`;
    el('nav-role').textContent   = user.role;

    const items = NAV[user.role] || [];
    el('nav-list').innerHTML = items.map(i=>`<li data-page="${i.id}">${i.label}</li>`).join('');
    qsa('#nav-list li').forEach(li => li.onclick = () => navigate(li.dataset.page));

    hide('login-screen');
    show('app-shell');

    // Navigate to first page of this role
    navigate(items[0]?.id || 'profile');
  }

  // ── Role-gated navigate ───────────────────────────────────────────────────────
  function navigate(page) {
    if (!currentUser) { showLogin(); return; }

    const allowed = ALLOWED[currentUser.role] || [];
    if (!allowed.includes(page)) {
      el('main-content').innerHTML = `
        <div class="access-denied">
          <div style="font-size:48px">🚫</div>
          <div class="section-title">Access Denied</div>
          <div class="text-muted">Your role <strong>${currentUser.role}</strong> cannot access this page.</div>
          <button class="btn primary" style="margin-top:16px" onclick="App.goHome()">Go to Dashboard</button>
        </div>`;
      return;
    }

    qsa('#nav-list li').forEach(li => li.classList.toggle('active', li.dataset.page === page));

    switch(page) {
      // Admin
      case 'users':       Pages.renderUserList(currentUser);   break;
      // Fundraiser
      case 'my-fras':     Pages.renderMyFRAs(currentUser);     break;
      case 'create-fra':  Pages.renderCreateFRA(currentUser);  break;
      case 'tracking':    Pages.renderTracking(currentUser);   break;
      case 'closed-fras': Pages.renderClosedFRAs(currentUser); break;
      // Donee
      case 'browse':      Pages.renderBrowse(currentUser);          break;
      case 'favourites':  Pages.renderFavourites(currentUser);      break;
      case 'donations':   Pages.renderPastDonations(currentUser);   break;
      // Platform
      case 'categories':  Pages.renderCategories(currentUser); break;
      case 'reports':     Pages.renderReports(currentUser);    break;
      // All
      case 'profile':     Pages.renderProfile(currentUser);    break;
      default:
        el('main-content').innerHTML = '<div class="empty-state">Page not found.</div>';
    }
  }

  function goHome() { navigate((NAV[currentUser?.role]||[])[0]?.id || 'profile'); }
  function showLogin() {
    hide('app-shell'); show('login-screen');
    el('login-email').value = ''; el('login-password').value = ''; hide('login-error');
  }

  return { init, navigate, goHome };
})();

document.addEventListener('DOMContentLoaded', App.init);
