<?php
/**
 * Application configuration & global helpers.
 */

declare(strict_types=1);

// --- Sessions -------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('AURELIA_SID');
    session_start();
}

// --- App constants -------------------------------------------
define('APP_NAME', 'Aurelia Hotels');
define('APP_TAGLINE', 'Curated stays for the considered traveller');
define('BASE_URL', rtrim(getenv('BASE_URL') ?: '', '/'));
define('JS_ASSET_VERSION', '1');

// --- Helpers --------------------------------------------------
function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function base_url(string $path = ''): string
{
    if (BASE_URL !== '') {
        return BASE_URL . '/' . ltrim($path, '/');
    }
    // Derive a working base URL from the request when not configured.
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    // Project lives under /public and /admin; expose assets accordingly.
    return '/' . ltrim($path, '/');
}

function asset_url(string $path): string
{
    // Front pages live in /public; admin pages live in /admin.
    // Determine depth from the executing script.
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $inAdmin = strpos($script, '/admin/') !== false;
    $base = $inAdmin ? '..' : '.';
    // Always go to project-relative assets from public/admin via /assets root.
    return '/assets/' . ltrim($path, '/');
}

function money(float $amount): string
{
    return '$' . number_format($amount, 0);
}

function gen_booking_code(): string
{
    return strtoupper(substr(bin2hex(random_bytes(5)), 0, 8)) . random_int(100, 999);
}

// --- Flash messages (toasts) ---------------------------------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// --- Old input (form repopulation) ---------------------------
function old(string $key, ?string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function save_old_input(array $data): void
{
    $_SESSION['old'] = $data;
}

function clear_old_input(): void
{
    unset($_SESSION['old']);
}

// --- HTTP request helpers ------------------------------------
function post(string $key, ?string $default = ''): ?string
{
    $v = $_POST[$key] ?? $default;
    return $v === '' ? null : $v;
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post(): bool
{
    return request_method() === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): bool
{
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/models.php';
