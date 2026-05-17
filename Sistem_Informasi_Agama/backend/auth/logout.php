<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
if (!empty($_SESSION['user_id'])) {
    log_activity('logout', 'auth', 'User logout: '.($_SESSION['username'] ?? ''));
}
session_unset();
session_destroy();
redirect('frontend/auth/login.php');
