<?php
declare(strict_types=1);

/**
 * ROUTER — public/index.php
 * ─────────────────────────────────────────────────────────────
 * Single entry point. Serves static frontend assets and
 * dispatches every /api/* request to its boundary file.
 * 36 boundary files = 2 (login/logout) + 34 (one per story).
 * This file contains NO business logic and NO SQL.
 */

$rawUri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$uri       = ($scriptDir !== '' && str_starts_with($rawUri, $scriptDir))
           ? substr($rawUri, strlen($scriptDir)) : $rawUri;
$uri       = '/' . ltrim($uri, '/');

$parts = array_values(array_filter(explode('/', $uri)));
$seg   = fn(int $i) => $parts[$i] ?? '';

// ── Serve SPA and static assets ───────────────────────────────
if ($seg(0) !== 'api') {
    $file = __DIR__ . $uri;
    if ($uri !== '/' && file_exists($file) && is_file($file)) {
        $mime = ['css' => 'text/css', 'js' => 'application/javascript', 'html' => 'text/html'];
        header('Content-Type: ' . ($mime[pathinfo($file, PATHINFO_EXTENSION)] ?? 'text/plain'));
        readfile($file);
    } else {
        header('Content-Type: text/html');
        readfile(__DIR__ . '/index.html');
    }
    exit;
}

// ── Route map: boundary files organised by role folder ───────
$routes = [

    // ── Auth (shared across all roles) ────────────────────────
    'auth/login'   => 'auth/login.php',    // #11 #18 #29 #38
    'auth/logout'  => 'auth/logout.php',   // #12 #19 #30 #39
    'auth/me'      => 'auth/me.php',       // session resume

    // ── User Admin: profiles (#1–#5) ─────────────────────────
    'useradmin/create_profile'  => 'useradmin/create_profile.php',   // #1
    'useradmin/view_profile'    => 'useradmin/view_profile.php',     // #2
    'useradmin/update_profile'  => 'useradmin/update_profile.php',   // #3
    'useradmin/suspend_profile' => 'useradmin/suspend_profile.php',  // #4
    'useradmin/search_profiles' => 'useradmin/search_profiles.php',  // #5

    // ── User Admin: accounts (#6–#10) ─────────────────────────
    'useradmin/create_account'  => 'useradmin/create_account.php',   // #6
    'useradmin/view_account'    => 'useradmin/view_account.php',     // #7
    'useradmin/update_account'  => 'useradmin/update_account.php',   // #8
    'useradmin/suspend_account' => 'useradmin/suspend_account.php',  // #9
    'useradmin/search_accounts' => 'useradmin/search_accounts.php',  // #10

    // ── Fundraiser: FRA management (#13–#17) ──────────────────
    'fundraiser/create_fra'   => 'fundraiser/create_fra.php',   // #13
    'fundraiser/view_fra'     => 'fundraiser/view_fra.php',     // #14
    'fundraiser/update_fra'   => 'fundraiser/update_fra.php',   // #15
    'fundraiser/suspend_fra'  => 'fundraiser/suspend_fra.php',  // #16
    'fundraiser/search_fras'  => 'fundraiser/search_fras.php',  // #17

    // ── Fundraiser: tracking & history (#20–#23) ──────────────
    'fundraiser/track_views'       => 'fundraiser/track_views.php',       // #20
    'fundraiser/track_shortlists'  => 'fundraiser/track_shortlists.php',  // #21
    'fundraiser/search_closed_fras'=> 'fundraiser/search_closed_fras.php',// #22
    'fundraiser/view_closed_fra'   => 'fundraiser/view_closed_fra.php',   // #23

    // ── Donee: discover & favourites (#24–#28) ────────────────
    'donee/search_fras'       => 'donee/search_fras.php',       // #24
    'donee/view_fra'          => 'donee/view_fra.php',          // #25
    'donee/save_favourite'    => 'donee/save_favourite.php',    // #26
    'donee/search_favourites' => 'donee/search_favourites.php', // #27
    'donee/view_favourites'   => 'donee/view_favourites.php',   // #28

    // ── Donee: donation history (#31–#32) ─────────────────────
    'donee/search_donations' => 'donee/search_donations.php', // #31
    'donee/view_donation'    => 'donee/view_donation.php',    // #32

    // ── Platform Manager: categories (#33–#37) ────────────────
    'platform/create_category'   => 'platform/create_category.php',   // #33
    'platform/view_category'     => 'platform/view_category.php',     // #34
    'platform/update_category'   => 'platform/update_category.php',   // #35
    'platform/suspend_category'  => 'platform/suspend_category.php',  // #36
    'platform/search_categories' => 'platform/search_categories.php', // #37

    // ── Platform Manager: reports (#40–#42) ───────────────────
    'platform/daily_report'   => 'platform/daily_report.php',   // #40
    'platform/weekly_report'  => 'platform/weekly_report.php',  // #41
    'platform/monthly_report' => 'platform/monthly_report.php', // #42
];

$key = $seg(1) . '/' . $seg(2);

if (isset($routes[$key])) {
    require __DIR__ . '/api/' . $routes[$key];
    exit;
}

header('Content-Type: application/json');
http_response_code(404);
echo json_encode(['ok' => false, 'error' => 'Not found.']);
