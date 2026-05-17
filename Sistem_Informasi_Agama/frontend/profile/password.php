<?php
$pageTitle='Ganti Password';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/User.php';
$model = new User($conn);
$row = $model->find($u['id']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/profile/password.php'); }
    $lama = $_POST['password_lama'] ?? '';
    $baru = $_POST['password_baru'] ?? '';
    $konf = $_POST['password_konfirmasi'] ?? '';
    if (!password_verify($lama, $row['password'])) {
        flash('error','Password lama salah.');
    } elseif (strlen($baru) < 6) {
        flash('error','Password baru minimal 6 karakter.');
    } elseif ($baru !== $konf) {
        flash('error','Konfirmasi password tidak cocok.');
    } else {
        $model->updatePassword($u['id'], $baru);
        log_activity('update','profile','Ganti password');
        flash('success','Password berhasil diubah.');
        redirect('frontend/profile/index.php');
    }
}
?>
<div class="card" style="max-width:540px">
<div class="card-header"><i class="fas fa-key text-success"></i> Ganti Password</div>
<div class="card-body">
<form method="POST">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required minlength="6"></div>
    <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_konfirmasi" class="form-control" required minlength="6"></div>
    <button class="btn btn-primary-app"><i class="fas fa-save me-1"></i> Update Password</button>
    <a href="<?= base_url('frontend/profile/index.php') ?>" class="btn btn-light">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
