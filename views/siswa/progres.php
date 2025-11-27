<?php
// File: views/siswa/progres.php
include __DIR__ . '/../partials/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
  header('Location: ' . base_url('dashboard.php'));
  exit();
}

// === HITUNG STATISTIK ===
try {
  // 1. Total Hafalan Dikirim
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM hafalan WHERE user_id = ?");
  $stmt->execute([$_SESSION['user_id']]);
  $total_submit = $stmt->fetchColumn();

  // 2. Total Hafalan Diterima (Sukses)
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM hafalan WHERE user_id = ? AND status = 'Diterima'");
  $stmt->execute([$_SESSION['user_id']]);
  $total_approved = $stmt->fetchColumn();

  // 3. Total Menunggu
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM hafalan WHERE user_id = ? AND status = 'Menunggu'");
  $stmt->execute([$_SESSION['user_id']]);
  $total_pending = $stmt->fetchColumn();

} catch (PDOException $e) {
  $total_submit = 0;
  $total_approved = 0;
  $total_pending = 0;
}

// === LOGIKA GAMIFICATION (BADGES) ===
$badges = [
  ['name' => 'Pemula Bismillah', 'min' => 1, 'desc' => 'Menyetorkan hafalan pertama.', 'icon' => '🌱'],
  ['name' => 'Santri Rajin', 'min' => 5, 'desc' => 'Telah menyelesaikan 5 hafalan.', 'icon' => '📚'],
  ['name' => 'Pejuang Quran', 'min' => 10, 'desc' => 'Konsisten dengan 10 hafalan diterima.', 'icon' => '🔥'],
  ['name' => 'Hafiz Muda', 'min' => 20, 'desc' => 'Pencapaian luar biasa! 20 hafalan.', 'icon' => '👑'],
];
?>

<div class="space-y-8">

  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Progres Saya</h2>
      <p class="mt-2 text-sm font-medium text-slate-500">Pantau statistik dan koleksi pencapaianmu.</p>
    </div>
    <a href="<?php echo base_url('dashboard.php'); ?>"
      class="inline-flex items-center text-sm font-bold text-indigo-600 hover:text-indigo-800">
      &larr; Kembali ke Dashboard
    </a>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
    <div class="bg-gradient-to-br from-indigo-500 to-violet-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-200">
      <p class="text-indigo-100 text-sm font-medium mb-1">Total Hafalan Diterima</p>
      <h3 class="text-4xl font-extrabold"><?php echo $total_approved; ?></h3>
      <div class="mt-4 text-xs bg-white/20 inline-block px-2 py-1 rounded-lg">
        Targetmu selanjutnya: <?php echo ($total_approved < 5) ? 5 : (($total_approved < 10) ? 10 : 20); ?>
      </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
      <p class="text-slate-500 text-sm font-medium mb-1">Total Dikirim</p>
      <h3 class="text-3xl font-bold text-slate-800"><?php echo $total_submit; ?></h3>
      <p class="text-xs text-slate-400 mt-2">Usaha tidak akan mengkhianati hasil.</p>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
      <p class="text-slate-500 text-sm font-medium mb-1">Menunggu Review</p>
      <h3 class="text-3xl font-bold text-amber-500"><?php echo $total_pending; ?></h3>
      <p class="text-xs text-slate-400 mt-2">Sedang diperiksa ustadz.</p>
    </div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
      <h3 class="text-lg font-bold text-slate-800">Pencapaian & Badges</h3>
      <p class="text-sm text-slate-500">Kumpulkan semua badge dengan rajin menyetor hafalan.</p>
    </div>

    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($badges as $badge): ?>
        <?php
        $is_unlocked = $total_approved >= $badge['min'];
        $opacity = $is_unlocked ? 'opacity-100' : 'opacity-40 grayscale';
        $bg_color = $is_unlocked ? 'bg-yellow-50 border-yellow-200' : 'bg-slate-50 border-slate-100';
        ?>
        <div
          class="flex flex-col items-center text-center p-4 rounded-2xl border <?php echo $bg_color; ?> <?php echo $opacity; ?> transition-all">
          <div class="text-4xl mb-3"><?php echo $badge['icon']; ?></div>
          <h4 class="font-bold text-slate-800 text-sm"><?php echo $badge['name']; ?></h4>
          <p class="text-xs text-slate-500 mt-1"><?php echo $badge['desc']; ?></p>

          <?php if ($is_unlocked): ?>
            <span
              class="mt-3 px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase tracking-wider">Tercapai</span>
          <?php else: ?>
            <span
              class="mt-3 px-2 py-0.5 bg-slate-200 text-slate-500 text-[10px] font-bold rounded-full uppercase tracking-wider">Terkunci
              (<?php echo $badge['min']; ?>)</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>