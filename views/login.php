<?php
// File: views/login.php
include __DIR__ . '/partials/header.php'; 
?>

<div class="form-wrapper">
    <h1>Login</h1>
    
    <?php 
    // Menampilkan pesan error jika ada
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="<?php echo base_url('controllers/auth_controller.php?action=login'); ?>" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        Belum punya akun? <a href="<?php echo base_url('views/register.php'); ?>">Daftar di sini</a>
    </p>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
