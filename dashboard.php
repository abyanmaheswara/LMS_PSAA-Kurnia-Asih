<?php
// File: dashboard.php
include __DIR__ . '/views/partials/header.php';

// Proteksi halaman: hanya untuk pengguna yang sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('login.php'));
    exit();
}

// Ambil informasi pengguna dari session
$nama_lengkap = $_SESSION['nama_lengkap'];
$role = $_SESSION['role'];
$tingkat_id = $_SESSION['tingkat_id'];

// Ambil nama tingkat pendidikan jika user adalah siswa
$nama_tingkat = '';
if ($role === 'siswa' && $tingkat_id) {
    $stmt = $pdo->prepare("SELECT nama_tingkat FROM tingkat_pendidikan WHERE id = ?");
    $stmt->execute([$tingkat_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $nama_tingkat = $result['nama_tingkat'];
    }
}
?>

<div class="container">
    <div class="dashboard-header">
        <h2>Selamat Datang, <?php echo htmlspecialchars($nama_lengkap); ?>!</h2>
        <p>
            Anda login sebagai <strong><?php echo htmlspecialchars(ucfirst($role)); ?></strong>.
            <?php if ($role === 'siswa' && $nama_tingkat): ?>
                <br>Tingkat Pendidikan: <strong><?php echo htmlspecialchars($nama_tingkat); ?></strong>
            <?php endif; ?>
        </p>
    </div>

    <hr>

    <div class="dashboard-content">
        <?php if ($role === 'admin'): ?>
            
            <h3>Menu Administrator</h3>
            <div class="admin-menu">
                <a href="<?php echo base_url('views/admin/manage_materi.php'); ?>" class="menu-item">Kelola Materi Pembelajaran</a>
                <a href="#" class="menu-item">Kelola Pengguna (Siswa & Admin)</a>
                <a href="<?php echo base_url('views/admin/review_hafalan.php'); ?>" class="menu-item">Tinjau Setoran Hafalan</a>
                <a href="#" class="menu-item">Laporan & Statistik</a>
            </div>

        <?php elseif ($role === 'siswa'): ?>
            
            <h3>Menu Siswa</h3>
            <div class="student-menu">
                <a href="<?php echo base_url('views/siswa/mata_pelajaran.php'); ?>" class="menu-item">Mata Pelajaran Saya</a>
                <a href="<?php echo base_url('views/hafalan/setor.php'); ?>" class="menu-item">Setor Hafalan Baru</a>
                <a href="#" class="menu-item">Lihat Riwayat Hafalan</a>
                <a href="#" class="menu-item">Lihat Progres Belajar</a>
            </div>
            
            <?php
            // Di sini kita bisa menambahkan logika untuk mengubah tampilan berdasarkan tingkat
            switch ($tingkat_id) {
                case 1: // Dasar
                    echo "<p>Ayo mulai petualangan belajarmu yang seru dan penuh warna!</p>";
                    // Bisa load stylesheet atau script khusus untuk tingkat dasar
                    break;
                case 2: // Menengah
                    echo "<p>Selamat belajar! Jelajahi konsep-konsep baru yang menantang.</p>";
                    break;
                case 3: // Lanjut
                case 4: // Kejuruan
                    echo "<p>Fokus dan terus kembangkan dirimu. Masa depan menanti!</p>";
                    break;
            }
            ?>

        <?php endif; ?>
    </div>
</div>

<style>
.dashboard-header {
    background-color: #f2f2f2;
    padding: 20px;
    border-radius: var(--border-radius);
    margin-bottom: 20px;
}
.admin-menu, .student-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.menu-item {
    display: block;
    background-color: var(--primary-color);
    color: white;
    padding: 20px;
    border-radius: var(--border-radius);
    text-align: center;
    font-size: 1.1em;
    transition: transform 0.2s, box-shadow 0.2s;
}
.menu-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.15);
    text-decoration: none;
    color: white;
}
</style>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
