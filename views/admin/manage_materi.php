<?php
// File: views/admin/manage_materi.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Anda tidak memiliki akses ke halaman ini.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Ambil semua materi dari database, gabungkan dengan mata pelajaran dan tingkat
try {
    $stmt = $pdo->query(
        "SELECT m.id, m.judul, m.tipe_konten, mp.nama_pelajaran, tp.nama_tingkat
         FROM materi m
         JOIN mata_pelajaran mp ON m.mapel_id = mp.id
         JOIN tingkat_pendidikan tp ON mp.tingkat_id = tp.id
         ORDER BY tp.id, mp.id, m.id"
    );
    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $materials = [];
    $error_info = $e->getMessage();
}
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Kelola Materi Pembelajaran</h2>
        <a href="<?php echo base_url('views/admin/form_materi.php'); ?>" class="btn btn-secondary" style="width: auto;">+ Tambah Materi Baru</a>
    </div>
    <hr>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($error_info)) {
        echo '<div class="alert alert-danger">Gagal memuat materi: ' . $error_info . '</div>';
    }
    ?>

    <table class="table">
        <thead>
            <tr>
                <th>Judul Materi</th>
                <th>Tipe</th>
                <th>Mata Pelajaran</th>
                <th>Tingkat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($materials)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada materi yang ditambahkan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($materials as $material): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($material['judul']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($material['tipe_konten'])); ?></td>
                        <td><?php echo htmlspecialchars($material['nama_pelajaran']); ?></td>
                        <td><?php echo htmlspecialchars($material['nama_tingkat']); ?></td>
                        <td>
                            <a href="<?php echo base_url('views/admin/form_materi.php?id=' . $material['id']); ?>" class="btn-action btn-edit">Edit</a>
                            <a href="<?php echo base_url('controllers/materi_controller.php?action=delete&id=' . $material['id']); ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.table th, .table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}
.table th {
    background-color: #f2f2f2;
}
.table tr:nth-child(even) {
    background-color: #f9f9f9;
}
.btn-action {
    padding: 5px 10px;
    border-radius: 4px;
    color: white;
    text-decoration: none;
    font-size: 0.9em;
}
.btn-edit {
    background-color: #ffc107; /* Warning */
}
.btn-delete {
    background-color: #dc3545; /* Danger */
}
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>
