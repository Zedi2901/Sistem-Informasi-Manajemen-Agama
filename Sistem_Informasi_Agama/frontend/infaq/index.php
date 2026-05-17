<?php
$pageTitle = 'Data Infaq';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Infaq.php';
$model = new Infaq($conn);
$rows = $model->all();
$totalMinggu = $model->totalMingguIni();
$totalBulan  = $model->totalBulanIni();
?>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="stat-card stat-orange d-flex justify-content-between align-items-center">
        <div><div class="label">Total Minggu Ini</div><div class="value" style="font-size:1.5rem"><?= rupiah($totalMinggu) ?></div></div>
        <i class="fas fa-calendar-week icon"></i>
    </div></div>
    <div class="col-md-6"><div class="stat-card stat-purple d-flex justify-content-between align-items-center">
        <div><div class="label">Total Bulan Ini</div><div class="value" style="font-size:1.5rem"><?= rupiah($totalBulan) ?></div></div>
        <i class="fas fa-calendar-alt icon"></i>
    </div></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-hand-holding-dollar text-success"></i> Data Infaq</span>
        <div>
            <a href="<?= base_url('frontend/infaq/laporan.php') ?>" class="btn btn-info btn-sm text-white"><i class="fas fa-file-invoice-dollar"></i> Laporan</a>
            <a href="<?= base_url('frontend/infaq/tambah.php') ?>" class="btn btn-green btn-sm"><i class="fas fa-plus"></i> Tambah</a>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table id="dataTable" class="table table-striped">
            <thead><tr><th>#</th><th>Tanggal</th><th>Jumlah</th><th>Keterangan</th><th>Petugas</th><th width="120">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $i=>$r): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= format_tanggal($r['tanggal']) ?></td>
                    <td><?= rupiah($r['jumlah']) ?></td>
                    <td><?= sanitize($r['keterangan']) ?></td>
                    <td><?= sanitize($r['petugas'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('frontend/infaq/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('backend/controllers/InfaqController.php?action=delete&id='.$r['id']) ?>" class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
