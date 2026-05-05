<?php
/**
 * BOUNDARY: Suspend User Profile  |  Route: POST /api/useradmin/suspend_profile
 * Role: admin  |  Story: #4
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('admin');

$b = body();
if (empty($b['id'])) err('ID is required.');

$c = new SuspendUserProfileController();
try { ok($c->suspendUserProfile($b['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
