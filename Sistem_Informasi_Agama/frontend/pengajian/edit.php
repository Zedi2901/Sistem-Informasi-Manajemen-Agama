<?php
$pageTitle = 'Edit Pengajian';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengajian.php';
$id = (int)($_GET['id'] ?? 0);
$row = (new Pengajian($conn))->find($id);
if (!$row) { flash('error','Data tidak ditemukan'); redirect('frontend/pengajian/index.php'); }
?>
<div class="card"><div class="card-header"><i class="fas fa-edit text-success"></i> Edit Pengajian</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/PengajianController.php?action=update') ?>">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <div class="mb-3"><label class="form-label">Tema Pengajian</label><input name="tema_pengajian" class="form-control" required value="<?= sanitize($row['tema_pengajian']) ?>"></div>
    <div class="mb-3"><label class="form-label">Pemateri</label><input name="pemateri" class="form-control" required value="<?= sanitize($row['pemateri']) ?>"></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= $row['tanggal'] ?>"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Waktu</label><input type="time" name="waktu" class="form-control" required value="<?= $row['waktu'] ?>"></div>
    </div>
    <div class="mb-3"><label class="form-label">Lokasi</label><input name="lokasi" class="form-control" value="<?= sanitize($row['lokasi']) ?>"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= sanitize($row['deskripsi']) ?></textarea></div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Update</button>
    <a href="<?= base_url('frontend/pengajian/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
