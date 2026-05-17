<?php
$pageTitle='Profil Saya';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/User.php';
$model = new User($conn);
$row = $model->find($u['id']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/profile/index.php'); }
    $d = [
        'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'no_hp' => trim($_POST['no_hp'] ?? ''),
    ];
    $model->updateProfile($u['id'], $d);
    $_SESSION['nama_lengkap'] = $d['nama_lengkap'];
    $_SESSION['email'] = $d['email'];
    log_activity('update','profile','Update profil');
    flash('success','Profil diperbarui.');
    redirect('frontend/profile/index.php');
}
?>
<div class="row g-3">
<div class="col-lg-4">
    <div class="card">
        <div class="card-body text-center">
            <div style="width:96px;height:96px;border-radius:50%;background:var(--primary-l);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2.5rem;color:var(--primary-d)"><i class="fas fa-user"></i></div>
            <h5 class="mb-1"><?= sanitize($row['nama_lengkap']) ?></h5>
            <p class="text-muted mb-2">@<?= sanitize($row['username']) ?></p>
            <span class="badge-role role-<?= htmlspecialchars($row['role']) ?>"><?= role_label($row['role']) ?></span>
            <hr>
            <div class="text-start small">
                <div><i class="fas fa-envelope text-muted me-2"></i><?= sanitize($row['email'] ?? '-') ?></div>
                <div class="mt-1"><i class="fas fa-phone text-muted me-2"></i><?= sanitize($row['no_hp'] ?? '-') ?></div>
                <div class="mt-1"><i class="fas fa-clock text-muted me-2"></i>Login terakhir: <?= $row['last_login'] ? date('d M Y H:i', strtotime($row['last_login'])) : '—' ?></div>
            </div>
            <a href="<?= base_url('frontend/profile/password.php') ?>" class="btn btn-outline-secondary btn-sm mt-3 w-100"><i class="fas fa-key me-1"></i> Ganti Password</a>
        </div>
    </div>
</div>
<div class="col-lg-8">
    <div class="card">
        <div class="card-header"><i class="fas fa-id-badge text-success"></i> Edit Profil</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" value="<?= sanitize($row['username']) ?>" disabled></div>
                <div class="col-md-6"><label class="form-label">Role</label><input class="form-control" value="<?= role_label($row['role']) ?>" disabled></div>
                <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="nama_lengkap" class="form-control" value="<?= sanitize($row['nama_lengkap']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= sanitize($row['email']) ?>"></div>
                <div class="col-md-6"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="<?= sanitize($row['no_hp']) ?>"></div>
                <div class="col-12"><button class="btn btn-primary-app"><i class="fas fa-save me-1"></i> Simpan</button></div>
            </form>
        </div>
    </div>
</div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
