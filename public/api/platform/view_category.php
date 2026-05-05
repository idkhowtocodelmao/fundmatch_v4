<?php
/**
 * BOUNDARY: View Category  |  Route: GET /api/platform/view_category?id=
 * Role: platform  |  Story: #34
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewCategoryController();
try { ok($c->viewCategory($_GET['id'])); }
catch (Exception $e) { err($e->getMessage(), 404); }
