<?php
/**
 * BOUNDARY: Search Donations  |  Route: GET /api/donee/search_donations
 * Role: donee  |  Story: #31
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('donee');

$c = new SearchDonationsController();
ok($c->searchDonations($s['id'], $_GET['search'] ?? '', $_GET['category'] ?? '', $_GET['status'] ?? '', $_GET['from'] ?? '', $_GET['to'] ?? ''));
