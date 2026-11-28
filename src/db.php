<?php

$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'food_delivery';
$user = getenv('DB_USER') ?: 'food_user';
$password = getenv('DB_PASS') ?: 'food_password';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {

    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        $options
    );

} catch (PDOException $e) {

    die(
        "Database connection error: " .
        $e->getMessage()
    );

}