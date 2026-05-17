<?php
// backend/controllers/PengajianController.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Pengajian.php';
cek_login();

$model = new Pengajian($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $d = [
            'tema_pengajian' => sanitize($_POST['tema_pengajian'] ?? ''),
            'pemateri'       => sanitize($_POST['pemateri'] ?? ''),
            'tanggal'        => sanitize($_POST['tanggal'] ?? ''),
            'waktu'          => sanitize($_POST['waktu'] ?? ''),
            'lokasi'         => sanitize($_POST['lokasi'] ?? ''),
            'deskripsi'      => sanitize($_POST['deskripsi'] ?? ''),
        ];
        $model->create($d);
        flash('success','Pengajian ditambahkan');
        redirect('frontend/pengajian/index.php');
        break;
    case 'update':
        $id = (int)$_POST['id'];
        $d = [
            'tema_pengajian' => sanitize($_POST['tema_pengajian'] ?? ''),
            'pemateri'       => sanitize($_POST['pemateri'] ?? ''),
            'tanggal'        => sanitize($_POST['tanggal'] ?? ''),
            'waktu'          => sanitize($_POST['waktu'] ?? ''),
            'lokasi'         => sanitize($_POST['lokasi'] ?? ''),
            'deskripsi'      => sanitize($_POST['deskripsi'] ?? ''),
        ];
        $model->update($id,$d);
        flash('success','Pengajian diperbarui');
        redirect('frontend/pengajian/index.php');
        break;
    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $model->delete($id);
        flash('success','Pengajian dihapus');
        redirect('frontend/pengajian/index.php');
        break;
    default:
        redirect('frontend/pengajian/index.php');
}
