<?php
require_once __DIR__ . '/../../backend/config/koneksi.php';
require_once __DIR__ . '/../../backend/helpers/functions.php';
require_once __DIR__ . '/../../backend/helpers/auth_helper.php';
require_role('sekretaris');
if (!csrf_check()) { flash('error','Token tidak valid'); redirect('frontend/absensi/index.php'); }
require_once __DIR__ . '/../../backend/models/Pengajian.php';
$id = (int)($_POST['id'] ?? 0);
$m = new Pengajian($conn);
$row = $m->find($id);
if ($row) {
    $next = ($row['status'] ?? 'open')==='open' ? 'closed' : 'open';
    $m->setStatus($id,$next);
    log_activity('update','absensi','Set status pengajian #'.$id.' jadi '.$next);
    flash('success','Status diperbarui jadi '.$next);
}
redirect('frontend/absensi/index.php');
