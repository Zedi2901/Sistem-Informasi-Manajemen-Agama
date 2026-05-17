<?php
$pageTitle = 'Tambah Pengurus';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Jabatan.php';
$jabatan = (new Jabatan($conn))->all();
?>
<div class="card">
    <div class="card-header"><i class="fas fa-user-plus text-success"></i> Tambah Pengurus</div>
    <div class="card-body">
        <form method="POST" action="<?= base_url('backend/controllers/PengurusController.php?action=create') ?>">
            <div class="mb-3"><label class="form-label">Nama Pengurus</label><input name="nama_pengurus" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Jabatan</label>
                <select name="jabatan_id" class="form-select" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <?php foreach($jabatan as $j): ?>
                        <option value="<?= $j['id'] ?>"><?= sanitize($j['nama_jabatan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3"><label class="form-label">No HP</label><input name="no_hp" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Periode Jabatan</label><input name="periode_jabatan" class="form-control" placeholder="contoh: 2024-2026"></div>
            <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="3"></textarea></div>
            <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= base_url('frontend/pengurus/index.php') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
