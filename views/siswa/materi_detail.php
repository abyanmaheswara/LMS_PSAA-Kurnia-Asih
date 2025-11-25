<?php
// File: views/siswa/materi_detail.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk siswa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Validasi id materi dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ' . base_url('views/siswa/mata_pelajaran.php'));
    exit();
}

$materi_id = $_GET['id'];

// Ambil detail materi
try {
    $stmt = $pdo->prepare(
        "SELECT m.id, m.judul, m.konten, m.tipe_konten, m.mapel_id
         FROM materi m
         JOIN mata_pelajaran mp ON m.mapel_id = mp.id
         WHERE m.id = ? AND mp.tingkat_id = ?"
    );
    $stmt->execute([$materi_id, $_SESSION['tingkat_id']]);
    $materi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materi) {
        $_SESSION['error_message'] = "Materi tidak ditemukan atau tidak sesuai untuk tingkat Anda.";
        header('Location: ' . base_url('views/siswa/mata_pelajaran.php'));
        exit();
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<div class="container">
    <a href="<?php echo base_url('views/siswa/materi_list.php?mapel_id=' . $materi['mapel_id']); ?>">&larr; Kembali ke Daftar Materi</a>
    <h2 style="margin-top: 15px;"><?php echo htmlspecialchars($materi['judul']); ?></h2>
    <hr>

    <div class="materi-content">
        <?php if ($materi['tipe_konten'] == 'video'): ?>
            <div class="video-container">
                <iframe 
                    src="<?php echo htmlspecialchars($materi['konten']); ?>" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        <?php elseif ($materi['tipe_konten'] == 'teks'): ?>
            <div class="text-container">
                <?php echo nl2br(htmlspecialchars($materi['konten'])); ?>
            </div>
        <?php else: ?>
            <p>Tipe konten tidak didukung.</p>
        <?php endif; ?>
    </div>
</div>

<style>
.materi-content {
    margin-top: 20px;
}
.video-container {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%; /* Aspect Ratio 16:9 */
    height: 0;
}
.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: var(--border-radius);
}
.text-container {
    background-color: #f8f9fa;
    padding: 25px;
    border-radius: var(--border-radius);
    line-height: 1.8;
    font-size: 1.1em;
}
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>
