<?php
$pageTitle = 'Edit Infaq';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Infaq.php';
$id = (int)($_GET['id'] ?? 0);
$row = (new Infaq($conn))->find($id);
if (!$row) { flash('error','Data tidak ditemukan'); redirect('frontend/infaq/index.php'); }
?>
<div class="card"><div class="card-header"><i class="fas fa-edit text-success"></i> Edit Data Infaq</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/InfaqController.php?action=update') ?>">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= $row['tanggal'] ?>"></div>
    <div class="mb-3"><label class="form-label">Jumlah (Rp)</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" name="jumlah" class="form-control input-rupiah" required value="<?= number_format((float)$row['jumlah'],0,',','.') ?>">
        </div>
    </div>
    <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"><?= sanitize($row['keterangan']) ?></textarea></div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Update</button>
    <a href="<?= base_url('frontend/infaq/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
