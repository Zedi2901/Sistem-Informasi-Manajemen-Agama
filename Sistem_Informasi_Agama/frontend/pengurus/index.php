<?php
$pageTitle = 'Data Pengurus';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
$rows = (new Pengurus($conn))->all();
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users text-success"></i> Daftar Pengurus</span>
        <a href="<?= base_url('frontend/pengurus/tambah.php') ?>" class="btn btn-green btn-sm"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table id="dataTable" class="table table-striped table-hover">
            <thead><tr><th>#</th><th>Nama</th><th>Jabatan</th><th>No HP</th><th>Periode</th><th>Alamat</th><th width="120">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= sanitize($r['nama_pengurus']) ?></td>
                    <td><?= sanitize($r['nama_jabatan'] ?? '-') ?></td>
                    <td><?= sanitize($r['no_hp']) ?></td>
                    <td><?= sanitize($r['periode_jabatan']) ?></td>
                    <td><?= sanitize($r['alamat']) ?></td>
                    <td>
                        <a href="<?= base_url('frontend/pengurus/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('backend/controllers/PengurusController.php?action=delete&id='.$r['id']) ?>" class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
