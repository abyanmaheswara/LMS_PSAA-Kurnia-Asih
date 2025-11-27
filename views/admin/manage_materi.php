<?php
// File: views/admin/manage_materi.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}

// 2. Ambil Data
try {
    $stmt = $pdo->query(
        "SELECT m.id, m.judul, m.tipe_konten, mp.nama_pelajaran, tp.nama_tingkat
         FROM materi m
         JOIN mata_pelajaran mp ON m.mapel_id = mp.id
         JOIN tingkat_pendidikan tp ON mp.tingkat_id = tp.id
         ORDER BY tp.id ASC, mp.nama_pelajaran ASC, m.judul ASC"
    );
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $materials = [];
    $error_info = $e->getMessage();
}
?>

<div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 sm:p-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-8">
    <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Kelola Materi
            </h2>
            <p class="mt-2 text-sm font-medium text-slate-500">
                Atur semua konten pembelajaran di sini.
            </p>
        </div>

        <div>
            <a href="<?php echo base_url('views/admin/form_materi.php'); ?>"
                class="group relative inline-flex items-center gap-2 justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition-all hover:scale-105 hover:shadow-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-5 w-5 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Materi
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div
            class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <p class="text-sm font-bold text-emerald-800">
                <?php echo $_SESSION['success_message'];
                unset($_SESSION['success_message']); ?></p>
        </div>
    <?php endif; ?>

    <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-indigo-50/80 text-indigo-900">
                    <tr>
                        <th scope="col" class="py-4 pl-6 pr-3 text-left text-xs font-bold uppercase tracking-wider">
                            Judul Materi</th>
                        <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Mata
                            Pelajaran</th>
                        <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Tipe</th>
                        <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Tingkat
                        </th>
                        <th scope="col"
                            class="relative py-4 pl-3 pr-6 text-right text-xs font-bold uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <?php if (empty($materials)): ?>
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div
                                    class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-indigo-50 mb-4">
                                    <svg class="h-10 w-10 text-indigo-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900">Belum ada materi</h3>
                                <p class="mt-1 text-slate-500 text-sm">Data materi akan muncul di sini.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($materials as $material): ?>
                            <tr class="group hover:bg-indigo-50/30 transition-colors duration-200">

                                <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                    <div class="font-bold text-slate-800 text-sm group-hover:text-indigo-700 transition-colors">
                                        <?php echo htmlspecialchars($material['judul']); ?>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-slate-600">
                                    <?php echo htmlspecialchars($material['nama_pelajaran']); ?>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    <?php
                                    $tipe = strtolower($material['tipe_konten']);
                                    // Warna badge lebih vibrant
                                    if ($tipe === 'video') {
                                        $badgeClass = 'bg-blue-100 text-blue-700 border border-blue-200';
                                        $icon = '<svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>';
                                    } else {
                                        $badgeClass = 'bg-orange-100 text-orange-700 border border-orange-200';
                                        $icon = '<svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>';
                                    }
                                    ?>
                                    <span
                                        class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold <?php echo $badgeClass; ?>">
                                        <?php echo $icon . ucfirst($tipe); ?>
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                    <span
                                        class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 border border-slate-200">
                                        <?php echo htmlspecialchars($material['nama_tingkat']); ?>
                                    </span>
                                </td>

                                <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?php echo base_url('views/admin/form_materi.php?id=' . $material['id']); ?>"
                                            class="p-2 rounded-full bg-indigo-50 text-indigo-600 hover:bg-indigo-100 hover:text-indigo-700 transition-colors border border-indigo-100"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>

                                        <a href="<?php echo base_url('controllers/materi_controller.php?action=delete&id=' . $material['id']); ?>"
                                            class="p-2 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 transition-colors border border-red-100"
                                            onclick="return confirm('Yakin hapus?');" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>