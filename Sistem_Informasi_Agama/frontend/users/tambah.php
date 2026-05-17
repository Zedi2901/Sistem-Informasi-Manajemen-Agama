<?php
$pageTitle='Tambah User';
require_once __DIR__ . '/../layouts/header.php';
require_role('admin');
require_once __DIR__ . '/../../backend/models/User.php';
$model = new User($conn);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/users/tambah.php'); }
    $d = [
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'no_hp' => trim($_POST['no_hp'] ?? ''),
        'role'  => $_POST['role'] ?? 'sekretaris',
        'status'=> $_POST['status'] ?? 'aktif',
    ];
    if (!$d['username'] || !$d['password'] || !$d['nama_lengkap']) {
        flash('error','Username, password, dan nama wajib diisi.');
    } elseif (!in_array($d['role'], all_roles(), true)) {
        flash('error','Role tidak valid.');
    } elseif ($model->findByUsername($d['username'])) {
        flash('error','Username sudah dipakai.');
    } else {
        $model->create($d);
        log_activity('create','users','Tambah user '.$d['username']);
        flash('success','User berhasil ditambahkan.');
        redirect('frontend/users/index.php');
    }
}
?>
<div class="card"><div class="card-header"><i class="fas fa-user-plus text-success"></i> Tambah User</div>
<div class="card-body">
<form method="POST" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="nama_lengkap" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">No HP</label><input name="no_hp" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Role</label>
        <select name="role" class="form-select">
            <?php foreach (all_roles() as $r): ?><option value="<?=$r?>"><?= role_label($r) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Status</label>
        <select name="status" class="form-select"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
    </div>
    <div class="col-12">
        <button class="btn btn-primary-app"><i class="fas fa-save me-1"></i> Simpan</button>
        <a href="<?= base_url('frontend/users/index.php') ?>" class="btn btn-light">Batal</a>
    </div>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
