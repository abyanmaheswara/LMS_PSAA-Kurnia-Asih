<?php
// File: views/hafalan/setor.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    $_SESSION['error_message'] = "Anda tidak memiliki akses ke halaman ini.";
    echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
    exit();
}
?>

<div class="mx-auto max-w-3xl">

    <a href="<?php echo base_url('dashboard.php'); ?>" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors mb-6">
        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Kembali ke Dashboard
    </a>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 sm:p-10 relative overflow-hidden">

        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full blur-xl opacity-50"></div>

        <div class="relative mb-8 pb-6 border-b border-slate-100">
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Setor Hafalan Baru</h2>
            <p class="mt-2 text-slate-500">
                Tuliskan surat, doa, atau hadits yang telah kamu hafal untuk diperiksa oleh Ustadz/Ustadzah.
            </p>
        </div>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-100 p-4 flex items-center gap-3">
                <svg class="h-5 w-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-sm font-bold text-red-800"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="mb-6 rounded-2xl bg-green-50 border border-green-100 p-4 flex items-center gap-3">
                <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-sm font-bold text-green-800"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></p>
            </div>
        <?php endif; ?>

        <form action="<?php echo base_url('controllers/hafalan_controller.php?action=submit'); ?>" method="POST" class="space-y-6">

            <div>
                <label for="judul_hafalan" class="block text-sm font-bold text-slate-700 mb-2">Judul Hafalan</label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" /></svg>
                    </div>
                    <input type="text" id="judul_hafalan" name="judul_hafalan" required
                        class="block w-full rounded-xl border-slate-300 pl-10 py-3 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm transition-all placeholder-slate-400"
                        placeholder="Contoh: Surat An-Nas Ayat 1-6">
                </div>
            </div>

            <div>
                <label for="isi_hafalan" class="block text-sm font-bold text-slate-700 mb-2">Isi Hafalan (Teks)</label>

                <div class="relative rounded-xl shadow-sm">
                     <textarea id="isi_hafalan" name="isi_hafalan" rows="10" required
                        class="block w-full rounded-xl border-slate-300 bg-slate-50 p-4 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm font-medium transition-all placeholder-slate-400"
                        placeholder="Tuliskan hafalanmu di sini (Bisa Arab, Latin, atau Terjemahan)..."></textarea>

                    <div class="absolute bottom-3 right-3 pointer-events-none">
                        <svg class="h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    *Pastikan tulisanmu benar sebelum dikirim.
                </p>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="group w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-200 text-sm font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:scale-[1.01] hover:shadow-indigo-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                    <span class="mr-2">Kirim Setoran</span>
                    <svg class="h-5 w-5 transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  
                    </svg>
                </button>
            </div>

        </form>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>