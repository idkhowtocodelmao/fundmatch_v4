<?php
/**
 * BOUNDARY: Search Closed FRAs  |  Route: GET /api/fundraiser/search_closed_fras
 * Role: fundraiser  |  Story: #22
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$c = new SearchClosedFRAController();
ok(array_map(fn($f) => $f->toArray(), $c->searchClosedFRAs($s['id'], $_GET['search'] ?? '', $_GET['category_id'] ?? '')));
