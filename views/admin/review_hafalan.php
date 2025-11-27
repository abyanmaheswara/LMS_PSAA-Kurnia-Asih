<?php
// File: views/admin/review_hafalan.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}

// 2. Ambil Data
try {
    $stmt = $pdo->query(
        "SELECT h.id, h.judul_hafalan, h.isi_hafalan, h.status, h.feedback, h.created_at, u.nama_lengkap
         FROM hafalan h
         JOIN users u ON h.user_id = u.id
         ORDER BY (h.status = 'Menunggu') DESC, h.created_at DESC"
    );
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $submissions = [];
    $error_info = $e->getMessage();
}
?>

<div class="mx-auto max-w-4xl space-y-8">

    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            Tinjau Hafalan
        </h2>
        <p class="mt-2 text-sm font-medium text-slate-500">
            Periksa setoran hafalan siswa dan berikan umpan balik.
        </p>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4 flex items-center gap-3 animate-pulse">
            <svg class="h-6 w-6 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <p class="text-sm font-bold text-emerald-800"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></p>
        </div>
    <?php endif; ?>

    <?php if (isset($error_info)): ?>
        <div class="rounded-2xl bg-red-50 border border-red-100 p-4 text-red-800 font-medium">
            Error: <?php echo htmlspecialchars($error_info); ?>
        </div>
    <?php endif; ?>

    <div class="space-y-6">
        <?php if (empty($submissions)): ?>
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-12 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-slate-50 mb-4">
                    <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Tidak ada setoran</h3>
                <p class="text-slate-500">Belum ada siswa yang menyetorkan hafalan baru.</p>
            </div>
        <?php else: ?>

            <?php foreach ($submissions as $sub): ?>
                <?php
                    // Tentukan Warna Status
                    $statusColor = '';
                    $statusIcon = '';
                    $cardBorder = 'border-slate-200'; // Default border

                    if ($sub['status'] == 'Menunggu') {
                        $statusColor = 'bg-amber-100 text-amber-700 border-amber-200';
                        $statusIcon = '<svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                        $cardBorder = 'border-amber-200 ring-2 ring-amber-50'; // Highlight kalau menunggu
                    } elseif ($sub['status'] == 'Diterima') {
                        $statusColor = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                        $statusIcon = '<svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                    } else { // Perlu Perbaikan
                        $statusColor = 'bg-rose-100 text-rose-700 border-rose-200';
                        $statusIcon = '<svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
                    }
                ?>

                <div class="bg-white rounded-3xl shadow-md border <?php echo $cardBorder; ?> overflow-hidden transition-all hover:shadow-lg">

                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-sm">
                                <?php echo substr($sub['nama_lengkap'], 0, 1); ?>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">
                                    <?php echo htmlspecialchars($sub['nama_lengkap']); ?>
                                </h4>
                                <p class="text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <?php echo date('d M Y, H:i', strtotime($sub['created_at'])); ?>
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold <?php echo $statusColor; ?>">
                            <?php echo $statusIcon . htmlspecialchars($sub['status']); ?>
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="mb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Judul Hafalan</span>
                            <h3 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($sub['judul_hafalan']); ?></h3>
                        </div>

                        <div class="relative mt-4 rounded-xl bg-slate-50 border border-slate-200 p-5">
                            <svg class="absolute top-4 left-4 h-6 w-6 text-slate-200 transform -scale-x-100" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z" /></svg>

                            <p class="relative z-10 whitespace-pre-line text-slate-700 leading-relaxed font-medium pl-2">
                                <?php echo htmlspecialchars($sub['isi_hafalan']); ?>
                            </p>
                        </div>

                        <?php if ($sub['feedback']): ?>
                            <div class="mt-4 rounded-xl bg-indigo-50 border border-indigo-100 p-4">
                                <h5 class="text-xs font-bold text-indigo-500 uppercase tracking-wide mb-1">Feedback Guru:</h5>
                                <p class="text-sm text-indigo-900"><?php echo nl2br(htmlspecialchars($sub['feedback'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($sub['status'] == 'Menunggu'): ?>
                        <div class="bg-amber-50/50 px-6 py-5 border-t border-amber-100">
                            <form action="<?php echo base_url('controllers/review_controller.php?action=update_status'); ?>" method="POST">
                                <input type="hidden" name="hafalan_id" value="<?php echo $sub['id']; ?>">

                                <div class="mb-4">
                                    <label for="feedback-<?php echo $sub['id']; ?>" class="block text-sm font-bold text-slate-700 mb-2">Berikan Feedback / Koreksi:</label>
                                    <textarea name="feedback" id="feedback-<?php echo $sub['id']; ?>" rows="2"
                                        class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        placeholder="Tulis catatan untuk siswa (opsional)..."></textarea>
                                </div>

                                <div class="flex gap-3">
                                    <button type="submit" name="status" value="Diterima"
                                        class="flex-1 inline-flex justify-center items-center px-4 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all">
                                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        Terima Hafalan
                                    </button>

                                    <button type="submit" name="status" value="Perlu Perbaikan"
                                        class="flex-1 inline-flex justify-center items-center px-4 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all">
                                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        Perlu Perbaikan
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>