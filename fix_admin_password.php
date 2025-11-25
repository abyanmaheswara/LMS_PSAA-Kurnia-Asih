<?php
// File: fix_admin_password.php
// File ini bersifat sementara dan harus dihapus setelah digunakan.

require_once __DIR__ . '/config/database.php';

echo "<!DOCTYPE html><html><head><title>Perbaikan Password Admin</title>";
echo "<style>body { font-family: sans-serif; padding: 20px; }</style>";
echo "</head><body>";
echo "<h1>Memperbaiki Password Admin...</h1>";

try {
    // Password baru yang akan kita set
    $username_to_fix = 'admin';
    $new_password = 'admin123';

    // Enkripsi password baru
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Update password di database untuk user 'admin'
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username_to_fix]);

    // Cek apakah ada baris yang terpengaruh (apakah user 'admin' ada)
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'><strong>BERHASIL:</strong> Password untuk akun '<strong>" . htmlspecialchars($username_to_fix) . "</strong>' telah berhasil direset.</p>";
        echo "<p>Anda sekarang seharusnya bisa login dengan:</p>";
        echo "<ul>";
        echo "<li>Username: <strong>" . htmlspecialchars($username_to_fix) . "</strong></li>";
        echo "<li>Password: <strong>" . htmlspecialchars($new_password) . "</strong></li>";
        echo "</ul>";
        echo "<p style='color: orange;'><strong>PENTING:</strong> Silakan hapus file <strong>fix_admin_password.php</strong> ini dari server Anda sekarang demi keamanan.</p>";
    } else {
        echo "<p style='color: red;'><strong>GAGAL:</strong> Tidak dapat menemukan akun dengan username '<strong>" . htmlspecialchars($username_to_fix) . "</strong>'. Pastikan Anda sudah mengimpor file <em>database.sql</em> dengan benar.</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>ERROR:</strong> Terjadi kesalahan pada database: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
