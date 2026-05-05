<?php
/**
 * BOUNDARY: Track FRA Views  |  Route: GET /api/fundraiser/track_views
 * Role: fundraiser  |  Story: #20
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$c = new TrackViewsController();
ok($c->getViewStats($s['id']));
