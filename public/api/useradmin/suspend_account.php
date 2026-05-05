<?php
/**
 * BOUNDARY: Suspend User Account  |  Route: POST /api/useradmin/suspend_account
 * Role: admin  |  Story: #9
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('admin');

$b = body();
if (empty($b['id'])) err('ID is required.');

$c = new SuspendUserAccountController();
try { ok($c->suspendUserAccount($b['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
