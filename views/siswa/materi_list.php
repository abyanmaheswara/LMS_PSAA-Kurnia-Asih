<?php
// File: views/siswa/materi_list.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk siswa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Validasi mapel_id dari URL
if (!isset($_GET['mapel_id']) || !is_numeric($_GET['mapel_id'])) {
    $_SESSION['error_message'] = "Mata pelajaran tidak valid.";
    header('Location: ' . base_url('views/siswa/mata_pelajaran.php'));
    exit();
}

$mapel_id = $_GET['mapel_id'];

// Ambil detail mata pelajaran dan semua materi di dalamnya
try {
    // Ambil nama mata pelajaran
    $stmt_mapel = $pdo->prepare("SELECT nama_pelajaran FROM mata_pelajaran WHERE id = ? AND tingkat_id = ?");
    $stmt_mapel->execute([$mapel_id, $_SESSION['tingkat_id']]);
    $mapel = $stmt_mapel->fetch(PDO::FETCH_ASSOC);

    if (!$mapel) {
        $_SESSION['error_message'] = "Mata pelajaran tidak ditemukan atau tidak sesuai untuk tingkat Anda.";
        header('Location: ' . base_url('views/siswa/mata_pelajaran.php'));
        exit();
    }

    // Ambil daftar materi
    $stmt_materi = $pdo->prepare("SELECT id, judul, tipe_konten FROM materi WHERE mapel_id = ? ORDER BY id");
    $stmt_materi->execute([$mapel_id]);
    $materials = $stmt_materi->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $materials = [];
    $error_info = $e->getMessage();
}
?>

<div class="container">
    <a href="<?php echo base_url('views/siswa/mata_pelajaran.php'); ?>">&larr; Kembali ke Daftar Mata Pelajaran</a>
    <h2 style="margin-top: 15px;">Daftar Materi: <?php echo htmlspecialchars($mapel['nama_pelajaran']); ?></h2>
    <hr>

    <?php if (isset($error_info)): ?>
        <div class="alert alert-danger">Gagal memuat materi: <?php echo $error_info; ?></div>
    <?php endif; ?>

    <div class="materi-list">
        <?php if (empty($materials)): ?>
            <p>Belum ada materi yang ditambahkan untuk mata pelajaran ini.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($materials as $material): ?>
                    <li>
                        <a href="<?php echo base_url('views/siswa/materi_detail.php?id=' . $material['id']); ?>">
                            <span class="materi-icon"><?php echo ($material['tipe_konten'] == 'video') ? '▶️' : '📄'; ?></span>
                            <?php echo htmlspecialchars($material['judul']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<style>
.materi-list ul {
    list-style: none;
    padding: 0;
}
.materi-list li {
    margin-bottom: 10px;
}
.materi-list a {
    display: block;
    padding: 15px 20px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: var(--border-radius);
    text-decoration: none;
    color: var(--text-color);
    font-size: 1.1em;
    transition: background-color 0.2s, transform 0.2s;
}
.materi-list a:hover {
    background-color: #e9ecef;
    transform: translateX(5px);
}
.materi-icon {
    margin-right: 10px;
}
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>
