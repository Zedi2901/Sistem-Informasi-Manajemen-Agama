<?php
$pageTitle = 'Laporan Infaq';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Infaq.php';
$model = new Infaq($conn);
$rekap = $model->rekapMingguan();
$totalAll = 0; foreach ($rekap as $r) $totalAll += (float)$r['total'];
?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice-dollar text-success"></i> Laporan Rekap Infaq Mingguan</span>
        <button class="btn btn-sm btn-outline-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>#</th><th>Periode Mulai</th><th>Periode Selesai</th><th class="text-end">Total Infaq</th></tr>
            </thead>
            <tbody>
                <?php if (empty($rekap)): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                <?php else: foreach ($rekap as $i=>$r): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= format_tanggal($r['mulai']) ?></td>
                        <td><?= format_tanggal($r['selesai']) ?></td>
                        <td class="text-end"><?= rupiah($r['total']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-success"><th colspan="3" class="text-end">TOTAL KESELURUHAN</th><th class="text-end"><?= rupiah($totalAll) ?></th></tr>
            </tfoot>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
