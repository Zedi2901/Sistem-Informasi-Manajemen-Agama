<?php
$pageTitle='Absensi Pengajian';
require_once __DIR__ . '/../layouts/header.php';
require_role(['sekretaris','ketua']);
require_once __DIR__ . '/../../backend/models/Pengajian.php';
require_once __DIR__ . '/../../backend/models/Absensi.php';
$pmodel = new Pengajian($conn);
$amodel = new Absensi($conn);
$rows = $pmodel->all();
?>
<div class="card">
<div class="card-header"><i class="fas fa-qrcode text-success"></i> Daftar Pengajian — Absensi QR</div>
<div class="card-body p-0">
<table id="tbl" class="table">
<thead><tr><th>Tema</th><th>Pemateri</th><th>Tanggal</th><th>Status</th><th>Hadir</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $r):
    $hadir = $amodel->countByPengajian($r['id']); ?>
<tr>
    <td><strong><?= sanitize($r['tema_pengajian']) ?></strong><div class="small text-muted"><?= sanitize($r['lokasi']) ?></div></td>
    <td><?= sanitize($r['pemateri']) ?></td>
    <td><?= format_tanggal($r['tanggal']) ?><div class="small text-muted"><?= substr($r['waktu'],0,5) ?></div></td>
    <td><span class="badge-status <?= ($r['status']??'open') ?>"><?= ucfirst($r['status']??'open') ?></span></td>
    <td><span class="badge bg-light text-dark"><?= $hadir ?> jamaah</span></td>
    <td class="text-end">
        <a href="<?= base_url('frontend/absensi/qr.php?id='.$r['id']) ?>" class="btn btn-sm btn-primary-app"><i class="fas fa-qrcode"></i> QR</a>
        <a href="<?= base_url('frontend/absensi/riwayat.php?id='.$r['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-list"></i> Riwayat</a>
        <?php if (has_role('sekretaris')): ?>
        <form method="POST" action="<?= base_url('frontend/absensi/toggle.php') ?>" class="d-inline">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-warning" title="Toggle status"><i class="fas fa-power-off"></i></button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; if (empty($rows)): ?>
<tr><td colspan="6"><div class="empty-state"><i class="fas fa-calendar-xmark"></i><div>Belum ada pengajian. Tambahkan dari menu Pengajian.</div></div></td></tr>
<?php endif; ?>
</tbody></table>
</div></div>
<script>document.addEventListener('DOMContentLoaded',()=>{ if(window.jQuery && jQuery.fn.DataTable) jQuery('#tbl').DataTable({pageLength:10}); });</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
