<?php
$pageTitle = 'Edit Pengurus';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
require_once __DIR__ . '/../../backend/models/Jabatan.php';
$id = (int)($_GET['id'] ?? 0);
$row = (new Pengurus($conn))->find($id);
if (!$row) { flash('error','Data tidak ditemukan'); redirect('frontend/pengurus/index.php'); }
$jabatan = (new Jabatan($conn))->all();
?>
<div class="card">
    <div class="card-header"><i class="fas fa-user-edit text-success"></i> Edit Pengurus</div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('backend/controllers/PengurusController.php?action=update') ?>">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="mb-3"><label class="form-label">Nama Pengurus</label><input name="nama_pengurus" class="form-control" required value="<?= sanitize($row['nama_pengurus']) ?>"></div>
            <div class="mb-3"><label class="form-label">Jabatan</label>
                <select name="jabatan_id" class="form-select" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <?php foreach($jabatan as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $j['id']==$row['jabatan_id']?'selected':'' ?>><?= sanitize($j['nama_jabatan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="<?= sanitize($row['no_hp']) ?>"></div>
            <div class="mb-3"><label class="form-label">Periode Jabatan</label><input name="periode_jabatan" class="form-control" value="<?= sanitize($row['periode_jabatan']) ?>"></div>
            <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3"><?= sanitize($row['alamat']) ?></textarea></div>
            <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Update</button>
            <a href="<?= base_url('frontend/pengurus/index.php') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
