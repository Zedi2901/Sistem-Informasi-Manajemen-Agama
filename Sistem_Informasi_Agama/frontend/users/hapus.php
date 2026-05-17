<?php
require_once __DIR__ . '/../../backend/config/koneksi.php';
require_once __DIR__ . '/../../backend/helpers/functions.php';
require_once __DIR__ . '/../../backend/helpers/auth_helper.php';
require_role('admin');
if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/users/index.php'); }
$id = (int)($_POST['id'] ?? 0);
if ($id && $id !== ($_SESSION['user_id'] ?? 0)) {
    require_once __DIR__ . '/../../backend/models/User.php';
    (new User($conn))->delete($id);
    log_activity('delete','users','Hapus user id '.$id);
    flash('success','User dihapus.');
}
redirect('frontend/users/index.php');
