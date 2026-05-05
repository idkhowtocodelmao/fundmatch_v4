<?php
declare(strict_types=1);

/**
 * bootstrap.php — Shared setup for every boundary file.
 * Starts output buffering, connects DB, starts session, defines helpers.
 */

ob_start();

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../autoload.php';

// ── Database connection ───────────────────────────────────────────────────
try {
    $db = Database::getInstance();
    // Inject DB into all entities here – the only place DB is wired up.
    UserAdmin::setDatabase($db);
    Fundraiser::setDatabase($db);
    Donee::setDatabase($db);
    PlatformManagement::setDatabase($db);
} catch (PDOException $e) {
    ob_end_clean();
    http_response_code(503);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'Database unavailable: ' . $e->getMessage()]);
    exit;
}

session_set_cookie_params(['samesite' => 'Lax', 'path' => '/']);
session_start();

// ── Default response headers ──────────────────────────────────────────────
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(204);
    exit;
}

// ── Boundary helper functions ─────────────────────────────────────────────

function ok($data = null, int $code = 200, array $extra = []): void
{
    ob_end_clean();
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(array_merge(['ok' => true, 'data' => $data], $extra));
    exit;
}

function err(string $msg, int $code = 400): void
{
    ob_end_clean();
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

function body(): array
{
    $raw = file_get_contents('php://input');
    return $raw ? (json_decode($raw, true) ?? []) : [];
}

function requireLogin(): array
{
    if (empty($_SESSION['user_id'])) err('Authentication required.', 401);
    return ['id' => $_SESSION['user_id'], 'role' => $_SESSION['user_role']];
}

function requireRole(string ...$roles): array
{
    $s = requireLogin();
    if (!in_array($s['role'], $roles)) err('Access denied.', 403);
    return $s;
}

$method = $_SERVER['REQUEST_METHOD'];
