<?php
// File: config/database.php

// Ambil kredensial dari Environment Variables (untuk hosting di Render)
// getenv() akan mengambil nilai dari variabel lingkungan.
// Jika variabel tidak ada (misal, saat dijalankan di XAMPP), ia akan menggunakan nilai default.
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'lms_psaa_kurnia';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}

// Fungsi helper untuk navigasi
function base_url($path = '') {
    // Ganti 'lms_panti' jika nama folder proyek Anda berbeda
    $base = sprintf(
        "%s://%s/%s",
        isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
        $_SERVER['SERVER_NAME'],
        'LMS_PSAA-Kurnia-Asih' 
    );
    return $base . '/' . ltrim($path, '/');
}

// Mulai session di semua halaman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
