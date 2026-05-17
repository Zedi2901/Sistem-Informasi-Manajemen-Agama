<?php
$pageTitle='Riwayat Absensi';
require_once __DIR__ . '/../layouts/header.php';
require_role(['sekretaris','ketua','bendahara']);
require_once __DIR__ . '/../../backend/models/Pengajian.php';
require_once __DIR__ . '/../../backend/models/Absensi.php';
$id = (int)($_GET['id'] ?? 0);
$row = (new Pengajian($conn))->find($id);
if (!$row) { flash('error','Pengajian tidak ditemukan'); redirect('frontend/absensi/index.php'); }
$rows = (new Absensi($conn))->byPengajian($id);
?>
<div class="card">
<div class="card-header">
    <i class="fas fa-list text-success"></i> Absensi: <?= sanitize($row['tema_pengajian']) ?>
    <span class="ms-auto badge bg-light text-dark"><?= count($rows) ?> jamaah</span>
</div>
<div class="card-body p-0">
<table id="tbl" class="table">
<thead><tr><th>#</th><th>Nama</th><th>No HP</th><th>Status</th><th>Waktu Hadir</th></tr></thead>
<tbody>
<?php foreach ($rows as $i=>$r): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><strong><?= sanitize($r['nama']) ?></strong></td>
    <td><?= sanitize($r['no_hp'] ?: '-') ?></td>
    <td><span class="badge-status <?= $r['status']==='hadir'?'aktif':'closed' ?>"><?= ucfirst($r['status']) ?></span></td>
    <td class="small text-muted"><?= date('d M Y H:i', strtotime($r['waktu_hadir'])) ?></td>
</tr>
<?php endforeach; if (empty($rows)): ?>
<tr><td colspan="5"><div class="empty-state"><i class="fas fa-qrcode"></i><div>Belum ada yang absen</div></div></td></tr>
<?php endif; ?>
</tbody></table>
</div></div>
<a href="<?= base_url('frontend/absensi/index.php') ?>" class="btn btn-light mt-3"><i class="fas fa-arrow-left"></i> Kembali</a>
<script>document.addEventListener('DOMContentLoaded',()=>{ if(window.jQuery && jQuery.fn.DataTable) jQuery('#tbl').DataTable({pageLength:25}); });</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
