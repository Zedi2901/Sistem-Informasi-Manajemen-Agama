<?php
$pageTitle='Manajemen User';
require_once __DIR__ . '/../layouts/header.php';
require_role('admin');
require_once __DIR__ . '/../../backend/models/User.php';
$model = new User($conn);
$rows = $model->all();
?>
<div class="card">
    <div class="card-header">
        <i class="fas fa-user-gear text-success"></i> Daftar User
        <a href="<?= base_url('frontend/users/tambah.php') ?>" class="btn btn-primary-app btn-sm ms-auto"><i class="fas fa-plus me-1"></i> Tambah User</a>
    </div>
    <div class="card-body p-0">
        <table id="tbl" class="table">
            <thead><tr><th>#</th><th>Username</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><strong><?= sanitize($r['username']) ?></strong></td>
                    <td><?= sanitize($r['nama_lengkap']) ?></td>
                    <td class="text-muted"><?= sanitize($r['email']) ?></td>
                    <td><span class="badge-role role-<?= htmlspecialchars($r['role']) ?>"><?= role_label($r['role']) ?></span></td>
                    <td><span class="badge-status <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td class="small text-muted"><?= $r['last_login'] ? date('d M Y H:i', strtotime($r['last_login'])) : '—' ?></td>
                    <td class="text-end">
                        <a href="<?= base_url('frontend/users/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
                        <?php if ($r['id'] != $u['id']): ?>
                        <form method="POST" action="<?= base_url('frontend/users/hapus.php') ?>" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; if (empty($rows)): ?>
                <tr><td colspan="8"><div class="empty-state"><i class="fas fa-user-slash"></i><div>Belum ada user</div></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded',()=>{ if(window.jQuery && jQuery.fn.DataTable) jQuery('#tbl').DataTable({pageLength:10, lengthChange:false, info:false}); });</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
