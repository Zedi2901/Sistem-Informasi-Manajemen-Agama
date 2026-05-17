<?php
// frontend/dashboard/index.php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../backend/models/Pengurus.php';
require_once __DIR__ . '/../../backend/models/JadwalImam.php';
require_once __DIR__ . '/../../backend/models/Pengajian.php';
require_once __DIR__ . '/../../backend/models/Infaq.php';
require_once __DIR__ . '/../../backend/models/Pengeluaran.php';
require_once __DIR__ . '/../../backend/models/Absensi.php';
require_once __DIR__ . '/../../backend/models/User.php';

$pengurus     = new Pengurus($conn);
$jadwalImam   = new JadwalImam($conn);
$pengajian    = new Pengajian($conn);
$infaq        = new Infaq($conn);
$pengeluaran  = new Pengeluaran($conn);
$absensi      = new Absensi($conn);
$userModel    = new User($conn);

$totalPengurus   = $pengurus->count();
$totalPengajian  = $pengajian->count();
$totalInfaq      = $infaq->totalAll();
$totalPengeluar  = $pengeluaran->totalAll();
$totalAbsensi    = $absensi->totalAll();
$userAktif       = $userModel->countAktif();

// trend bulan ini vs bulan lalu (infaq)
$thisMonth = $infaq->totalBulanIni();
$prevQ = $conn->query("SELECT COALESCE(SUM(jumlah),0) t FROM infaq WHERE tanggal >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01') AND tanggal < DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetch_assoc();
$lastMonth = (float)$prevQ['t'];
$trendInfaq = $lastMonth>0 ? (($thisMonth - $lastMonth)/$lastMonth)*100 : ($thisMonth>0 ? 100 : 0);

$imamHariIni  = $jadwalImam->today();
$pengajianMD  = $pengajian->upcoming(5);
$recentAbsen  = $absensi->recent(8);
?>
<div class="row g-3">
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-green">
            <div><div class="label">Pengurus</div><div class="value"><?= $totalPengurus ?></div></div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-blue">
            <div><div class="label">Pengajian</div><div class="value"><?= $totalPengajian ?></div></div>
            <div class="icon"><i class="fas fa-book-quran"></i></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-teal">
            <div><div class="label">Total Infaq</div><div class="value" style="font-size:1.1rem"><?= rupiah($totalInfaq) ?></div>
                <span class="trend <?= $trendInfaq>=0?'up':'down' ?>"><i class="fas fa-arrow-<?= $trendInfaq>=0?'up':'down' ?>"></i> <?= number_format(abs($trendInfaq),1) ?>% MoM</span>
            </div>
            <div class="icon"><i class="fas fa-hand-holding-dollar"></i></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-red">
            <div><div class="label">Pengeluaran</div><div class="value" style="font-size:1.1rem"><?= rupiah($totalPengeluar) ?></div></div>
            <div class="icon"><i class="fas fa-money-bill-trend-up"></i></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-orange">
            <div><div class="label">Absensi</div><div class="value"><?= $totalAbsensi ?></div></div>
            <div class="icon"><i class="fas fa-qrcode"></i></div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card stat-purple">
            <div><div class="label">User Aktif</div><div class="value"><?= $userAktif ?></div></div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-line text-success"></i> Pemasukan & Pengeluaran (12 bulan)</div>
            <div class="card-body"><canvas id="chartKeuangan" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-calendar-day text-success"></i> Kegiatan / Bulan</div>
            <div class="card-body"><canvas id="chartKegiatan" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-users-line text-success"></i> Kehadiran Pengajian Terakhir</div>
            <div class="card-body"><canvas id="chartAbsen" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-book-quran text-success"></i> Pengajian Terdekat</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Tema</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if (empty($pengajianMD)): ?>
                        <tr><td colspan="2"><div class="empty-state"><i class="fas fa-calendar-xmark"></i><div>Belum ada pengajian terjadwal</div></div></td></tr>
                    <?php else: foreach ($pengajianMD as $p): ?>
                        <tr><td><?= sanitize($p['tema_pengajian']) ?><div class="text-muted small"><?= sanitize($p['pemateri']) ?></div></td><td><?= format_tanggal($p['tanggal']) ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-mosque text-success"></i> Jadwal Imam Hari Ini</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Waktu Sholat</th><th>Imam</th></tr></thead>
                    <tbody>
                    <?php if (empty($imamHariIni)): ?>
                        <tr><td colspan="2"><div class="empty-state"><i class="fas fa-moon"></i><div>Belum ada jadwal hari ini</div></div></td></tr>
                    <?php else: foreach ($imamHariIni as $j): ?>
                        <tr><td><strong><?= $j['waktu_sholat'] ?></strong></td><td><?= sanitize($j['imam'] ?? '-') ?></td></tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-bolt text-success"></i> Absensi Terbaru</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Nama</th><th>Acara</th><th>Waktu</th></tr></thead>
                    <tbody>
                    <?php if (empty($recentAbsen)): ?>
                        <tr><td colspan="3"><div class="empty-state"><i class="fas fa-qrcode"></i><div>Belum ada absensi</div></div></td></tr>
                    <?php else: foreach ($recentAbsen as $a): ?>
                        <tr>
                            <td><?= sanitize($a['nama']) ?><div class="text-muted small"><?= sanitize($a['no_hp'] ?? '-') ?></div></td>
                            <td><?= sanitize($a['tema_pengajian'] ?? '-') ?></td>
                            <td class="small text-muted"><?= date('d M H:i', strtotime($a['waktu_hadir'])) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(async function(){
    const res = await fetch('<?= base_url('backend/api/v1/dashboard_stats.php') ?>');
    const data = await res.json();

    const optBase = {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ position:'bottom', labels:{ usePointStyle:true, padding:12 } } },
        scales:{ y:{ beginAtZero:true, ticks:{ callback:v=>v>=1000?(v/1000)+'k':v } } }
    };

    new Chart(document.getElementById('chartKeuangan'), {
        type:'line',
        data:{
            labels: data.bulan,
            datasets:[
                { label:'Pemasukan (Infaq)', data:data.infaq, borderColor:'#059669', backgroundColor:'rgba(16,185,129,.15)', tension:.4, fill:true, pointRadius:3 },
                { label:'Pengeluaran',       data:data.pengeluaran, borderColor:'#ef4444', backgroundColor:'rgba(239,68,68,.12)', tension:.4, fill:true, pointRadius:3 }
            ]
        }, options: optBase
    });

    new Chart(document.getElementById('chartKegiatan'), {
        type:'doughnut',
        data:{
            labels: data.kegiatan.labels,
            datasets:[{ data:data.kegiatan.values, backgroundColor:['#10b981','#3b82f6','#8b5cf6','#f59e0b','#14b8a6','#ef4444'], borderWidth:0 }]
        },
        options:{ responsive:true, maintainAspectRatio:false, cutout:'60%', plugins:{ legend:{ position:'bottom' } } }
    });

    new Chart(document.getElementById('chartAbsen'), {
        type:'bar',
        data:{
            labels: data.absensi.labels,
            datasets:[{ label:'Jumlah Hadir', data:data.absensi.values, backgroundColor:'rgba(16,185,129,.85)', borderRadius:8 }]
        }, options: optBase
    });
})();
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
