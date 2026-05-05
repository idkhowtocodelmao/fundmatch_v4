<?php
/**
 * BOUNDARY: Create Category  |  Route: POST /api/platform/create_category
 * Role: platform  |  Story: #33
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

// Form validation (boundary responsibility)
$b = body();
if (empty($b['name'])) err('Category name is required.');

$c = new CreateCategoryController();
try { ok($c->createCategory($b['name'], $b['description'] ?? ''), 201); }
catch (Exception $e) { err($e->getMessage()); }
