<?php
$pageTitle='Pengeluaran';
require_once __DIR__ . '/../layouts/header.php';
require_role(['bendahara','ketua']);
require_once __DIR__ . '/../../backend/models/Pengeluaran.php';
$rows = (new Pengeluaran($conn))->all();
?>
<div class="card">
<div class="card-header"><i class="fas fa-money-bill-trend-up text-success"></i> Pengeluaran
<?php if (has_role(['bendahara'])): ?><a href="<?= base_url('frontend/pengeluaran/tambah.php') ?>" class="btn btn-primary-app btn-sm ms-auto"><i class="fas fa-plus me-1"></i> Tambah</a><?php endif; ?>
</div>
<div class="card-body p-0">
<table id="tbl" class="table">
<thead><tr><th>Tanggal</th><th>Kategori</th><th>Jumlah</th><th>Keterangan</th><th>Petugas</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= format_tanggal($r['tanggal']) ?></td>
    <td><?= sanitize($r['kategori']) ?></td>
    <td><strong><?= rupiah($r['jumlah']) ?></strong></td>
    <td><?= sanitize($r['keterangan']) ?></td>
    <td class="small text-muted"><?= sanitize($r['petugas'] ?? '-') ?></td>
    <td class="text-end">
        <?php if (has_role(['bendahara'])): ?>
        <a href="<?= base_url('frontend/pengeluaran/edit.php?id='.$r['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen"></i></a>
        <form method="POST" action="<?= base_url('frontend/pengeluaran/hapus.php') ?>" class="d-inline" onsubmit="return confirm('Hapus?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; if (empty($rows)): ?>
<tr><td colspan="6"><div class="empty-state"><i class="fas fa-inbox"></i><div>Belum ada pengeluaran</div></div></td></tr>
<?php endif; ?>
</tbody></table>
</div></div>
<script>document.addEventListener('DOMContentLoaded',()=>{ if(window.jQuery && jQuery.fn.DataTable) jQuery('#tbl').DataTable({pageLength:10}); });</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
