<?php
$pageTitle = 'Tambah Infaq';
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="card"><div class="card-header"><i class="fas fa-hand-holding-dollar text-success"></i> Tambah Data Infaq</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/InfaqController.php?action=create') ?>">
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
    <div class="mb-3"><label class="form-label">Jumlah (Rp)</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" name="jumlah" class="form-control input-rupiah" required placeholder="0">
        </div>
    </div>
    <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Simpan</button>
    <a href="<?= base_url('frontend/infaq/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
