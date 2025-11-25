<?php
// File: views/siswa/mata_pelajaran.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk siswa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    $_SESSION['error_message'] = "Anda tidak memiliki akses ke halaman ini.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

$tingkat_id = $_SESSION['tingkat_id'];

// Ambil semua mata pelajaran untuk tingkat siswa saat ini
try {
    $stmt = $pdo->prepare(
        "SELECT id, nama_pelajaran 
         FROM mata_pelajaran 
         WHERE tingkat_id = ?
         ORDER BY nama_pelajaran"
    );
    $stmt->execute([$tingkat_id]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $subjects = [];
    $error_info = $e->getMessage();
}
?>

<div class="container">
    <h2>Mata Pelajaran Saya</h2>
    <p>Pilih mata pelajaran yang ingin kamu pelajari hari ini.</p>
    <hr>

    <?php if (isset($error_info)): ?>
        <div class="alert alert-danger">Gagal memuat mata pelajaran: <?php echo $error_info; ?></div>
    <?php endif; ?>

    <div class="subject-grid">
        <?php if (empty($subjects)): ?>
            <p>Belum ada mata pelajaran yang tersedia untuk tingkatmu. Hubungi pengurus.</p>
        <?php else: ?>
            <?php foreach ($subjects as $subject): ?>
                <a href="<?php echo base_url('views/siswa/materi_list.php?mapel_id=' . $subject['id']); ?>" class="subject-card">
                    <h3><?php echo htmlspecialchars($subject['nama_pelajaran']); ?></h3>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.subject-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}
.subject-card {
    display: block;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 30px;
    border-radius: var(--border-radius);
    text-align: center;
    text-decoration: none;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.subject-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.2);
    color: white;
}
.subject-card h3 {
    color: white;
    margin: 0;
    font-size: 1.4em;
}
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>
