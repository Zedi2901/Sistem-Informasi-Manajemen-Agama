<?php
$pageTitle='Edit Pengeluaran';
require_once __DIR__ . '/../layouts/header.php';
require_role('bendahara');
require_once __DIR__ . '/../../backend/models/Pengeluaran.php';
$m = new Pengeluaran($conn);
$id = (int)($_GET['id'] ?? 0);
$row = $m->find($id);
if (!$row) { flash('error','Data tidak ditemukan'); redirect('frontend/pengeluaran/index.php'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/pengeluaran/edit.php?id='.$id); }
    $d = ['tanggal'=>$_POST['tanggal'],'jumlah'=>(float)$_POST['jumlah'],'kategori'=>trim($_POST['kategori']??''),'keterangan'=>trim($_POST['keterangan']??'')];
    $m->update($id,$d);
    log_activity('update','pengeluaran','Edit pengeluaran id '.$id);
    flash('success','Diperbarui.'); redirect('frontend/pengeluaran/index.php');
}
?>
<div class="card"><div class="card-header"><i class="fas fa-pen text-success"></i> Edit Pengeluaran</div>
<div class="card-body"><form method="POST" class="row g-3"><?= csrf_field() ?>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= sanitize($row['tanggal']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Kategori</label><input name="kategori" class="form-control" value="<?= sanitize($row['kategori']) ?>"></div>
    <div class="col-md-4"><label class="form-label">Jumlah</label><input type="number" name="jumlah" class="form-control" value="<?= $row['jumlah'] ?>" required></div>
    <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3"><?= sanitize($row['keterangan']) ?></textarea></div>
    <div class="col-12"><button class="btn btn-primary-app">Update</button> <a href="<?= base_url('frontend/pengeluaran/index.php') ?>" class="btn btn-light">Batal</a></div>
</form></div></div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
