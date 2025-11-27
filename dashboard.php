<?php
// File: dashboard.php
include __DIR__ . '/views/partials/header.php';

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='" . base_url('views/login.php') . "';</script>";
    exit();
}

// 2. Siapkan Data User
$nama_lengkap = $_SESSION['nama_lengkap'];
$role = $_SESSION['role'];
$tingkat_id = $_SESSION['tingkat_id'] ?? null;
$nama_tingkat = '-';

// Ambil nama tingkat jika siswa
if ($role === 'siswa' && $tingkat_id) {
    $stmt = $pdo->prepare("SELECT nama_tingkat FROM tingkat_pendidikan WHERE id = ?");
    $stmt->execute([$tingkat_id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res) $nama_tingkat = $res['nama_tingkat'];
}

// 3. Konfigurasi Menu (Array) agar kodingan HTML lebih bersih
$menus = [];

if ($role === 'admin') {
    $menus = [
        [
            'title' => 'Kelola Materi',
            'desc'  => 'Upload dan atur materi pelajaran.',
            'url'   => base_url('views/admin/manage_materi.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />',
            'color' => 'bg-blue-500'
        ],
        [
            'title' => 'Kelola Pengguna',
            'desc'  => 'Data siswa dan akun admin.',
            'url'   =>  base_url('views/admin/manage_users.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />',
            'color' => 'bg-indigo-500'
        ],
        [
            'title' => 'Review Hafalan',
            'desc'  => 'Periksa setoran hafalan siswa.',
            'url'   => base_url('views/admin/review_hafalan.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
            'color' => 'bg-emerald-500'
        ],
        [
            'title' => 'Laporan',
            'desc'  => 'Statistik dan progres belajar.',
            'url'   => base_url('views/admin/laporan.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />',
            'color' => 'bg-orange-500'
        ],
    ];
} else {
    // Menu SISWA
    $menus = [
        [
            'title' => 'Mata Pelajaran',
            'desc'  => 'Akses materi belajar kamu.',
            'url'   => base_url('views/siswa/mata_pelajaran.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />',
            'color' => 'bg-indigo-500'
        ],
        [
            'title' => 'Setor Hafalan',
            'desc'  => 'Rekam atau upload hafalanmu.',
            'url'   => base_url('views/hafalan/setor.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />',
            'color' => 'bg-rose-500'
        ],
        [
            'title' => 'Riwayat',
            'desc'  => 'Lihat status hafalan sebelumnya.',
            'url'   => base_url('views/siswa/riwayat.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
            'color' => 'bg-amber-500'
        ],
        [
            'title' => 'Progres Saya',
            'desc'  => 'Pantau grafik perkembanganmu.',
            'url'   => base_url('views/siswa/progres.php'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />',
            'color' => 'bg-cyan-500'
        ],
    ];
}
?>

<div class="space-y-8">

    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-600 to-violet-700 px-6 py-10 shadow-xl sm:px-10 sm:py-12">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute bottom-0 right-20 h-32 w-32 rounded-full bg-white/10 blur-xl"></div>

        <div class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 class="text-3xl font-extrabold text-white tracking-tight">
                    Selamat Datang, <?php echo htmlspecialchars(strtok($nama_lengkap, ' ')); ?>! 👋
                </h2>
                <p class="mt-2 text-indigo-100 text-lg">
                    Semoga hari ini penuh berkah dan ilmu yang bermanfaat.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <span class="inline-flex items-center rounded-full bg-white/20 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm border border-white/20">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <?php echo ucfirst($role); ?>
                    </span>

                    <?php if ($role === 'siswa'): ?>
                        <span class="inline-flex items-center rounded-full bg-white/20 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm border border-white/20">
                            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                            <?php echo htmlspecialchars($nama_tingkat); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="hidden md:block text-right">
                <p class="text-sm font-medium text-indigo-200 uppercase tracking-wider">HARI INI</p>
                <p class="text-2xl font-bold text-white"><?php echo date('d F Y'); ?></p>
            </div>
        </div>
    </div>

    <?php if ($role === 'siswa'): ?>
        <?php
            $pesan = "";
            $bg_class = "bg-blue-50 border-blue-200 text-blue-800"; // default

            switch ($tingkat_id) {
                case 1: // Dasar (SD)
                    $pesan = "🎈 Ayo belajar sambil bermain! Selesaikan tugasmu hari ini.";
                    $bg_class = "bg-yellow-50 border-yellow-200 text-yellow-800";
                    break;
                case 2: // Menengah (SMP)
                    $pesan = "🚀 Terus semangat! Tantangan baru akan membuatmu lebih pintar.";
                    $bg_class = "bg-sky-50 border-sky-200 text-sky-800";
                    break;
                case 3: // Lanjut (SMA/SMK)
                    $pesan = "💡 Fokus pada tujuanmu. Masa depan cerah menanti di depan.";
                    $bg_class = "bg-indigo-50 border-indigo-200 text-indigo-800";
                    break;
            }
        ?>
        <?php if($pesan): ?>
            <div class="flex items-center gap-3 rounded-xl border <?php echo $bg_class; ?> px-5 py-4 shadow-sm">
                <svg class="h-6 w-6 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="font-medium"><?php echo $pesan; ?></p>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div>
        <h3 class="mb-5 text-xl font-bold text-slate-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
            Menu Utama
        </h3>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($menus as $menu): ?>
                <a href="<?php echo $menu['url']; ?>"
                   class="group relative flex flex-col justify-between overflow-hidden rounded-2xl bg-white p-6 shadow-md shadow-slate-200 transition-all hover:-translate-y-1 hover:shadow-xl border border-slate-100">

                    <div class="<?php echo $menu['color']; ?> w-12 h-12 rounded-xl flex items-center justify-center text-white shadow-lg mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <?php echo $menu['icon']; ?>
                        </svg>
                    </div>

                    <div>
                        <h4 class="text-lg font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                            <?php echo $menu['title']; ?>
                        </h4>
                        <p class="mt-1 text-sm text-slate-500 leading-relaxed">
                            <?php echo $menu['desc']; ?>
                        </p>
                    </div>

                    <div class="absolute bottom-4 right-4 opacity-0 transform translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">
                         <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php include __DIR__ . '/views/partials/footer.php'; ?>