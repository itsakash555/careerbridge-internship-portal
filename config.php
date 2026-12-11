
<?php


define('DB_HOST', 'sql306.infinityfree.com');
define('DB_NAME', 'if0_40148538_project');
define('DB_USER', 'if0_40148538');
define('DB_PASS', '1Z8YEcEfGinul');


define('BASE_URL', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): PDO {
    static $pdo;

    if (!$pdo) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    return $pdo;
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function go($url) {
    header('Location: ' . $url);
    exit;
}
