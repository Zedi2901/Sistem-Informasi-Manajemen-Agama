<?php
// backend/controllers/PengurusController.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Pengurus.php';
cek_login();

$model = new Pengurus($conn);
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $data = [
            'nama_pengurus'    => sanitize($_POST['nama_pengurus'] ?? ''),
            'alamat'           => sanitize($_POST['alamat'] ?? ''),
            'no_hp'            => sanitize($_POST['no_hp'] ?? ''),
            'jabatan_id'       => (int)($_POST['jabatan_id'] ?? 0),
            'periode_jabatan'  => sanitize($_POST['periode_jabatan'] ?? ''),
        ];
        if ($data['nama_pengurus'] === '') { flash('error','Nama wajib diisi'); redirect('frontend/pengurus/tambah.php'); }
        $model->create($data);
        flash('success','Data pengurus berhasil ditambahkan');
        redirect('frontend/pengurus/index.php');
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'nama_pengurus'   => sanitize($_POST['nama_pengurus'] ?? ''),
            'alamat'          => sanitize($_POST['alamat'] ?? ''),
            'no_hp'           => sanitize($_POST['no_hp'] ?? ''),
            'jabatan_id'      => (int)($_POST['jabatan_id'] ?? 0),
            'periode_jabatan' => sanitize($_POST['periode_jabatan'] ?? ''),
        ];
        $model->update($id, $data);
        flash('success','Data pengurus berhasil diperbarui');
        redirect('frontend/pengurus/index.php');
        break;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $model->delete($id);
        flash('success','Data pengurus dihapus');
        redirect('frontend/pengurus/index.php');
        break;

    default:
        redirect('frontend/pengurus/index.php');
}
