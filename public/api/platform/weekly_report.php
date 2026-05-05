<?php
/**
 * BOUNDARY: Weekly Report  |  Route: GET /api/platform/weekly_report
 * Role: platform, admin  |  Story: #41
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

$c = new WeeklyReportController();
ok($c->generate($_GET['week_start'] ?? ''));
