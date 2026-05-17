<?php
$pageTitle='QR Code Absensi';
require_once __DIR__ . '/../layouts/header.php';
require_role(['sekretaris','ketua']);
require_once __DIR__ . '/../../backend/models/Pengajian.php';
$pmodel = new Pengajian($conn);
$id = (int)($_GET['id'] ?? 0);
$row = $pmodel->find($id);
if (!$row) { flash('error','Pengajian tidak ditemukan'); redirect('frontend/absensi/index.php'); }

if (isset($_GET['regenerate']) && has_role('sekretaris')) {
    $t = $pmodel->regenerateToken($id);
    log_activity('update','absensi','Regenerate QR token pengajian #'.$id);
    flash('success','QR baru di-generate.');
    redirect('frontend/absensi/qr.php?id='.$id);
}

$scanUrl = base_url('frontend/scan/index.php?token=' . urlencode($row['qr_token']));
?>
<div class="row g-3">
<div class="col-lg-5">
    <div class="card text-center">
        <div class="card-header justify-content-center"><i class="fas fa-qrcode text-success"></i> QR Absensi</div>
        <div class="card-body">
            <div class="qr-box">
                <div class="qr-title"><?= sanitize($row['tema_pengajian']) ?></div>
                <div id="qr"></div>
                <canvas id="qrCanvas" style="display:none"></canvas>
                <div class="qr-sub"><?= format_tanggal($row['tanggal']) ?> · <?= substr($row['waktu'],0,5) ?></div>
                <div class="qr-sub"><?= sanitize($row['lokasi']) ?></div>
            </div>
            <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
                <button class="btn btn-primary-app btn-sm" onclick="dl('png')"><i class="fas fa-download me-1"></i> PNG</button>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i> Cetak</button>
                <?php if (has_role('sekretaris')): ?>
                <a href="?id=<?= $id ?>&regenerate=1" onclick="return confirm('Generate ulang? QR lama akan tidak berlaku.')" class="btn btn-outline-warning btn-sm"><i class="fas fa-rotate me-1"></i> Refresh QR</a>
                <?php endif; ?>
            </div>
            <p class="text-muted small mt-3 mb-0">Jamaah scan QR ini menggunakan kamera HP, lalu mengisi nama. Tidak perlu login.</p>
        </div>
    </div>
</div>
<div class="col-lg-7">
    <div class="card">
        <div class="card-header"><i class="fas fa-info-circle text-success"></i> Detail Acara</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Tema</dt><dd class="col-sm-8"><?= sanitize($row['tema_pengajian']) ?></dd>
                <dt class="col-sm-4">Pemateri</dt><dd class="col-sm-8"><?= sanitize($row['pemateri']) ?></dd>
                <dt class="col-sm-4">Tanggal & Waktu</dt><dd class="col-sm-8"><?= format_tanggal($row['tanggal']) ?> · <?= substr($row['waktu'],0,5) ?></dd>
                <dt class="col-sm-4">Lokasi</dt><dd class="col-sm-8"><?= sanitize($row['lokasi']) ?></dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge-status <?= $row['status']??'open' ?>"><?= ucfirst($row['status']??'open') ?></span></dd>
                <dt class="col-sm-4">Link Scan</dt>
                <dd class="col-sm-8"><a href="<?= $scanUrl ?>" target="_blank" class="small text-break"><?= sanitize($scanUrl) ?></a></dd>
            </dl>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
const scanUrl = <?= json_encode($scanUrl) ?>;
QRCode.toCanvas(document.getElementById('qrCanvas'), scanUrl, { width: 280, margin: 1, color:{ dark:'#065f46', light:'#ffffff' } }, function(err){
    if (err) return console.error(err);
    const img = new Image();
    img.src = document.getElementById('qrCanvas').toDataURL('image/png');
    img.style.width='100%'; img.style.maxWidth='280px';
    document.getElementById('qr').appendChild(img);
});
function dl(){
    const url = document.getElementById('qrCanvas').toDataURL('image/png');
    const a = document.createElement('a'); a.href=url; a.download='qr-absensi-<?= $id ?>.png'; a.click();
}
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
