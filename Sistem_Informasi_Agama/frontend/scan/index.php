<?php
// frontend/scan/index.php — halaman publik untuk jamaah scan & isi absensi
require_once __DIR__ . '/../../backend/config/koneksi.php';
require_once __DIR__ . '/../../backend/helpers/functions.php';
session_start();

require_once __DIR__ . '/../../backend/models/Pengajian.php';
$model = new Pengajian($conn);

$token = trim($_GET['token'] ?? '');
$event = $token ? $model->findByToken($token) : null;

$msg = ''; $msgType = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && $event) {
    if (($event['status'] ?? 'open') !== 'open') {
        $msg='Absensi untuk acara ini sudah ditutup.'; $msgType='error';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $hp   = trim($_POST['no_hp'] ?? '');
        if ($nama === '' || mb_strlen($nama) > 100) {
            $msg='Nama wajib diisi (max 100 karakter).'; $msgType='error';
        } else {
            require_once __DIR__ . '/../../backend/models/Absensi.php';
            $ok = (new Absensi($conn))->create([
                'pengajian_id'=>$event['id'],
                'nama'=>$nama, 'no_hp'=>$hp, 'status'=>'hadir',
                'ip_address'=>$_SERVER['REMOTE_ADDR'] ?? null,
            ]);
            if ($ok) { $msg='Alhamdulillah, absensi tercatat. Jazakumullah khairan.'; $msgType='success'; }
            else     { $msg='Anda sudah absen untuk acara ini.'; $msgType='error'; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Absensi Pengajian</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('frontend/assets/css/style.css') ?>">
</head>
<body class="login-page">
<div class="login-card scan-wrap" style="max-width:460px">
    <div class="brand text-center">
        <i class="fas fa-mosque"></i>
        <h1>Absensi Pengajian</h1>
        <?php if ($event): ?>
            <p class="sub mb-0"><strong><?= sanitize($event['tema_pengajian']) ?></strong></p>
            <p class="sub small"><?= format_tanggal($event['tanggal']) ?> · <?= substr($event['waktu'],0,5) ?> · <?= sanitize($event['lokasi']) ?></p>
        <?php else: ?>
            <p class="sub">Scan QR Code untuk absensi.</p>
        <?php endif; ?>
    </div>

    <?php if ($msg): ?>
        <div class="alert <?= $msgType==='success'?'alert-success':'alert-danger' ?>" style="border-radius:12px"><?= sanitize($msg) ?></div>
    <?php endif; ?>

    <?php if (!$token || !$event): ?>
        <div id="qr-reader" style="width:100%"></div>
        <p class="text-center text-muted small mt-3">Arahkan kamera ke QR Code pengajian.</p>
        <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.10/html5-qrcode.min.js"></script>
        <script>
            const reader = new Html5Qrcode('qr-reader');
            reader.start({ facingMode:'environment' }, { fps:10, qrbox:{width:240,height:240} }, (decoded)=>{
                reader.stop().then(()=>{ window.location.href = decoded; });
            }).catch(e=>{ document.getElementById('qr-reader').innerHTML='<div class="alert alert-warning">Kamera tidak tersedia. Pastikan izin diberikan.</div>'; });
        </script>
    <?php elseif ($msgType !== 'success'): ?>
        <form method="POST">
            <div class="mb-3"><label class="form-label">Nama Lengkap</label>
                <input name="nama" class="form-control" required maxlength="100" autofocus>
            </div>
            <div class="mb-3"><label class="form-label">No HP <span class="text-muted small">(opsional)</span></label>
                <input name="no_hp" class="form-control" maxlength="20" inputmode="tel">
            </div>
            <button class="btn btn-primary-app w-100"><i class="fas fa-check-circle me-1"></i> Catat Kehadiran</button>
        </form>
    <?php else: ?>
        <div class="text-center mt-3"><i class="fas fa-circle-check" style="font-size:3rem;color:var(--emerald-500)"></i></div>
    <?php endif; ?>

    <p class="text-center text-muted small mt-4 mb-0">&copy; <?= date('Y') ?> SI Musholla</p>
</div>
</body>
</html>
