<?php
/**
 * BOUNDARY: Search FRAs  |  Route: GET /api/fundraiser/search_fras
 * Role: fundraiser  |  Story: #17
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$c = new SearchFRAController();
ok(array_map(fn($f) => $f->toArray(), $c->searchFRAs($s['id'], $_GET['search'] ?? '', $_GET['status'] ?? '', $_GET['category_id'] ?? '')));
