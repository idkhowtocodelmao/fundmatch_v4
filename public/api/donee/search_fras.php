<?php
/**
 * BOUNDARY: Search FRAs (Donee)  |  Route: GET /api/donee/search_fras
 * Role: donee  |  Story: #24
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('donee');

$c = new SearchDoneeFRAController();
ok($c->searchFRAs($_GET['search'] ?? '', $_GET['category_id'] ?? ''));
