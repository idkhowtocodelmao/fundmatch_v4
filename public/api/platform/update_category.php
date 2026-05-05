<?php
/**
 * BOUNDARY: Update Category  |  Route: POST /api/platform/update_category
 * Role: platform  |  Story: #35
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

$b = body();
if (empty($b['id'])) err('ID is required.');

$c = new UpdateCategoryController();
try { ok($c->updateCategory($b['id'], $b['name'] ?? '', $b['description'] ?? '')); }
catch (Exception $e) { err($e->getMessage()); }
