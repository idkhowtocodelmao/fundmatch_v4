<?php
/**
 * BOUNDARY: Save Favourite  |  Route: POST /api/donee/save_favourite
 * Role: donee  |  Story: #26
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('donee');

$b = body();
if (empty($b['id'])) err('Campaign ID is required.');

$c = new SaveFavouriteController();
try { $c->saveFavourite($s['id'], $b['id']); ok(['saved' => true]); }
catch (Exception $e) { err($e->getMessage(), 404); }
