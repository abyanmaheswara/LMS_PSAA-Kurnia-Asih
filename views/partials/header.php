<?php
// File: views/partials/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/database.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurnia Asih Learning Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <?php
    if (isset($_SESSION['role'], $_SESSION['tingkat_id']) && $_SESSION['role'] === 'siswa' && (int) $_SESSION['tingkat_id'] === 1) {
        echo '<link rel="stylesheet" href="' . base_url('assets/css/dasar_theme.css') . '">';
    }
    ?>
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800">

    <header class="bg-slate-900 text-white shadow-xl sticky top-0 z-50 transition-all duration-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-24 items-center justify-between">

                <div class="flex-shrink-0">
                    <a href="<?php echo base_url(); ?>" class="flex items-center gap-4 group">

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-900/50 group-hover:scale-105 group-hover:bg-indigo-500 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>

                        <div class="flex flex-col">
                            <h1
                                class="text-xl font-bold tracking-wide leading-none text-white group-hover:text-indigo-200 transition-colors">
                                KURNIA ASIH Learning Management System
                            </h1>
                            <span class="text-xs text-slate-400 font-medium tracking-wide mt-1">
                                Learning Center
                            </span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-6">

                    <nav class="hidden md:flex items-center">
                        <a href="<?php echo base_url('dashboard.php'); ?>"
                            class="<?php echo $current_page == 'dashboard.php' ? 'text-white font-bold' : 'text-slate-300 hover:text-white'; ?> px-3 py-2 text-sm transition-colors">
                            Beranda
                        </a>
                    </nav>

                    <div class="hidden md:block h-6 w-px bg-slate-700"></div>

                    <div class="flex items-center gap-5">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="flex items-center gap-4">

                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-bold text-white uppercase tracking-wider">
                                        <?php echo $_SESSION['role'] ?? 'GUEST'; ?>
                                    </p>
                                </div>

                                <div
                                    class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white shadow-lg ring-2 ring-slate-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>

                                <a href="<?php echo base_url('controllers/auth_controller.php?action=logout'); ?>"
                                    class="group p-2 rounded-full hover:bg-red-500/10 transition-colors" title="Keluar">
                                    <svg class="w-6 h-6 text-slate-400 group-hover:text-red-400 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo base_url('views/login.php'); ?>"
                                class="text-slate-300 hover:text-white font-medium px-4">
                                Masuk
                            </a>
                            <a href="<?php echo base_url('views/register.php'); ?>"
                                class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg shadow-indigo-900/20 transition-all hover:-translate-y-0.5">
                                Daftar
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <main class="flex-grow mx-auto max-w-7xl px-4 py-10 lg:px-8 w-full">