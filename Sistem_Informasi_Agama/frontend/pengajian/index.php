<?php
$pageTitle = 'Jadwal Pengajian';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengajian.php';
$rows = (new Pengajian($conn))->all();
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book-quran text-success"></i> Jadwal Pengajian</span>
        <a href="<?= base_url('frontend/pengajian/tambah.php') ?>" class="btn btn-green btn-sm"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body table-responsive">
        <table id="dataTable" class="table table-striped">
            <thead><tr><th>#</th><th>Tema</th><th>Pemateri</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th width="120">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= sanitize($r['tema_pengajian']) ?></td>
                    <td><?= sanitize($r['pemateri']) ?></td>
                    <td><?= format_tanggal($r['tanggal']) ?></td>
                    <td><?= $r['waktu'] ?></td>
                    <td><?= sanitize($r['lokasi']) ?></td>
                    <td>
                        <a href="<?= base_url('frontend/pengajian/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('backend/controllers/PengajianController.php?action=delete&id='.$r['id']) ?>" class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
