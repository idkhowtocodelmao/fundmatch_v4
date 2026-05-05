<?php
/**
 * BOUNDARY: Suspend Category  |  Route: POST /api/platform/suspend_category
 * Role: platform  |  Story: #36
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('platform');

$b = body();
if (empty($b['id'])) err('ID is required.');

$c = new SuspendCategoryController();
try { ok($c->suspendCategory($b['id'])); }
catch (Exception $e) { err($e->getMessage(), 404); }
