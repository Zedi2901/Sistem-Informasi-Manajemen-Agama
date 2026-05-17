<?php
// backend/controllers/JadwalAdzanController.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/JadwalAdzan.php';
cek_login();

$model = new JadwalAdzan($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $d = [
            'tanggal'      => sanitize($_POST['tanggal'] ?? ''),
            'waktu_sholat' => sanitize($_POST['waktu_sholat'] ?? ''),
            'muadzin_id'   => (int)($_POST['muadzin_id'] ?? 0),
            'jam_adzan'    => sanitize($_POST['jam_adzan'] ?? ''),
        ];
        $model->create($d);
        flash('success','Jadwal adzan ditambahkan');
        redirect('frontend/jadwal_adzan/index.php');
        break;
    case 'update':
        $id = (int)$_POST['id'];
        $d = [
            'tanggal'      => sanitize($_POST['tanggal'] ?? ''),
            'waktu_sholat' => sanitize($_POST['waktu_sholat'] ?? ''),
            'muadzin_id'   => (int)($_POST['muadzin_id'] ?? 0),
            'jam_adzan'    => sanitize($_POST['jam_adzan'] ?? ''),
        ];
        $model->update($id,$d);
        flash('success','Jadwal adzan diperbarui');
        redirect('frontend/jadwal_adzan/index.php');
        break;
    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $model->delete($id);
        flash('success','Jadwal adzan dihapus');
        redirect('frontend/jadwal_adzan/index.php');
        break;
    default:
        redirect('frontend/jadwal_adzan/index.php');
}
