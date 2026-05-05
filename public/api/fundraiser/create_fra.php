<?php
/**
 * BOUNDARY: Create FRA  |  Route: POST /api/fundraiser/create_fra
 * Role: fundraiser  |  Story: #13
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

// Form validation (boundary responsibility)
$b = body();
if (empty($b['title']))       err('Title is required.');
if (empty($b['category_id'])) err('Category is required.');
if (empty($b['goal']) || (float)$b['goal'] <= 0) err('Goal must be greater than zero.');

$c = new CreateFRAController();
try { ok($c->createFRA($s['id'], $b['title'], $b['description'] ?? '', $b['category_id'], (float)$b['goal'], $b['end_date'] ?? '')->toArray(), 201); }
catch (Exception $e) { err($e->getMessage()); }
