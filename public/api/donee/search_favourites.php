<?php
/**
 * BOUNDARY: Search Favourites  |  Route: GET /api/donee/search_favourites
 * Role: donee  |  Story: #27
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('donee');

$c = new SearchFavouritesController();
ok($c->searchFavourites($s['id'], $_GET['search'] ?? '', $_GET['category_id'] ?? ''));
