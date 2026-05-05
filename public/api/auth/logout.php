<?php
/**
 * BOUNDARY: Logout  |  Route: POST /api/auth/logout
 * Role: Any authenticated user  |  Stories: #12 #19 #30 #39
 * No controller or entity needed – session teardown is a boundary concern.
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireLogin();
session_destroy();
ok(['message' => 'Logged out.']);
