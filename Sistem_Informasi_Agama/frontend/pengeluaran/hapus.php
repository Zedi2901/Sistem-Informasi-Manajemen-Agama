<?php
require_once __DIR__ . '/../../backend/config/koneksi.php';
require_once __DIR__ . '/../../backend/helpers/functions.php';
require_once __DIR__ . '/../../backend/helpers/auth_helper.php';
require_role('bendahara');
if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/pengeluaran/index.php'); }
require_once __DIR__ . '/../../backend/models/Pengeluaran.php';
$id = (int)($_POST['id'] ?? 0);
if ($id) { (new Pengeluaran($conn))->delete($id); log_activity('delete','pengeluaran','Hapus id '.$id); flash('success','Dihapus.'); }
redirect('frontend/pengeluaran/index.php');
