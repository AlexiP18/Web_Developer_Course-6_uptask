<?php

$dbHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost';
$dbUser = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root';
$dbPass = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '';
$dbName = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'appsalon';

$db = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

if (!$db) {
    echo "Error: No se pudo conectar a MySQL.";
    echo "errno de depuración: " . mysqli_connect_errno();
    echo "error de depuración: " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($db, 'utf8mb4');
