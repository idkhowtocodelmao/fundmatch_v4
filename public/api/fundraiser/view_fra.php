<?php
/**
 * BOUNDARY: View FRA  |  Route: GET /api/fundraiser/view_fra?id=
 * Role: fundraiser  |  Story: #14
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewFRAController();
try { ok($c->viewFRA($_GET['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage(), 404); }
