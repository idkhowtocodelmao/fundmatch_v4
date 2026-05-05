<?php
/**
 * BOUNDARY: Daily Report  |  Route: GET /api/platform/daily_report
 * Role: platform, admin  |  Story: #40
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

$c = new DailyReportController();
ok($c->generate($_GET['date'] ?? ''));
