<?php
// backend/auth/login_process.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/auth/login.php');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    flash('error', 'Username dan password wajib diisi.');
    redirect('frontend/auth/login.php');
}

$stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();

if (!$u || !password_verify($password, $u['password'])) {
    flash('error', 'Username atau password salah.');
    redirect('frontend/auth/login.php');
}

if (isset($u['status']) && $u['status'] === 'nonaktif') {
    flash('error', 'Akun Anda dinonaktifkan. Hubungi administrator.');
    redirect('frontend/auth/login.php');
}

$_SESSION['user_id']      = $u['id'];
$_SESSION['username']     = $u['username'];
$_SESSION['nama_lengkap'] = $u['nama_lengkap'];
$_SESSION['email']        = $u['email'] ?? null;
$_SESSION['role']         = $u['role']  ?? 'admin';

// last_login + log
@$conn->query("UPDATE users SET last_login=NOW() WHERE id=".(int)$u['id']);
log_activity('login', 'auth', 'User login: '.$u['username'], $u['id']);

redirect('frontend/dashboard/index.php');
