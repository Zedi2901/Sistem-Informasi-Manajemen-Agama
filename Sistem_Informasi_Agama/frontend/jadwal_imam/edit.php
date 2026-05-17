<?php
$pageTitle = 'Edit Jadwal Imam';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/JadwalImam.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
$id = (int)($_GET['id'] ?? 0);
$row = (new JadwalImam($conn))->find($id);
if (!$row) { flash('error','Data tidak ditemukan'); redirect('frontend/jadwal_imam/index.php'); }
$pengurus = (new Pengurus($conn))->all();
$waktu = ['Subuh','Dzuhur','Ashar','Maghrib','Isya'];
?>
<div class="card"><div class="card-header"><i class="fas fa-edit text-success"></i> Edit Jadwal Imam</div>
<div class="card-body">
<form method="POST" action="<?= base_url('backend/controllers/JadwalImamController.php?action=update') ?>">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= $row['tanggal'] ?>"></div>
    <div class="mb-3"><label class="form-label">Waktu Sholat</label>
        <select name="waktu_sholat" class="form-select" required>
            <?php foreach($waktu as $w): ?><option value="<?= $w ?>" <?= $w==$row['waktu_sholat']?'selected':'' ?>><?= $w ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3"><label class="form-label">Imam Bertugas</label>
        <select name="imam_id" class="form-select" required>
            <?php foreach($pengurus as $p): ?><option value="<?= $p['id'] ?>" <?= $p['id']==$row['imam_id']?'selected':'' ?>><?= sanitize($p['nama_pengurus']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Update</button>
    <a href="<?= base_url('frontend/jadwal_imam/index.php') ?>" class="btn btn-secondary">Batal</a>
</form>
</div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
