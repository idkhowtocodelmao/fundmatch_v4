<?php
/**
 * BOUNDARY: View Closed FRA  |  Route: GET /api/fundraiser/view_closed_fra?id=
 * Role: fundraiser  |  Story: #23
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewClosedFRAController();
try { ok($c->viewClosedFRA($_GET['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
