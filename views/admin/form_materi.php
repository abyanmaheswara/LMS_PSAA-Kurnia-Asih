<?php
// File: views/admin/form_materi.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Logika untuk mode Edit vs Tambah Baru
$is_edit_mode = false;
$materi_id = null;
$materi = [
    'judul' => '',
    'konten' => '',
    'tipe_konten' => 'teks',
    'mapel_id' => ''
];

if (isset($_GET['id'])) {
    $is_edit_mode = true;
    $materi_id = $_GET['id'];
    
    $stmt = $pdo->prepare("SELECT * FROM materi WHERE id = ?");
    $stmt->execute([$materi_id]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$materi) {
        $_SESSION['error_message'] = "Materi tidak ditemukan.";
        header('Location: ' . base_url('views/admin/manage_materi.php'));
        exit();
    }
}

// Ambil semua mata pelajaran untuk dropdown
try {
    $stmt_mapel = $pdo->query(
        "SELECT mp.id, mp.nama_pelajaran, tp.nama_tingkat 
         FROM mata_pelajaran mp 
         JOIN tingkat_pendidikan tp ON mp.tingkat_id = tp.id
         ORDER BY tp.id, mp.nama_pelajaran"
    );
    $mapel_list = $stmt_mapel->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mapel_list = [];
}

$form_action = $is_edit_mode 
    ? base_url('controllers/materi_controller.php?action=update&id=' . $materi_id) 
    : base_url('controllers/materi_controller.php?action=add');
?>

<div class="container">
    <h2><?php echo $is_edit_mode ? 'Edit Materi' : 'Tambah Materi Baru'; ?></h2>
    <hr>

    <form action="<?php echo $form_action; ?>" method="POST" class="form-wrapper" style="max-width: 800px;">
        <div class="form-group">
            <label for="judul">Judul Materi</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($materi['judul']); ?>" required>
        </div>

        <div class="form-group">
            <label for="mapel_id">Mata Pelajaran</label>
            <select id="mapel_id" name="mapel_id" required>
                <option value="">-- Pilih Mata Pelajaran --</option>
                <?php foreach ($mapel_list as $mapel): ?>
                    <option value="<?php echo $mapel['id']; ?>" <?php echo ($materi['mapel_id'] == $mapel['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($mapel['nama_tingkat'] . ' - ' . $mapel['nama_pelajaran']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tipe_konten">Tipe Konten</label>
            <select id="tipe_konten" name="tipe_konten" required>
                <option value="teks" <?php echo ($materi['tipe_konten'] == 'teks') ? 'selected' : ''; ?>>Teks</option>
                <option value="video" <?php echo ($materi['tipe_konten'] == 'video') ? 'selected' : ''; ?>>Video (Embed URL)</option>
                <!-- Tipe 'game' bisa ditambahkan nanti -->
            </select>
        </div>

        <div class="form-group">
            <label for="konten">Konten</label>
            <textarea id="konten" name="konten" rows="15" required><?php echo htmlspecialchars($materi['konten']); ?></textarea>
            <small>
                Untuk tipe <strong>Teks</strong>, tuliskan materi langsung di sini.<br>
                Untuk tipe <strong>Video</strong>, salin dan tempel URL embed dari YouTube. Contoh: <em>https://www.youtube.com/embed/xyz</em>
            </small>
        </div>

        <button type="submit" class="btn"><?php echo $is_edit_mode ? 'Simpan Perubahan' : 'Tambahkan Materi'; ?></button>
        <a href="<?php echo base_url('views/admin/manage_materi.php'); ?>" style="display: block; text-align: center; margin-top: 15px;">Batal</a>
    </form>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
