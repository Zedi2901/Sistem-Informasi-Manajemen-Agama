<?php
// backend/helpers/auth_helper.php
if (session_status() === PHP_SESSION_NONE) session_start();

function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . base_url('frontend/auth/login.php'));
        exit;
    }
}

function user() {
    return [
        'id'       => $_SESSION['user_id']      ?? null,
        'username' => $_SESSION['username']     ?? null,
        'nama'     => $_SESSION['nama_lengkap'] ?? null,
        'email'    => $_SESSION['email']        ?? null,
        'role'     => $_SESSION['role']         ?? null,
    ];
}

/** Daftar role yang valid */
function all_roles() {
    return ['admin','ketua','bendahara','sekretaris'];
}

function role_label($r) {
    return [
        'admin' => 'Administrator',
        'ketua' => 'Ketua DKM',
        'bendahara' => 'Bendahara',
        'sekretaris' => 'Sekretaris',
    ][$r] ?? ucfirst($r);
}

/**
 * Cek apakah user saat ini punya salah satu role dari $roles.
 * $roles boleh string atau array.
 */
function has_role($roles) {
    $current = $_SESSION['role'] ?? null;
    if (!$current) return false;
    if ($current === 'admin') return true; // admin selalu full akses
    if (is_string($roles)) $roles = [$roles];
    return in_array($current, $roles, true);
}

/** Middleware: redirect kalau user tidak punya role yang dibutuhkan */
function require_role($roles) {
    cek_login();
    if (!has_role($roles)) {
        flash('error', 'Anda tidak punya akses ke halaman tersebut.');
        header('Location: ' . base_url('frontend/dashboard/index.php'));
        exit;
    }
}

/**
 * Apakah role saat ini boleh melihat menu sidebar tertentu.
 * Dipakai oleh sidebar.php
 */
function can_see_menu($key) {
    $role = $_SESSION['role'] ?? null;
    if ($role === 'admin') return true;
    $map = [
        'dashboard'     => ['admin','ketua','bendahara','sekretaris'],
        'pengurus'      => ['admin','ketua','sekretaris'],
        'jadwal_imam'   => ['admin','ketua','sekretaris'],
        'jadwal_adzan'  => ['admin','ketua','sekretaris'],
        'pengajian'     => ['admin','ketua','sekretaris'],
        'absensi'       => ['admin','ketua','sekretaris'],
        'infaq'         => ['admin','ketua','bendahara'],
        'pengeluaran'   => ['admin','ketua','bendahara'],
        'laporan'       => ['admin','ketua','bendahara'],
        'users'         => ['admin'],
        'activity'      => ['admin'],
        'profile'       => ['admin','ketua','bendahara','sekretaris'],
    ];
    return in_array($role, $map[$key] ?? [], true);
}

/** Tulis activity log. Aman dipanggil kapan saja. */
function log_activity($aksi, $modul = null, $deskripsi = null, $userId = null) {
    global $conn;
    if (!$conn) return;
    $uid = $userId ?? ($_SESSION['user_id'] ?? null);
    $ip  = $_SERVER['REMOTE_ADDR']     ?? null;
    $ua  = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
    $stmt = $conn->prepare("INSERT INTO user_activity_log (user_id, aksi, modul, deskripsi, ip_address, user_agent) VALUES (?,?,?,?,?,?)");
    if (!$stmt) return;
    $stmt->bind_param('isssss', $uid, $aksi, $modul, $deskripsi, $ip, $ua);
    @$stmt->execute();
}

/** CSRF helper sederhana */
function csrf_token() {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_check() {
    $t = $_POST['_csrf'] ?? '';
    return hash_equals($_SESSION['_csrf'] ?? '', $t);
}
function csrf_field() {
    return '<input type="hidden" name="_csrf" value="'.csrf_token().'">';
}
