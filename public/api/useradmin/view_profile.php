<?php
/**
 * BOUNDARY: View User Profile  |  Route: GET /api/useradmin/view_profile?id=
 * Role: admin  |  Story: #2
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('admin');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewUserProfileController();
try { ok($c->viewUserProfile($_GET['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
