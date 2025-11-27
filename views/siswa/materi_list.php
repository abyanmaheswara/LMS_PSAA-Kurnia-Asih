<?php
// File: views/siswa/materi_list.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}

// 2. Validasi ID Mapel
if (!isset($_GET['mapel_id']) || !is_numeric($_GET['mapel_id'])) {
    $_SESSION['error_message'] = "Mata pelajaran tidak valid.";
    echo "<script>window.location.href='" . base_url('views/siswa/mata_pelajaran.php') . "';</script>";
    exit();
}

$mapel_id = $_GET['mapel_id'];

// 3. Ambil Data
try {
    // Ambil detail Mapel
    $stmt_mapel = $pdo->prepare("SELECT nama_pelajaran FROM mata_pelajaran WHERE id = ? AND tingkat_id = ?");
    $stmt_mapel->execute([$mapel_id, $_SESSION['tingkat_id']]);
    $mapel = $stmt_mapel->fetch(PDO::FETCH_ASSOC);

    if (!$mapel) {
        $_SESSION['error_message'] = "Mata pelajaran tidak ditemukan.";
        echo "<script>window.location.href='" . base_url('views/siswa/mata_pelajaran.php') . "';</script>";
        exit();
    }

    // Ambil daftar Materi
    $stmt_materi = $pdo->prepare("SELECT id, judul, tipe_konten FROM materi WHERE mapel_id = ? ORDER BY id ASC");
    $stmt_materi->execute([$mapel_id]);
    $materials = $stmt_materi->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $materials = [];
    $error_info = $e->getMessage();
}
?>

<div class="mx-auto max-w-4xl space-y-8">

    <div class="border-b border-slate-200 pb-6">
        <a href="<?php echo base_url('views/siswa/mata_pelajaran.php'); ?>"
            class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors mb-4">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Mata Pelajaran
        </a>

        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                    <?php echo htmlspecialchars($mapel['nama_pelajaran']); ?>
                </h2>
                <p class="text-sm text-slate-500">
                    <?php echo count($materials); ?> Materi Tersedia
                </p>
            </div>
        </div>
    </div>

    <?php if (isset($error_info)): ?>
        <div class="rounded-2xl bg-red-50 p-4 border border-red-100 text-red-700 font-medium">
            Gagal memuat materi: <?php echo htmlspecialchars($error_info); ?>
        </div>
    <?php endif; ?>

    <div class="space-y-4">
        <?php if (empty($materials)): ?>
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-50 mb-4">
                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Materi Belum Tersedia</h3>
                <p class="text-slate-500 mt-1">Belum ada modul yang diunggah untuk pelajaran ini.</p>
            </div>
        <?php else: ?>

            <?php foreach ($materials as $index => $material): ?>
                <?php
                // Tentukan Icon & Warna berdasarkan Tipe
                $is_video = ($material['tipe_konten'] == 'video');
                $icon_bg = $is_video ? 'bg-rose-100 text-rose-600' : 'bg-blue-100 text-blue-600';
                $icon_svg = $is_video
                    ? '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>'
                    : '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>';
                $border_color = $is_video ? 'hover:border-rose-300' : 'hover:border-blue-300';
                ?>

                <a href="<?php echo base_url('views/siswa/materi_detail.php?id=' . $material['id']); ?>"
                    class="group relative flex items-center gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 <?php echo $border_color; ?>">

                    <span
                        class="absolute left-0 top-0 bottom-0 w-1.5 rounded-l-2xl <?php echo $is_video ? 'bg-rose-500' : 'bg-blue-500'; ?>"></span>

                    <div class="flex-shrink-0 h-12 w-12 rounded-xl <?php echo $icon_bg; ?> flex items-center justify-center">
                        <?php echo $icon_svg; ?>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wide mb-0.5">
                            Materi <?php echo $index + 1; ?> &bull; <?php echo ucfirst($material['tipe_konten']); ?>
                        </p>
                        <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-600 transition-colors truncate">
                            <?php echo htmlspecialchars($material['judul']); ?>
                        </h3>
                    </div>

                    <div class="pr-2 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all">
                        <svg class="w-6 h-6 text-slate-400 group-hover:text-indigo-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>