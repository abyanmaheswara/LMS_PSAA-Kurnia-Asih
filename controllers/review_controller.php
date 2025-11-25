<?php
// File: controllers/review_controller.php

require_once __DIR__ . '/../config/database.php';

// Proteksi: Pastikan user adalah admin dan sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Akses ditolak.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Pastikan ada aksi yang diminta
if (!isset($_GET['action'])) {
    header('Location: ' . base_url('views/admin/review_hafalan.php'));
    exit();
}

$action = $_GET['action'];

switch ($action) {
    case 'update_status':
        handle_status_update();
        break;
    default:
        header('Location: ' . base_url('views/admin/review_hafalan.php'));
        exit();
}

function handle_status_update() {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . base_url('views/admin/review_hafalan.php'));
        exit();
    }

    $hafalan_id = $_POST['hafalan_id'];
    $status = $_POST['status'];
    $feedback = trim($_POST['feedback']);

    // Validasi input
    if (empty($hafalan_id) || !in_array($status, ['Diterima', 'Perlu Perbaikan'])) {
        $_SESSION['error_message'] = "Input tidak valid.";
        header('Location: ' . base_url('views/admin/review_hafalan.php'));
        exit();
    }

    try {
        $stmt = $pdo->prepare("UPDATE hafalan SET status = ?, feedback = ? WHERE id = ?");
        $stmt->execute([$status, $feedback, $hafalan_id]);
        
        $_SESSION['success_message'] = "Status hafalan berhasil diperbarui.";
        header('Location: ' . base_url('views/admin/review_hafalan.php'));
        exit();

    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header('Location: ' . base_url('views/admin/review_hafalan.php'));
        exit();
    }
}
