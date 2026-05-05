<?php
/**
 * BOUNDARY: Update User Account  |  Route: POST /api/useradmin/update_account
 * Role: admin (any field) or self (name/email/password)  |  Story: #8
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireLogin();

$b = body();
if (empty($b['id'])) err('ID is required.');
if ($s['role'] !== 'admin' && $s['id'] !== $b['id']) err('Access denied.', 403);
if (isset($b['email']) && !filter_var($b['email'], FILTER_VALIDATE_EMAIL)) err('Invalid email format.');
if (isset($b['password']) && strlen($b['password']) < 6) err('Password must be at least 6 characters.');
if (isset($b['role']) && !in_array($b['role'], ['admin', 'fundraiser', 'donee', 'platform'])) err('Invalid role.');

$role = ($s['role'] === 'admin') ? ($b['role'] ?? '') : '';

$c = new UpdateUserAccountController();
try { ok($c->updateUserAccount($b['id'], $b['name'] ?? '', $b['email'] ?? '', $b['password'] ?? '', $role)->toArray()); }
catch (Exception $e) { err($e->getMessage()); }
