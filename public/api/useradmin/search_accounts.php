<?php
/**
 * BOUNDARY: Search User Accounts  |  Route: GET /api/useradmin/search_accounts
 * Role: admin  |  Story: #10
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('admin');

$c = new SearchUserAccountsController();
$users = $c->searchUserAccounts($_GET['search'] ?? '', $_GET['role'] ?? '', $_GET['status'] ?? '');
ok(array_map(fn($u) => $u->toArray(), $users), 200, ['summary' => $c->getSummary()]);
