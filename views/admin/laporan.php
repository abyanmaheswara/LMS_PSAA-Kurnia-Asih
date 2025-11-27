<?php
// File: views/admin/laporan.php
include __DIR__ . '/../partials/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
  exit();
}

// === QUERY DATA STATISTIK ===
try {
  // 1. Hitung Total Siswa
  $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'siswa'");
  $total_siswa = $stmt->fetchColumn();

  // 2. Hitung Total Materi
  $stmt = $pdo->query("SELECT COUNT(*) FROM materi");
  $total_materi = $stmt->fetchColumn();

  // 3. Hitung Hafalan Selesai (Diterima)
  $stmt = $pdo->query("SELECT COUNT(*) FROM hafalan WHERE status = 'Diterima'");
  $total_hafalan_sukses = $stmt->fetchColumn();

  // 4. Hitung Hafalan Menunggu
  $stmt = $pdo->query("SELECT COUNT(*) FROM hafalan WHERE status = 'Menunggu'");
  $total_hafalan_pending = $stmt->fetchColumn();

  // 5. Top 5 Siswa Terrajin (Berdasarkan jumlah hafalan Diterima)
  $stmt = $pdo->query("
        SELECT u.nama_lengkap, COUNT(h.id) as jumlah_setoran
        FROM users u
        JOIN hafalan h ON u.id = h.user_id
        WHERE h.status = 'Diterima'
        GROUP BY u.id
        ORDER BY jumlah_setoran DESC
        LIMIT 5
    ");
  $top_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>

<div class="space-y-8">

  <div>
    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Laporan & Statistik</h2>
    <p class="mt-2 text-sm text-slate-500">Ringkasan aktivitas belajar mengajar di LMS.</p>
  </div>

  <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

    <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
      <dt class="truncate text-sm font-medium text-slate-500">Total Siswa Aktif</dt>
      <dd class="mt-2 text-3xl font-bold tracking-tight text-slate-900"><?php echo $total_siswa; ?></dd>
      <div class="mt-2 flex items-center text-sm text-green-600">
        <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
            clip-rule="evenodd" />
        </svg>
        Terdaftar
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
      <dt class="truncate text-sm font-medium text-slate-500">Materi Pembelajaran</dt>
      <dd class="mt-2 text-3xl font-bold tracking-tight text-slate-900"><?php echo $total_materi; ?></dd>
      <div class="mt-2 flex items-center text-sm text-indigo-600">
        <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        Modul Tersedia
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
      <dt class="truncate text-sm font-medium text-slate-500">Hafalan Lulus</dt>
      <dd class="mt-2 text-3xl font-bold tracking-tight text-slate-900"><?php echo $total_hafalan_sukses; ?></dd>
      <div class="mt-2 flex items-center text-sm text-emerald-600">
        <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path
            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
        </svg>
        Disetujui
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
      <dt class="truncate text-sm font-medium text-slate-500">Perlu Review</dt>
      <dd class="mt-2 text-3xl font-bold tracking-tight text-slate-900"><?php echo $total_hafalan_pending; ?></dd>
      <div class="mt-2 flex items-center text-sm text-amber-600">
        <svg class="mr-1.5 h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Menunggu
      </div>
    </div>
  </div>

  <div class="bg-white rounded-3xl shadow-lg border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100">
      <h3 class="text-lg font-bold text-slate-900">🏆 Top 5 Siswa Terrajin</h3>
      <p class="text-sm text-slate-500">Siswa dengan jumlah hafalan diterima terbanyak.</p>
    </div>
    <div class="p-6">
      <?php if (empty($top_students)): ?>
        <p class="text-center text-slate-500 py-4">Belum ada data hafalan yang cukup.</p>
      <?php else: ?>
        <ul class="space-y-4">
          <?php foreach ($top_students as $index => $student): ?>
            <li class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
              <div class="flex items-center gap-4">
                <div
                  class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-600 text-white font-bold text-lg shadow-md shadow-indigo-200">
                  #<?php echo $index + 1; ?>
                </div>
                <div>
                  <p class="font-bold text-slate-900"><?php echo htmlspecialchars($student['nama_lengkap']); ?></p>
                  <p class="text-xs text-slate-500"><?php echo $student['jumlah_setoran']; ?> Hafalan Selesai</p>
                </div>
              </div>

              <?php if ($index === 0): ?>
                <span class="text-2xl">🥇</span>
              <?php elseif ($index === 1): ?>
                <span class="text-2xl">🥈</span>
              <?php elseif ($index === 2): ?>
                <span class="text-2xl">🥉</span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>