<?php
/**
 * BOUNDARY: Monthly Report  |  Route: GET /api/platform/monthly_report
 * Role: platform, admin  |  Story: #42
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('platform', 'admin');

$c = new MonthlyReportController();
ok($c->generate($_GET['year_month'] ?? ''));
