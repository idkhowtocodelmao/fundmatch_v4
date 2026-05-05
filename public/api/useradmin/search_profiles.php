<?php
/**
 * BOUNDARY: Search User Profiles  |  Route: GET /api/useradmin/search_profiles
 * Role: admin  |  Story: #5
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'GET') err('Method not allowed.', 405);
$s = requireRole('admin');

$c = new SearchUserProfilesController();
$users = $c->searchUserProfiles($_GET['search'] ?? '', $_GET['role'] ?? '', $_GET['status'] ?? '');
ok(array_map(fn($u) => $u->toArray(), $users), 200, ['summary' => $c->getSummary()]);
