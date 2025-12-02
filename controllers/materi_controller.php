<?php
// File: controllers/materi_controller.php

require_once __DIR__ . '/../config/database.php';

// Proteksi: Pastikan user adalah admin dan sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Akses ditolak.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Pastikan ada aksi yang diminta
if (!isset($_GET['action'])) {
    header('Location: ' . base_url('views/admin/manage_materi.php'));
    exit();
}

$action = $_GET['action'];

switch ($action) {
    case 'add':
        handle_add();
        break;
    case 'update':
        handle_update();
        break;
    case 'delete':
        handle_delete();
        break;
    case 'get_subjects_by_tingkat': // New action
        get_subjects_by_tingkat();
        break;
    default:
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
}

function handle_add() {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . base_url('views/admin/form_materi.php'));
        exit();
    }

    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $tipe_konten = $_POST['tipe_konten'];
    $mapel_id = $_POST['mapel_id'];

    if (empty($judul) || empty($konten) || empty($tipe_konten) || empty($mapel_id)) {
        $_SESSION['error_message'] = "Semua field wajib diisi.";
        header('Location: ' . base_url('views/admin/form_materi.php'));
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO materi (judul, konten, tipe_konten, mapel_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$judul, $konten, $tipe_konten, $mapel_id]);
        
        $_SESSION['success_message'] = "Materi baru berhasil ditambahkan.";
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header('Location: ' . base_url('views/admin/form_materi.php'));
        exit();
    }
}

function handle_update() {
    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_GET['id'])) {
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    }

    $materi_id = $_GET['id'];
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $tipe_konten = $_POST['tipe_konten'];
    $mapel_id = $_POST['mapel_id'];

    if (empty($judul) || empty($konten) || empty($tipe_konten) || empty($mapel_id)) {
        $_SESSION['error_message'] = "Semua field wajib diisi.";
        header('Location: ' . base_url('views/admin/form_materi.php?id=' . $materi_id));
        exit();
    }

    try {
        $stmt = $pdo->prepare("UPDATE materi SET judul = ?, konten = ?, tipe_konten = ?, mapel_id = ? WHERE id = ?");
        $stmt->execute([$judul, $konten, $tipe_konten, $mapel_id, $materi_id]);
        
        $_SESSION['success_message'] = "Materi berhasil diperbarui.";
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header('Location: ' . base_url('views/admin/form_materi.php?id=' . $materi_id));
        exit();
    }
}

function handle_delete() {
    global $pdo;

    if (!isset($_GET['id'])) {
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    }

    $materi_id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM materi WHERE id = ?");
        $stmt->execute([$materi_id]);
        
        $_SESSION['success_message'] = "Materi berhasil dihapus.";
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    }
}

// New function to fetch subjects by tingkat_pendidikan_id
function get_subjects_by_tingkat() {
    global $pdo;

    // Set header to return JSON
    header('Content-Type: application/json');

    if (!isset($_GET['tingkat_id']) || !is_numeric($_GET['tingkat_id'])) {
        echo json_encode(['error' => 'Invalid or missing tingkat_id']);
        exit();
    }

    $tingkat_id = $_GET['tingkat_id'];

    try {
        // Prepare and execute the query to get subjects for the given tingkat_id
        $stmt = $pdo->prepare("SELECT id, nama_mapel FROM mata_pelajaran WHERE tingkat_pendidikan_id = ? ORDER BY nama_mapel");
        $stmt->execute([$tingkat_id]);
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($subjects);
        exit();
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        exit();
    }
}
