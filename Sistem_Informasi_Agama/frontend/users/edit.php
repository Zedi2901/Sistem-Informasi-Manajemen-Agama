<?php
$pageTitle='Edit User';
require_once __DIR__ . '/../layouts/header.php';
require_role('admin');
require_once __DIR__ . '/../../backend/models/User.php';
$model = new User($conn);
$id = (int)($_GET['id'] ?? 0);
$row = $model->find($id);
if (!$row) { flash('error','User tidak ditemukan.'); redirect('frontend/users/index.php'); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/users/edit.php?id='.$id); }
    $d = [
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'no_hp' => trim($_POST['no_hp'] ?? ''),
        'role'  => $_POST['role'] ?? $row['role'],
        'status'=> $_POST['status'] ?? 'aktif',
    ];
    if (!in_array($d['role'], all_roles(), true)) { flash('error','Role tidak valid.'); redirect('frontend/users/edit.php?id='.$id); }
    $model->update($id, $d);
    if (!empty($_POST['password'])) $model->updatePassword($id, $_POST['password']);
    log_activity('update','users','Update user '.$row['username']);
    flash('success','User diperbarui.');
    redirect('frontend/users/index.php');
}
?>
<div class="card"><div class="card-header"><i class="fas fa-user-pen text-success"></i> Edit User</div>
<div class="card-body">
<form method="POST" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" value="<?= sanitize($row['username']) ?>" disabled></div>
    <div class="col-md-6"><label class="form-label">Password Baru (opsional)</label><input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak diubah"></div>
    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="nama_lengkap" class="form-control" value="<?= sanitize($row['nama_lengkap']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= sanitize($row['email']) ?>"></div>
    <div class="col-md-6"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="<?= sanitize($row['no_hp']) ?>"></div>
    <div class="col-md-3"><label class="form-label">Role</label>
        <select name="role" class="form-select">
            <?php foreach (all_roles() as $r): ?><option value="<?=$r?>" <?= $r===$row['role']?'selected':'' ?>><?= role_label($r) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="aktif" <?= $row['status']==='aktif'?'selected':'' ?>>Aktif</option>
            <option value="nonaktif" <?= $row['status']==='nonaktif'?'selected':'' ?>>Nonaktif</option>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-primary-app"><i class="fas fa-save me-1"></i> Update</button>
        <a href="<?= base_url('frontend/users/index.php') ?>" class="btn btn-light">Batal</a>
    </div>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
