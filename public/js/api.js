/**
 * api.js — Client-side boundary layer.
 * One method per endpoint. No business logic — only fetch calls.
 * All routes match /public/api/{role}/{action}.php
 */
const API = (() => {
  const BASE = window.location.pathname.replace(/\/[^/]*$/, '') + '/api';

  async function req(method, path, body = null) {
    const opts = { method, credentials: 'include', headers: { 'Content-Type': 'application/json' } };
    if (body !== null) opts.body = JSON.stringify(body);
    const res  = await fetch(BASE + path, opts);
    const ct   = res.headers.get('content-type') || '';
    if (!ct.includes('application/json'))
      throw new Error(`Unexpected server response (HTTP ${res.status}).`);
    const json = await res.json();
    if (!json.ok) throw new Error(json.error || 'Request failed');
    return json;
  }

  const get  = (path, params = {}) => {
    const qs = new URLSearchParams(params).toString();
    return req('GET', qs ? path + '?' + qs : path);
  };
  const post = (path, body) => req('POST', path, body);

  return {
    // Auth — stories #11/#12, #18/#19, #29/#30, #38/#39
    login:  (email, pw) => post('/auth/login',  { email, password: pw }),
    logout: ()          => post('/auth/logout'),
    me:     ()          => get('/auth/me'),

    // User Admin — stories #1-#10
    searchUsers:  (p = {}) => get('/useradmin/search_accounts',  p),
    viewUser:     (id)     => get('/useradmin/view_account',     { id }),
    createUser:   (d)      => post('/useradmin/create_account',  d),
    updateUser:   (id, d)  => post('/useradmin/update_account',  { id, ...d }),
    suspendUser:  (id)     => post('/useradmin/suspend_account', { id }),

    // Fundraiser — stories #13-#17, #20-#23
    searchFRAs:         (p = {}) => get('/fundraiser/search_fras',         p),
    viewFRA:            (id)     => get('/fundraiser/view_fra',            { id }),
    createFRA:          (d)      => post('/fundraiser/create_fra',         d),
    updateFRA:          (id, d)  => post('/fundraiser/update_fra',         { id, ...d }),
    suspendFRA:         (id)     => post('/fundraiser/suspend_fra',        { id }),
    getTrackViews:      ()       => get('/fundraiser/track_views'),
    getTrackShortlists: ()       => get('/fundraiser/track_shortlists'),
    searchClosedFRAs:   (p = {}) => get('/fundraiser/search_closed_fras',  p),
    viewClosedFRA:      (id)     => get('/fundraiser/view_closed_fra',     { id }),

    // Donee — stories #24-#28, #31-#32
    searchDoneeFRAs:  (p = {}) => get('/donee/search_fras',       p),
    viewDoneeFRA:     (id)     => get('/donee/view_fra',          { id }),
    saveFavourite:    (id)     => post('/donee/save_favourite',   { id }),
    searchFavourites: (p = {}) => get('/donee/search_favourites', p),
    searchDonations:  (p = {}) => get('/donee/search_donations',  p),
    viewDonation:     (id)     => get('/donee/view_donation',     { id }),

    // Platform Manager — stories #33-#37, #40-#42
    searchCategories: (p = {}) => get('/platform/search_categories', p),
    viewCategory:     (id)     => get('/platform/view_category',     { id }),
    createCategory:   (d)      => post('/platform/create_category',  d),
    updateCategory:   (id, d)  => post('/platform/update_category',  { id, ...d }),
    suspendCategory:  (id)     => post('/platform/suspend_category', { id }),
    getDailyReport:   (date = '')      => get('/platform/daily_report',   date      ? { date }                : {}),
    getWeeklyReport:  (weekStart = '') => get('/platform/weekly_report',  weekStart ? { week_start: weekStart } : {}),
    getMonthlyReport: (yearMonth = '') => get('/platform/monthly_report', yearMonth ? { year_month: yearMonth } : {}),
  };
})();
