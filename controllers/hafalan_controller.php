<?php
// File: controllers/hafalan_controller.php

require_once __DIR__ . '/../config/database.php';

// Pastikan ada aksi yang diminta
if (!isset($_GET['action'])) {
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Proteksi: Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('login.php'));
    exit();
}

$action = $_GET['action'];

switch ($action) {
    case 'submit':
        handle_submission();
        break;
    // Bisa ditambahkan case lain nanti, misal: 'delete', 'update'
    default:
        header('Location: ' . base_url('dashboard.php'));
        exit();
}

function handle_submission() {
    global $pdo;

    // Hanya siswa yang bisa submit
    if ($_SESSION['role'] !== 'siswa') {
        $_SESSION['error_message'] = "Hanya siswa yang dapat menyetor hafalan.";
        header('Location: ' . base_url('dashboard.php'));
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . base_url('views/hafalan/setor.php'));
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $judul_hafalan = trim($_POST['judul_hafalan']);
    $isi_hafalan = trim($_POST['isi_hafalan']);

    // Validasi sederhana
    if (empty($judul_hafalan) || empty($isi_hafalan)) {
        $_SESSION['error_message'] = "Judul dan isi hafalan tidak boleh kosong.";
        header('Location: ' . base_url('views/hafalan/setor.php'));
        exit();
    }

    // Masukkan ke database
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO hafalan (user_id, judul_hafalan, isi_hafalan, status) VALUES (?, ?, ?, 'Menunggu')"
        );
        $stmt->execute([$user_id, $judul_hafalan, $isi_hafalan]);
        
        $_SESSION['success_message'] = "Hafalan berhasil dikirim! Pengurus akan segera meninjaunya.";
        header('Location: ' . base_url('views/hafalan/setor.php'));
        exit();

    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Terjadi kesalahan pada database. Silakan coba lagi.";
        // Untuk debugging: error_log($e->getMessage());
        header('Location: ' . base_url('views/hafalan/setor.php'));
        exit();
    }
}
