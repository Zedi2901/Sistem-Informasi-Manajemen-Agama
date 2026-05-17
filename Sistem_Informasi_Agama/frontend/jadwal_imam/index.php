<?php
$pageTitle = 'Jadwal Imam';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/JadwalImam.php';
$rows = (new JadwalImam($conn))->all();
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-mosque text-success"></i> Jadwal Imam</span>
        <a href="<?= base_url('frontend/jadwal_imam/tambah.php') ?>" class="btn btn-green btn-sm"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body table-responsive">
        <table id="dataTable" class="table table-striped">
            <thead><tr><th>#</th><th>Tanggal</th><th>Waktu Sholat</th><th>Imam</th><th width="120">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= format_tanggal($r['tanggal']) ?></td>
                    <td><?= $r['waktu_sholat'] ?></td>
                    <td><?= sanitize($r['imam'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('frontend/jadwal_imam/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('backend/controllers/JadwalImamController.php?action=delete&id='.$r['id']) ?>" class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
