<?php
// File: index.php

// Memuat file konfigurasi dan memulai session
require_once __DIR__ . '/config/database.php';

// Cek apakah pengguna sudah login atau belum
if (isset($_SESSION['user_id'])) {
    // Jika sudah login, arahkan ke dashboard
    header('Location: ' . base_url('dashboard.php'));
    exit();
} else {
    // Jika belum login, arahkan ke halaman login
    header('Location: ' . base_url('views/login.php'));
    exit();
}
