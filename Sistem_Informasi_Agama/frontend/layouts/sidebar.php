<?php
// frontend/layouts/sidebar.php
$current = basename(dirname($_SERVER['PHP_SELF']));

$menus = [
    'main' => [
        ['key'=>'dashboard',    'icon'=>'fa-gauge-high',          'label'=>'Dashboard',     'url'=>'frontend/dashboard/index.php'],
    ],
    'Kegiatan' => [
        ['key'=>'pengurus',     'icon'=>'fa-users',               'label'=>'Pengurus',      'url'=>'frontend/pengurus/index.php'],
        ['key'=>'jadwal_imam',  'icon'=>'fa-mosque',              'label'=>'Jadwal Imam',   'url'=>'frontend/jadwal_imam/index.php'],
        ['key'=>'jadwal_adzan', 'icon'=>'fa-volume-high',         'label'=>'Jadwal Adzan',  'url'=>'frontend/jadwal_adzan/index.php'],
        ['key'=>'pengajian',    'icon'=>'fa-book-quran',          'label'=>'Pengajian',     'url'=>'frontend/pengajian/index.php'],
        ['key'=>'absensi',      'icon'=>'fa-qrcode',              'label'=>'Absensi QR',    'url'=>'frontend/absensi/index.php'],
    ],
    'Keuangan' => [
        ['key'=>'infaq',        'icon'=>'fa-hand-holding-dollar', 'label'=>'Data Infaq',    'url'=>'frontend/infaq/index.php'],
        ['key'=>'pengeluaran',  'icon'=>'fa-money-bill-trend-up', 'label'=>'Pengeluaran',   'url'=>'frontend/pengeluaran/index.php'],
        ['key'=>'laporan',      'icon'=>'fa-file-invoice-dollar', 'label'=>'Laporan Infaq', 'url'=>'frontend/infaq/laporan.php'],
    ],
    'Sistem' => [
        ['key'=>'users',        'icon'=>'fa-user-gear',           'label'=>'Manajemen User','url'=>'frontend/users/index.php'],
        ['key'=>'activity',     'icon'=>'fa-clock-rotate-left',   'label'=>'Log Aktivitas', 'url'=>'frontend/users/activity.php'],
        ['key'=>'profile',      'icon'=>'fa-id-badge',            'label'=>'Profil Saya',   'url'=>'frontend/profile/index.php'],
    ],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-mosque"></i>
        <span>SI Musholla</span>
    </div>
    <?php foreach ($menus as $section => $items):
        // filter by role
        $visible = array_filter($items, fn($m) => can_see_menu($m['key']));
        if (empty($visible)) continue;
    ?>
        <?php if ($section !== 'main'): ?>
            <div class="sidebar-section"><?= htmlspecialchars($section) ?></div>
        <?php endif; ?>
        <ul class="sidebar-menu">
            <?php foreach ($visible as $m): ?>
                <li class="<?= $current === $m['key'] || basename($_SERVER['PHP_SELF'],'.php') === $m['key'] ? 'active' : '' ?>">
                    <a href="<?= base_url($m['url']) ?>">
                        <i class="fas <?= $m['icon'] ?>"></i> <?= $m['label'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</aside>
