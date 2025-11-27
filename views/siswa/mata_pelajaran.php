<?php
// File: views/siswa/mata_pelajaran.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}

$tingkat_id = $_SESSION['tingkat_id'];

// 2. Ambil Data Mapel
try {
    // Kita hitung juga ada berapa materi di setiap mapel (Opsional, biar keren)
    $stmt = $pdo->prepare(
        "SELECT mp.id, mp.nama_pelajaran,
                (SELECT COUNT(*) FROM materi m WHERE m.mapel_id = mp.id) as total_materi
         FROM mata_pelajaran mp
         WHERE mp.tingkat_id = ?
         ORDER BY mp.nama_pelajaran ASC"
    );
    $stmt->execute([$tingkat_id]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $subjects = [];
    $error_info = $e->getMessage();
}

// Array warna untuk variasi kartu biar tidak bosan
$colors = [
    ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'icon_bg' => 'bg-blue-100', 'border' => 'border-blue-200'],
    ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'icon_bg' => 'bg-purple-100', 'border' => 'border-purple-200'],
    ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'icon_bg' => 'bg-emerald-100', 'border' => 'border-emerald-200'],
    ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'icon_bg' => 'bg-orange-100', 'border' => 'border-orange-200'],
    ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'icon_bg' => 'bg-rose-100', 'border' => 'border-rose-200'],
    ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'icon_bg' => 'bg-indigo-100', 'border' => 'border-indigo-200'],
];
?>

<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mata Pelajaran</h2>
            <p class="mt-2 text-sm font-medium text-slate-500">Pilih topik yang ingin kamu pelajari hari ini.</p>
        </div>

        <a href="<?php echo base_url('dashboard.php'); ?>"
           class="inline-flex items-center justify-center px-4 py-2 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 hover:text-indigo-600 transition-all shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Dashboard
        </a>
    </div>

    <?php if (isset($error_info)): ?>
        <div class="rounded-2xl bg-red-50 p-4 border border-red-100 text-red-700">
            <strong>Ups!</strong> Gagal memuat data: <?php echo htmlspecialchars($error_info); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($subjects)): ?>
        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm text-center">
            <div class="h-24 w-24 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Belum ada Mata Pelajaran</h3>
            <p class="text-slate-500 mt-2">Admin belum menambahkan mata pelajaran untuk tingkat kelasmu.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
                $i = 0;
                foreach ($subjects as $subject):
                // Pilih warna secara berurutan (looping array colors)
                $theme = $colors[$i % count($colors)];
                $i++;
            ?>
                <a href="<?php echo base_url('views/siswa/materi_list.php?mapel_id=' . $subject['id']); ?>"
                   class="group relative flex flex-col justify-between p-6 bg-white rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/50 hover:shadow-xl hover:shadow-indigo-500/10 hover:-translate-y-1 transition-all duration-300">

                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="h-14 w-14 rounded-2xl <?php echo $theme['icon_bg']; ?> <?php echo $theme['text']; ?> flex items-center justify-center transition-transform group-hover:scale-110 duration-300">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>

                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                <?php echo $subject['total_materi']; ?> Materi
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                            <?php echo htmlspecialchars($subject['nama_pelajaran']); ?>
                        </h3>
                        <p class="mt-1 text-sm text-slate-400">
                            Klik untuk mulai belajar topik ini.
                        </p>
                    </div>

                    <div class="mt-6 flex items-center text-sm font-bold <?php echo $theme['text']; ?>">
                        Mulai Belajar
                        <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>