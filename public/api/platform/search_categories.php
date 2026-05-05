<?php
/**
 * BOUNDARY: Search Categories  |  Route: GET /api/platform/search_categories
 * Role: any authenticated  |  Story: #37
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireLogin();

$c = new SearchCategoryController();
ok($c->searchCategories($_GET['search'] ?? '', $_GET['status'] ?? ''));
