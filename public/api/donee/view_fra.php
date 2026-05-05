<?php
/**
 * BOUNDARY: View FRA (Donee)  |  Route: GET /api/donee/view_fra?id=
 * Role: donee  |  Story: #25
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('donee');

if (empty($_GET['id'])) err('ID is required.');

$c = new ViewDoneeFRAController();
try { ok($c->viewFRA($_GET['id'])); }
catch (Exception $e) { err($e->getMessage(), 404); }
