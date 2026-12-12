<?php
declare(strict_types=1);

session_start();

$configPath = __DIR__ . '/../config/database.local.php';
$config = file_exists($configPath)
    ? require $configPath
    : require __DIR__ . '/../config/database.example.php';

function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['host'], $config['port'], $config['name']);
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419);
        exit('Invalid request token. Please return and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!current_user()) { header('Location: login.php'); exit; }
}
function require_role(string $role): void {
    require_login();
    if ((current_user()['role'] ?? '') !== $role) {
        http_response_code(403); exit('Access denied.');
    }
}
function page_header(string $title): void {
    $user = current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | EduTrack</title><link rel="stylesheet" href="assets/style.css">';
    echo '</head><body><header><a class="brand" href="index.php">EduTrack</a><nav>';
    if ($user) {
        echo '<a href="dashboard.php">Dashboard</a><a href="portfolio.php">Portfolio</a>';
        echo '<a href="assessments.php">Assessments</a>';
        if ($user['role'] === 'admin') echo '<a href="admin.php">Admin</a>';
        echo '<a href="logout.php">Sign out</a>';
    } else {
        echo '<a href="login.php">Sign in</a><a href="register.php">Register</a>';
    }
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
}
function page_footer(): void { echo '</main><footer>EduTrack · DEQ3093 SCM prototype</footer></body></html>'; }
