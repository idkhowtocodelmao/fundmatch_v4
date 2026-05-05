<?php
/**
 * BOUNDARY: Suspend FRA  |  Route: POST /api/fundraiser/suspend_fra
 * Role: fundraiser  |  Story: #16
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$b = body();
if (empty($b['id'])) err('ID is required.');

$c = new SuspendFRAController();
try { ok($c->suspendFRA($s['id'], $b['id'])->toArray()); }
catch (Exception $e) { err($e->getMessage()); }
