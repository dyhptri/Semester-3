<?php

// -------------------------------
// Fungsi untuk membaca file .env
// -------------------------------
function loadEnv($file)
{
    $env = [];

    if (!file_exists($file)) {
        die("File .env tidak ditemukan: " . $file);
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // Abaikan komentar dan baris kosong
        if (strpos($line, '#') === 0 || empty($line)) continue;

        // Pisahkan KEY=VALUE
        list($key, $value) = explode('=', $line, 2);

        $env[trim($key)] = trim($value);
    }

    return $env;
}


// -------------------------------
// Load file .env
// -------------------------------
$envFile = __DIR__ . '/../.env';
$env     = loadEnv($envFile);


// -------------------------------
// Ambil konfigurasi database
// -------------------------------
$host     = $env['DB_HOST'];
$port     = $env['DB_PORT'];
$dbname   = $env['DB_NAME'];
$user     = $env['DB_USER'];
$password = $env['DB_PASSWORD'];


// -------------------------------
// Buat koneksi PDO ke PostgreSQL
// -------------------------------
try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $user,
        $password
    );

    // Mode error exception biar mudah debug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
