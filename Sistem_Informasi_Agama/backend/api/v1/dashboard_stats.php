<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../helpers/auth_helper.php';
header('Content-Type: application/json');
cek_login();

require_once __DIR__ . '/../../models/Infaq.php';
require_once __DIR__ . '/../../models/Pengeluaran.php';
require_once __DIR__ . '/../../models/Absensi.php';

$infaq = new Infaq($conn);
$pengeluaran = new Pengeluaran($conn);
$absensi = new Absensi($conn);

// 12 bulan terakhir
$bulanLabels = [];
$mapMonths = [];
for ($i=11; $i>=0; $i--) {
    $ym = date('Y-m', strtotime("-$i month"));
    $bulanLabels[] = date('M Y', strtotime($ym.'-01'));
    $mapMonths[$ym] = 0;
}
$infaqMonthly = $mapMonths; $pengMonthly = $mapMonths; $kegMonthly = $mapMonths;

$rs = $conn->query("SELECT DATE_FORMAT(tanggal,'%Y-%m') ym, SUM(jumlah) t FROM infaq WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY ym");
while ($r=$rs->fetch_assoc()) if (isset($infaqMonthly[$r['ym']])) $infaqMonthly[$r['ym']] = (float)$r['t'];

$rs = $conn->query("SELECT DATE_FORMAT(tanggal,'%Y-%m') ym, SUM(jumlah) t FROM pengeluaran WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY ym");
while ($r=$rs->fetch_assoc()) if (isset($pengMonthly[$r['ym']])) $pengMonthly[$r['ym']] = (float)$r['t'];

$rs = $conn->query("SELECT DATE_FORMAT(tanggal,'%Y-%m') ym, COUNT(*) c FROM pengajian WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY ym");
while ($r=$rs->fetch_assoc()) if (isset($kegMonthly[$r['ym']])) $kegMonthly[$r['ym']] = (int)$r['c'];

// Absensi by pengajian terakhir
$trend = $absensi->trendByEvent(8);
$absenLabels = array_map(fn($t)=>date('d/m', strtotime($t['tanggal'])).' · '.mb_strimwidth($t['tema_pengajian'],0,16,'…'), $trend);
$absenValues = array_map(fn($t)=>(int)$t['jml'], $trend);

echo json_encode([
    'bulan' => $bulanLabels,
    'infaq' => array_values($infaqMonthly),
    'pengeluaran' => array_values($pengMonthly),
    'kegiatan' => [
        'labels' => $bulanLabels,
        'values' => array_values($kegMonthly),
    ],
    'absensi' => [
        'labels' => $absenLabels,
        'values' => $absenValues,
    ],
]);
