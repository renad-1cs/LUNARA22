
<?php
$host = '127.0.0.1';
$port = 3307;
$database = 'lunara_store';
$username = 'root';
$dbPassword = '';

function db()
{
    global $host, $port, $database, $username, $dbPassword;

    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

    return new PDO($dsn, $username, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function categories()
{
    return ['Bracelets', 'Rings', 'Earrings', 'Necklaces', 'Accessories'];
}
