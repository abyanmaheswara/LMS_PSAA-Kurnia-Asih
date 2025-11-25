<?php
// File: views/hafalan/setor.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk siswa yang sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    $_SESSION['error_message'] = "Anda tidak memiliki akses ke halaman ini.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}
?>

<div class="container">
    <h2>Setor Hafalan Baru</h2>
    <p>Di sini kamu bisa mengirimkan hafalan surat, doa, atau hadits untuk ditinjau oleh pengurus.</p>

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

    <form action="<?php echo base_url('controllers/hafalan_controller.php?action=submit'); ?>" method="POST" class="form-wrapper" style="max-width: 800px;">
        <div class="form-group">
            <label for="judul_hafalan">Judul Hafalan (Contoh: Surat An-Nas)</label>
            <input type="text" id="judul_hafalan" name="judul_hafalan" required>
        </div>
        <div class="form-group">
            <label for="isi_hafalan">Isi Hafalan</label>
            <textarea id="isi_hafalan" name="isi_hafalan" rows="10" required placeholder="Tuliskan isi hafalanmu di sini..."></textarea>
        </div>
        <button type="submit" class="btn">Kirim Hafalan</button>
    </form>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
