<?php
/**
 * BOUNDARY: Track FRA Shortlists  |  Route: GET /api/fundraiser/track_shortlists
 * Role: fundraiser  |  Story: #21
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$c = new TrackShortlistsController();
ok($c->getShortlistStats($s['id']));
