
<?php
header('Content-Type: text/plain');

$host = getenv('DB_HOST');
$database = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

if (!$host || !$database || !$user || !$password) {
    exit("Configuration missing. Check Render Environment Variables.");
}

try {
    $dsn = "pgsql:host=$host;dbname=$database;sslmode=require";

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10
    ]);

    echo "SUCCESS: Neon PostgreSQL connected!";
} catch (PDOException $e) {
    http_response_code(500);
    echo "Connection failed. Please check server configuration.";
}
