<?php
// File: views/register.php
include __DIR__ . '/partials/header.php';

// Ambil data tingkat pendidikan untuk dropdown
try {
    $stmt = $pdo->query("SELECT * FROM tingkat_pendidikan ORDER BY id");
    $tingkat_pendidikan = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika tabel belum ada, tampilkan array kosong
    $tingkat_pendidikan = [];
}
?>

<div class="form-wrapper">
    <h1>Registrasi Akun Baru</h1>

    <?php 
    // Menampilkan pesan error atau sukses
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
        unset($_SESSION['error_message']);
    }
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }
    ?>

    <form action="<?php echo base_url('controllers/auth_controller.php?action=register'); ?>" method="POST">
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="tingkat_id">Tingkat Pendidikan</label>
            <select id="tingkat_id" name="tingkat_id" required>
                <option value="">-- Pilih Tingkat --</option>
                <?php foreach ($tingkat_pendidikan as $tingkat): ?>
                    <option value="<?php echo htmlspecialchars($tingkat['id']); ?>">
                        <?php echo htmlspecialchars($tingkat['nama_tingkat']); ?>
                    </option>
                <?php endforeach; ?>
                 <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn">Daftar</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        Sudah punya akun? <a href="<?php echo base_url('views/login.php'); ?>">Login di sini</a>
    </p>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
