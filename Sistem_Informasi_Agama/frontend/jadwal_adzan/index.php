<?php
$pageTitle = 'Jadwal Adzan';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/JadwalAdzan.php';
$rows = (new JadwalAdzan($conn))->all();
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-volume-high text-success"></i> Jadwal Adzan</span>
        <a href="<?= base_url('frontend/jadwal_adzan/tambah.php') ?>" class="btn btn-green btn-sm"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body table-responsive">
        <table id="dataTable" class="table table-striped">
            <thead><tr><th>#</th><th>Tanggal</th><th>Waktu Sholat</th><th>Muadzin</th><th>Jam Adzan</th><th width="120">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= format_tanggal($r['tanggal']) ?></td>
                    <td><?= $r['waktu_sholat'] ?></td>
                    <td><?= sanitize($r['muadzin'] ?? '-') ?></td>
                    <td><?= $r['jam_adzan'] ?></td>
                    <td>
                        <a href="<?= base_url('frontend/jadwal_adzan/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('backend/controllers/JadwalAdzanController.php?action=delete&id='.$r['id']) ?>" class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
