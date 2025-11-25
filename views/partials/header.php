<?php
// File: views/partials/header.php
require_once __DIR__ . '/../../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Panti Asuhan</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <?php
    // Muat tema khusus jika pengguna adalah siswa tingkat dasar
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'siswa' && isset($_SESSION['tingkat_id']) && $_SESSION['tingkat_id'] == 1) {
        echo '<link rel="stylesheet" href="' . base_url('assets/css/dasar_theme.css') . '">';
    }
    ?>
</head>
<body>

<header class="main-header">
    <a href="<?php echo base_url(); ?>" class="logo">LMS Panti</a>
    <nav class="main-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo base_url('dashboard.php'); ?>">Dashboard</a>
            <a href="<?php echo base_url('controllers/auth_controller.php?action=logout'); ?>">Logout</a>
        <?php else: ?>
            <a href="<?php echo base_url('views/login.php'); ?>">Login</a>
            <a href="<?php echo base_url('views/register.php'); ?>">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <!-- Konten utama akan dimuat di sini -->
