<?php
// File: views/admin/review_hafalan.php
include __DIR__ . '/../partials/header.php';

// Proteksi halaman: hanya untuk admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error_message'] = "Anda tidak memiliki akses ke halaman ini.";
    header('Location: ' . base_url('dashboard.php'));
    exit();
}

// Ambil semua data hafalan, gabungkan dengan nama siswa
try {
    $stmt = $pdo->query(
        "SELECT h.id, h.judul_hafalan, h.isi_hafalan, h.status, h.feedback, h.created_at, u.nama_lengkap
         FROM hafalan h
         JOIN users u ON h.user_id = u.id
         ORDER BY h.status = 'Menunggu' DESC, h.created_at DESC"
    );
    $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $submissions = [];
    $error_info = $e->getMessage();
}
?>

<div class="container">
    <h2>Tinjau Setoran Hafalan</h2>
    <hr>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($error_info)) {
        echo '<div class="alert alert-danger">Gagal memuat data: ' . $error_info . '</div>';
    }
    ?>

    <div class="hafalan-container">
        <?php if (empty($submissions)): ?>
            <p>Belum ada setoran hafalan dari siswa.</p>
        <?php else: ?>
            <?php foreach ($submissions as $sub): ?>
                <div class="hafalan-card status-<?php echo strtolower(str_replace(' ', '-', $sub['status'])); ?>">
                    <div class="hafalan-header">
                        <strong><?php echo htmlspecialchars($sub['judul_hafalan']); ?></strong>
                        <span class="hafalan-status"><?php echo htmlspecialchars($sub['status']); ?></span>
                    </div>
                    <div class="hafalan-body">
                        <p><strong>Pengirim:</strong> <?php echo htmlspecialchars($sub['nama_lengkap']); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo date('d M Y, H:i', strtotime($sub['created_at'])); ?></p>
                        <div class="hafalan-content">
                            <?php echo nl2br(htmlspecialchars($sub['isi_hafalan'])); ?>
                        </div>
                        
                        <?php if ($sub['feedback']): ?>
                            <div class="hafalan-feedback">
                                <strong>Feedback:</strong> <?php echo nl2br(htmlspecialchars($sub['feedback'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($sub['status'] == 'Menunggu'): ?>
                        <div class="hafalan-action">
                            <form action="<?php echo base_url('controllers/review_controller.php?action=update_status'); ?>" method="POST">
                                <input type="hidden" name="hafalan_id" value="<?php echo $sub['id']; ?>">
                                <div class="form-group">
                                    <label for="feedback-<?php echo $sub['id']; ?>">Feedback (opsional)</label>
                                    <textarea name="feedback" id="feedback-<?php echo $sub['id']; ?>" rows="2"></textarea>
                                </div>
                                <div class="button-group">
                                    <button type="submit" name="status" value="Diterima" class="btn-action btn-approve">Terima</button>
                                    <button type="submit" name="status" value="Perlu Perbaikan" class="btn-action btn-reject">Perlu Perbaikan</button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.hafalan-container { display: flex; flex-direction: column; gap: 20px; }
.hafalan-card { border: 1px solid #ddd; border-radius: var(--border-radius); overflow: hidden; }
.hafalan-header { display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; background-color: #f8f9fa; }
.hafalan-status { padding: 5px 10px; border-radius: 15px; color: white; font-size: 0.8em; }
.hafalan-body { padding: 15px; }
.hafalan-content { background-color: #fff; padding: 15px; border-radius: 5px; border: 1px solid #eee; margin: 10px 0; }
.hafalan-feedback { background-color: #fffbe6; padding: 10px; border-radius: 5px; border: 1px solid #ffe58f; margin-top: 10px; }
.hafalan-action { padding: 15px; background-color: #f8f9fa; border-top: 1px solid #ddd; }
.button-group { display: flex; gap: 10px; }
.btn-approve { background-color: #28a745; }
.btn-reject { background-color: #ffc107; }

/* Status Colors */
.status-menunggu .hafalan-header { border-left: 5px solid #ffc107; }
.status-menunggu .hafalan-status { background-color: #ffc107; }
.status-diterima .hafalan-header { border-left: 5px solid #28a745; }
.status-diterima .hafalan-status { background-color: #28a745; }
.status-perlu-perbaikan .hafalan-header { border-left: 5px solid #dc3545; }
.status-perlu-perbaikan .hafalan-status { background-color: #dc3545; }
</style>

<?php include __DIR__ . '/../partials/footer.php'; ?>
