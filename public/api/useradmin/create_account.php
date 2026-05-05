<?php
/**
 * BOUNDARY: Create User Account  |  Route: POST /api/useradmin/create_account
 * Role: admin  |  Story: #6
 */
require_once __DIR__ . '/../bootstrap.php';
if ($method !== 'POST') err('Method not allowed.', 405);
$s = requireRole('admin');

// Form validation (boundary responsibility)
$b = body();
if (empty($b['name']))     err('Name is required.');
if (empty($b['email']))    err('Email is required.');
if (!filter_var($b['email'], FILTER_VALIDATE_EMAIL)) err('Invalid email format.');
if (empty($b['password'])) err('Password is required.');
if (strlen($b['password']) < 6) err('Password must be at least 6 characters.');
if (empty($b['role']))     err('Role is required.');
if (!in_array($b['role'], ['admin', 'fundraiser', 'donee', 'platform'])) err('Invalid role.');

$c = new CreateUserAccountController();
try { ok($c->createUserAccount($b['name'], $b['email'], $b['password'], $b['role'])->toArray(), 201); }
catch (Exception $e) { err($e->getMessage()); }
