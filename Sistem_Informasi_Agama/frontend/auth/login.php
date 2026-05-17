<?php
// frontend/auth/login.php
require_once __DIR__ . '/../../backend/config/koneksi.php';
require_once __DIR__ . '/../../backend/helpers/functions.php';
session_start();
if (isset($_SESSION['user_id'])) { redirect('frontend/dashboard/index.php'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Sistem Informasi Musholla</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('frontend/assets/css/style.css') ?>">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="brand">
            <i class="fas fa-mosque"></i>
            <h1>Sistem Informasi Musholla</h1>
            <p class="sub">Masuk ke panel administrasi</p>
        </div>
        <?php if ($e = flash('error')): ?>
            <div class="alert alert-danger py-2"><?= $e ?></div>
        <?php endif; ?>
        <form method="POST" action="<?= base_url('backend/auth/login_process.php') ?>">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-green w-100"><i class="fas fa-sign-in-alt"></i> Masuk</button>
        </form>
        <p class="text-center text-muted mt-3 mb-0" style="font-size:.8rem;">
            Default: <strong>admin</strong> / <strong>admin123</strong>
        </p>
    </div>
</body>
</html>
