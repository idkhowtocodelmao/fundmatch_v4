<?php
/**
 * BOUNDARY: Current Session  |  Route: GET /api/auth/me
 * Re-hydrates the logged-in user on page refresh.
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireLogin();

$c = new ViewUserProfileController();
try { ok($c->viewUserProfile($s['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
