<?php
// backend/controllers/JadwalImamController.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/JadwalImam.php';
cek_login();

$model = new JadwalImam($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $d = [
            'tanggal'      => sanitize($_POST['tanggal'] ?? ''),
            'waktu_sholat' => sanitize($_POST['waktu_sholat'] ?? ''),
            'imam_id'      => (int)($_POST['imam_id'] ?? 0),
        ];
        $model->create($d);
        flash('success','Jadwal imam ditambahkan');
        redirect('frontend/jadwal_imam/index.php');
        break;
    case 'update':
        $id = (int)$_POST['id'];
        $d = [
            'tanggal'      => sanitize($_POST['tanggal'] ?? ''),
            'waktu_sholat' => sanitize($_POST['waktu_sholat'] ?? ''),
            'imam_id'      => (int)($_POST['imam_id'] ?? 0),
        ];
        $model->update($id,$d);
        flash('success','Jadwal imam diperbarui');
        redirect('frontend/jadwal_imam/index.php');
        break;
    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $model->delete($id);
        flash('success','Jadwal imam dihapus');
        redirect('frontend/jadwal_imam/index.php');
        break;
    default:
        redirect('frontend/jadwal_imam/index.php');
}
