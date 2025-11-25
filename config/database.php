<?php
// File: config/database.php

$host = 'localhost';
$dbname = 'lms_panti';
$user = 'root'; // Sesuaikan dengan username database Anda
$pass = '';     // Sesuaikan dengan password database Anda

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
        'lms_panti' 
    );
    return $base . '/' . ltrim($path, '/');
}

// Mulai session di semua halaman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
