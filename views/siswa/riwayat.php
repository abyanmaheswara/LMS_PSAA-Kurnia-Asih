<?php
// File: views/siswa/riwayat.php
include __DIR__ . '/../partials/header.php';

// Proteksi
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
  header('Location: ' . base_url('dashboard.php'));
  exit();
}

// Ambil data hafalan user ini
try {
  $stmt = $pdo->prepare("SELECT * FROM hafalan WHERE user_id = ? ORDER BY created_at DESC");
  $stmt->execute([$_SESSION['user_id']]);
  $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  $history = [];
}
?>

<div class="mx-auto max-w-4xl space-y-8">

  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Hafalan</h2>
      <p class="mt-2 text-sm font-medium text-slate-500">Jejak setoran hafalanmu yang tercatat di sistem.</p>
    </div>
    <a href="<?php echo base_url('dashboard.php'); ?>"
      class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800">
      &larr; Kembali ke Dashboard
    </a>
  </div>

  <div class="relative pl-4 sm:pl-8 border-l-2 border-slate-200 space-y-8 py-4">

    <?php if (empty($history)): ?>
      <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center ml-4">
        <div class="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">⏳</div>
        <h3 class="font-bold text-slate-800">Belum ada riwayat</h3>
        <p class="text-slate-500 text-sm mt-1">Kamu belum pernah menyetorkan hafalan apapun.</p>
        <a href="<?php echo base_url('views/hafalan/setor.php'); ?>"
          class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200">Setor
          Sekarang</a>
      </div>
    <?php else: ?>

      <?php foreach ($history as $item): ?>
        <?php
        // Tentukan Warna Status
        if ($item['status'] == 'Diterima') {
          $badge = 'bg-emerald-100 text-emerald-700 border-emerald-200';
          $icon = '✅';
          $border = 'border-emerald-500'; // Garis pinggir timeline
        } elseif ($item['status'] == 'Perlu Perbaikan') {
          $badge = 'bg-rose-100 text-rose-700 border-rose-200';
          $icon = '⚠️';
          $border = 'border-rose-500';
        } else {
          $badge = 'bg-amber-100 text-amber-700 border-amber-200';
          $icon = '⏳';
          $border = 'border-slate-300';
        }
        ?>

        <div class="relative ml-4">
          <div
            class="absolute -left-[45px] sm:-left-[61px] mt-6 h-5 w-5 rounded-full border-4 bg-white <?php echo $border; ?>">
          </div>

          <div
            class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 hover:shadow-md transition-shadow duration-300">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
              <div>
                <h3 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($item['judul_hafalan']); ?></h3>
                <span class="text-xs font-medium text-slate-400">
                  Disetor pada: <?php echo date('d M Y, H:i', strtotime($item['created_at'])); ?>
                </span>
              </div>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border <?php echo $badge; ?>">
                <span class="mr-1.5"><?php echo $icon; ?></span> <?php echo $item['status']; ?>
              </span>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-600 italic border border-slate-100 mb-4 line-clamp-3">
              "<?php echo htmlspecialchars(substr($item['isi_hafalan'], 0, 150)) . '...'; ?>"
            </div>

            <?php if (!empty($item['feedback'])): ?>
              <div class="bg-indigo-50/50 rounded-xl p-4 border border-indigo-100">
                <div class="flex items-center gap-2 mb-1">
                  <svg class="h-4 w-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd" />
                  </svg>
                  <span class="text-xs font-bold text-indigo-600 uppercase">Catatan Ustadz:</span>
                </div>
                <p class="text-sm text-indigo-900 font-medium">
                  <?php echo htmlspecialchars($item['feedback']); ?>
                </p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>

    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>