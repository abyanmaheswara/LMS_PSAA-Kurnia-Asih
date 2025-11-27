<?php
// File: views/admin/manage_users.php
include __DIR__ . '/../partials/header.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  echo "<script>window.location.href='" . base_url('dashboard.php') . "';</script>";
  exit();
}

// 2. Ambil Data Users
try {
  // Left Join supaya admin (yang tidak punya tingkat_id) tetap muncul
  $stmt = $pdo->query(
    "SELECT u.id, u.nama_lengkap, u.username, u.role, u.created_at, tp.nama_tingkat
         FROM users u
         LEFT JOIN tingkat_pendidikan tp ON u.tingkat_id = tp.id
         ORDER BY u.role ASC, u.nama_lengkap ASC"
  );
  $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  $users = [];
  $error_info = $e->getMessage();
}
?>

<div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6 sm:p-10">

  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-8">
    <div>
      <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Kelola Pengguna
      </h2>
      <p class="mt-2 text-sm font-medium text-slate-500">
        Daftar semua siswa dan admin yang terdaftar.
      </p>
    </div>
  </div>

  <?php if (isset($_SESSION['success_message'])): ?>
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 flex items-center gap-3">
      <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
      </svg>
      <p class="text-sm font-bold text-emerald-800">
        <?php echo $_SESSION['success_message'];
        unset($_SESSION['success_message']); ?></p>
    </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="mb-6 rounded-2xl bg-red-50 border border-red-100 p-4 flex items-center gap-3">
      <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
      <p class="text-sm font-bold text-red-800">
        <?php echo $_SESSION['error_message'];
        unset($_SESSION['error_message']); ?></p>
    </div>
  <?php endif; ?>

  <div class="overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-indigo-50/80 text-indigo-900">
          <tr>
            <th scope="col" class="py-4 pl-6 pr-3 text-left text-xs font-bold uppercase tracking-wider">Nama Lengkap
            </th>
            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Role</th>
            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Tingkat</th>
            <th scope="col" class="px-3 py-4 text-left text-xs font-bold uppercase tracking-wider">Terdaftar</th>
            <th scope="col" class="relative py-4 pl-3 pr-6 text-right text-xs font-bold uppercase tracking-wider">Aksi
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
          <?php foreach ($users as $user): ?>
            <tr class="group hover:bg-indigo-50/30 transition-colors duration-200">

              <td class="whitespace-nowrap py-4 pl-6 pr-3">
                <div class="flex items-center gap-3">
                  <div
                    class="h-9 w-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-xs">
                    <?php echo substr($user['nama_lengkap'], 0, 1); ?>
                  </div>
                  <div>
                    <div class="font-bold text-slate-800 text-sm group-hover:text-indigo-700 transition-colors">
                      <?php echo htmlspecialchars($user['nama_lengkap']); ?>
                    </div>
                    <div class="text-xs text-slate-500">@<?php echo htmlspecialchars($user['username']); ?></div>
                  </div>
                </div>
              </td>

              <td class="whitespace-nowrap px-3 py-4 text-sm">
                <?php if ($user['role'] === 'admin'): ?>
                  <span
                    class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                    Admin
                  </span>
                <?php else: ?>
                  <span
                    class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                    Siswa
                  </span>
                <?php endif; ?>
              </td>

              <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                <?php echo $user['nama_tingkat'] ? htmlspecialchars($user['nama_tingkat']) : '<span class="text-slate-300">-</span>'; ?>
              </td>

              <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 text-xs">
                <?php echo date('d M Y', strtotime($user['created_at'])); ?>
              </td>

              <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                <?php if ($user['id'] != $_SESSION['user_id']): // Jangan tampilkan tombol hapus di akun sendiri ?>
                  <a href="<?php echo base_url('controllers/user_controller.php?action=delete&id=' . $user['id']); ?>"
                    class="p-2 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 transition-colors border border-red-100 inline-block"
                    onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna <?php echo htmlspecialchars($user['nama_lengkap']); ?>? Data hafalan mereka juga akan terhapus.');"
                    title="Hapus Pengguna">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>