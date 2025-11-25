<?php
// File: controllers/auth_controller.php

// Sertakan file koneksi database di awal
require_once __DIR__ . '/../config/database.php';

// Pastikan ada aksi yang diminta
if (!isset($_GET['action'])) {
    header('Location: ' . base_url('index.php'));
    exit();
}

$action = $_GET['action'];

switch ($action) {
    case 'register':
        handle_register();
        break;
    case 'login':
        handle_login();
        break;
    case 'logout':
        handle_logout();
        break;
    default:
        header('Location: ' . base_url('index.php'));
        exit();
}

function handle_register() {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . base_url('views/register.php'));
        exit();
    }

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $tingkat_id = $_POST['tingkat_id'];
    $role = ($tingkat_id === 'admin') ? 'admin' : 'siswa';
    if ($role === 'admin') {
        $tingkat_id = null;
    }

    // Validasi sederhana
    if (empty($nama_lengkap) || empty($username) || empty($password) || ($role === 'siswa' && empty($tingkat_id))) {
        $_SESSION['error_message'] = "Semua field wajib diisi.";
        header('Location: ' . base_url('views/register.php'));
        exit();
    }

    // Cek apakah username sudah ada
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $_SESSION['error_message'] = "Username sudah digunakan. Silakan pilih yang lain.";
        header('Location: ' . base_url('views/register.php'));
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Masukkan ke database
    try {
        $stmt = $pdo->prepare("INSERT INTO users (nama_lengkap, username, password, role, tingkat_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama_lengkap, $username, $hashed_password, $role, $tingkat_id]);
        
        $_SESSION['success_message'] = "Registrasi berhasil! Silakan login.";
        header('Location: ' . base_url('views/login.php'));
        exit();

    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Terjadi kesalahan pada database: " . $e->getMessage();
        header('Location: ' . base_url('views/register.php'));
        exit();
    }
}

function handle_login() {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . base_url('views/login.php'));
        exit();
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error_message'] = "Username dan password wajib diisi.";
        header('Location: ' . base_url('views/login.php'));
        exit();
    }

    // Cari user berdasarkan username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifikasi user dan password
    if ($user && password_verify($password, $user['password'])) {
        // Login sukses, simpan data user di session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['tingkat_id'] = $user['tingkat_id'];

        header('Location: ' . base_url('dashboard.php'));
        exit();
    } else {
        // Login gagal
        $_SESSION['error_message'] = "Username atau password salah.";
        header('Location: ' . base_url('views/login.php'));
        exit();
    }
}

function handle_logout() {
    // Hapus semua data session
    session_unset();
    session_destroy();

    // Redirect ke halaman login
    header('Location: ' . base_url('views/login.php'));
    exit();
}
