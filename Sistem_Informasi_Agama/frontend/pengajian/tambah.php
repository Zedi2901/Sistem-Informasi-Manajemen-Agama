<?php
$pageTitle = 'Tambah Pengajian';
require_once __DIR__ . '/../layouts/header.php';
?>
<div class="card"><div class="card-header"><i class="fas fa-book-quran text-success"></i> Tambah Pengajian</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/PengajianController.php?action=create') ?>">
    <div class="mb-3"><label class="form-label">Tema Pengajian</label><input name="tema_pengajian" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Pemateri</label><input name="pemateri" class="form-control" required></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Waktu</label><input type="time" name="waktu" class="form-control" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Lokasi</label><input name="lokasi" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"></textarea></div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Simpan</button>
    <a href="<?= base_url('frontend/pengajian/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
