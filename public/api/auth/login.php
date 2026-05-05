<?php
/**
 * BOUNDARY: Login  |  Route: POST /api/auth/login
 * Role: Any (unauthenticated)  |  Stories: #11 #18 #29 #38
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);

// Form validation (boundary responsibility)
$b = body();
if (empty($b['email']))    err('Email is required.');
if (empty($b['password'])) err('Password is required.');

$c = new LoginController();
try {
    $user = $c->login($b['email'], $b['password']);
    $_SESSION['user_id']   = $user->id;
    $_SESSION['user_role'] = $user->role;
    ok($user->toArray());
} catch (Exception $e) { err($e->getMessage(), 401); }
