<?php
$pageTitle = 'Tambah Jadwal Imam';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
$pengurus = (new Pengurus($conn))->all();
$waktu = ['Subuh','Dzuhur','Ashar','Maghrib','Isya'];
?>
<div class="card"><div class="card-header"><i class="fas fa-mosque text-success"></i> Tambah Jadwal Imam</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/JadwalImamController.php?action=create') ?>">
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>"></div>
    <div class="mb-3"><label class="form-label">Waktu Sholat</label>
        <select name="waktu_sholat" class="form-select" required>
            <option value="">-- Pilih --</option>
            <?php foreach($waktu as $w): ?><option value="<?= $w ?>"><?= $w ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3"><label class="form-label">Imam Bertugas</label>
        <select name="imam_id" class="form-select" required>
            <option value="">-- Pilih Imam --</option>
            <?php foreach($pengurus as $p): ?><option value="<?= $p['id'] ?>"><?= sanitize($p['nama_pengurus']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Simpan</button>
    <a href="<?= base_url('frontend/jadwal_imam/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
