<?php

// Cek apakah ada DATABASE_URL dari Railway
$databaseUrl = getenv('DATABASE_URL');

if ($databaseUrl) {
    // Mode Railway (Production)
    $parsed = parse_url($databaseUrl);
    $host = $parsed['host'];
    $port = $parsed['port'];
    $dbname = ltrim($parsed['path'], '/');
    $username = $parsed['user'];
    $password = $parsed['pass'];
} else {
    // Mode Lokal (Development)
    $host = 'localhost';
    $port = '5432';
    $dbname = 'tugas_php_session_3';
    $username = 'postgres';
    $password = 'postgres';
}

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
