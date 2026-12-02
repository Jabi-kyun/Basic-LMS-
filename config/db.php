<?php
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$getEnv = static function (string $name, bool $allowEmpty = false): ?string {
    $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name);
    return is_string($value) && ($allowEmpty || $value !== '') ? $value : null;
};

$mysqlUrl = $getEnv('MYSQL_PRIVATE_URL') ?? $getEnv('MYSQL_URL') ?? $getEnv('DATABASE_URL');
if ($mysqlUrl !== null) {
    $url = parse_url($mysqlUrl);
    if ($url === false || empty($url['host']) || empty($url['user']) || empty($url['path'])) {
        throw new RuntimeException('The MySQL connection URL is invalid.');
    }

    $host = $url['host'];
    $port = $url['port'] ?? 3306;
    $db = rawurldecode(ltrim($url['path'], '/'));
    $user = rawurldecode($url['user']);
    $pass = rawurldecode($url['pass'] ?? '');
} else {
    $host = $getEnv('DB_HOST') ?? $getEnv('MYSQLHOST') ?? $getEnv('MYSQL_HOST');
    $port = $getEnv('DB_PORT') ?? $getEnv('MYSQLPORT') ?? $getEnv('MYSQL_PORT') ?? '3306';
    $db = $getEnv('DB_NAME') ?? $getEnv('MYSQLDATABASE') ?? $getEnv('MYSQL_DATABASE');
    $user = $getEnv('DB_USER') ?? $getEnv('MYSQLUSER') ?? $getEnv('MYSQL_USER');
    $pass = $getEnv('DB_PASS', true) ?? $getEnv('MYSQLPASSWORD', true) ?? $getEnv('MYSQL_PASSWORD', true);
}

if ($host === null || $db === null || $user === null || $pass === null) {
    throw new RuntimeException('Database environment variables are not fully configured.');
}

$charset = 'utf8mb4'; 
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt',
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log($e->getMessage());
    die("A database error occurred. Please try again later.");
}