<?php
$pageTitle='Tambah Pengeluaran';
require_once __DIR__ . '/../layouts/header.php';
require_role('bendahara');
require_once __DIR__ . '/../../backend/models/Pengeluaran.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/pengeluaran/tambah.php'); }
    $d = [
        'tanggal' => $_POST['tanggal'] ?? date('Y-m-d'),
        'jumlah'  => (float)($_POST['jumlah'] ?? 0),
        'kategori'=> trim($_POST['kategori'] ?? ''),
        'keterangan'=> trim($_POST['keterangan'] ?? ''),
        'petugas_input' => $u['id'],
    ];
    (new Pengeluaran($conn))->create($d);
    log_activity('create','pengeluaran','Tambah pengeluaran '.$d['jumlah']);
    flash('success','Pengeluaran ditambahkan.');
    redirect('frontend/pengeluaran/index.php');
}
?>
<div class="card"><div class="card-header"><i class="fas fa-plus text-success"></i> Tambah Pengeluaran</div>
<div class="card-body"><form method="POST" class="row g-3"><?= csrf_field() ?>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?=date('Y-m-d')?>" required></div>
    <div class="col-md-4"><label class="form-label">Kategori</label><input name="kategori" class="form-control" placeholder="contoh: Operasional, Kebersihan"></div>
    <div class="col-md-4"><label class="form-label">Jumlah (Rp)</label><input type="number" name="jumlah" class="form-control" min="0" step="100" required></div>
    <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3"></textarea></div>
    <div class="col-12"><button class="btn btn-primary-app"><i class="fas fa-save me-1"></i> Simpan</button>
    <a href="<?= base_url('frontend/pengeluaran/index.php') ?>" class="btn btn-light">Batal</a></div>
</form></div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
