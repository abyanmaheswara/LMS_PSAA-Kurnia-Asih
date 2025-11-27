<?php
// File: controllers/user_controller.php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: ../views/login.php');
  exit();
}

$action = $_GET['action'] ?? '';

if ($action === 'delete' && isset($_GET['id'])) {
  $id = $_GET['id'];

  // Mencegah admin menghapus dirinya sendiri
  if ($id == $_SESSION['user_id']) {
    $_SESSION['error_message'] = "Anda tidak dapat menghapus akun Anda sendiri saat sedang login.";
    header('Location: ../views/admin/manage_users.php');
    exit();
  }

  try {
    // Hapus hafalan terkait user ini dulu (opsional, tergantung foreign key constraint di db)
    $stmt = $pdo->prepare("DELETE FROM hafalan WHERE user_id = ?");
    $stmt->execute([$id]);

    // Hapus user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['success_message'] = "Pengguna berhasil dihapus.";
  } catch (PDOException $e) {
    $_SESSION['error_message'] = "Gagal menghapus pengguna: " . $e->getMessage();
  }

  header('Location: ../views/admin/manage_users.php');
  exit();
}