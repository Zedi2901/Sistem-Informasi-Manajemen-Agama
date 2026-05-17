<?php
// backend/controllers/InfaqController.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Infaq.php';
cek_login();

$model = new Infaq($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $d = [
            'tanggal'        => sanitize($_POST['tanggal'] ?? ''),
            'jumlah'         => (float)str_replace(['.', ','], ['','.'], $_POST['jumlah'] ?? '0'),
            'keterangan'     => sanitize($_POST['keterangan'] ?? ''),
            'petugas_input'  => $_SESSION['user_id'],
        ];
        $model->create($d);
        flash('success','Data infaq ditambahkan');
        redirect('frontend/infaq/index.php');
        break;
    case 'update':
        $id = (int)$_POST['id'];
        $d = [
            'tanggal'    => sanitize($_POST['tanggal'] ?? ''),
            'jumlah'     => (float)str_replace(['.', ','], ['','.'], $_POST['jumlah'] ?? '0'),
            'keterangan' => sanitize($_POST['keterangan'] ?? ''),
        ];
        $model->update($id,$d);
        flash('success','Data infaq diperbarui');
        redirect('frontend/infaq/index.php');
        break;
    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $model->delete($id);
        flash('success','Data infaq dihapus');
        redirect('frontend/infaq/index.php');
        break;
    default:
        redirect('frontend/infaq/index.php');
}
