<?php
/**
 * BOUNDARY: Update FRA  |  Route: POST /api/fundraiser/update_fra
 * Role: fundraiser  |  Story: #15
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('fundraiser');

$b = body();
if (empty($b['id'])) err('ID is required.');
if (isset($b['goal']) && (float)$b['goal'] <= 0) err('Goal must be greater than zero.');

$id = $b['id'];
unset($b['id']);

$c = new UpdateFRAController();
try { ok($c->updateFRA($s['id'], $id, $b)->toArray()); }
catch (Exception $e) { err($e->getMessage()); }
