<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'u726604486_cardapio01');
define('DB_USER', 'u726604486_cardapio02');
define('DB_PASS', 'Eris@301'); // Recomendado rotacionar após o teste
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'GastroFlux OS');
define('APP_TIMEZONE', 'America/Fortaleza');
define('SESSION_NAME', 'GASTROFLUX_SID');
define('POLL_INTERVAL_MS', 4000);
define('MAX_UPLOAD_BYTES', 2097152); // 2 MB

date_default_timezone_set(APP_TIMEZONE);

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    if (!empty($_SERVER['HTTP_CF_VISITOR']) && str_contains((string)$_SERVER['HTTP_CF_VISITOR'], 'https')) {
        return true;
    }
    return isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443;
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = is_https_request();

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => true,
    ]);

    return $pdo;
}

function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(string $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function json_response(array $payload, int $status = 200): never
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_ok(array $data = [], int $status = 200): never
{
    json_response(array_merge([
        'ok' => true,
        'csrf_token' => csrf_token(),
    ], $data), $status);
}

function json_err(string $error, int $status = 400, array $extra = []): never
{
    json_response(array_merge([
        'ok' => false,
        'error' => $error,
        'csrf_token' => csrf_token(),
    ], $extra), $status);
}

function require_role(array $roles): void
{
    $user = $_SESSION['user'] ?? null;
    if (!is_array($user) || empty($user['perfil'])) {
        json_err('Não autenticado', 401);
    }
    if (!in_array((string)$user['perfil'], $roles, true)) {
        json_err('Acesso negado', 403);
    }
}

function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function base_url(): string
{
    $scheme = is_https_request() ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    return $scheme . '://' . $host . $script;
}
