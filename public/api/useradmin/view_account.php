<?php
/**
 * BOUNDARY: View User Account  |  Route: GET /api/useradmin/view_account?id=
 * Role: admin  |  Story: #7
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('admin');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewUserAccountController();
try { ok($c->viewUserAccount($_GET['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
