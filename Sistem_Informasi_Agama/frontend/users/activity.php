<?php
$pageTitle='Log Aktivitas';
require_once __DIR__ . '/../layouts/header.php';
require_role('admin');
require_once __DIR__ . '/../../backend/models/ActivityLog.php';
$rows = (new ActivityLog($conn))->recent(100);
?>
<div class="card"><div class="card-header"><i class="fas fa-clock-rotate-left text-success"></i> 100 Aktivitas Terakhir</div>
<div class="card-body p-0">
<table id="tbl" class="table">
<thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Modul</th><th>Deskripsi</th><th>IP</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
    <td class="small text-muted"><?= date('d M Y H:i', strtotime($r['created_at'])) ?></td>
    <td><?= sanitize($r['nama_lengkap'] ?? '—') ?> <span class="text-muted small">@<?= sanitize($r['username'] ?? '?') ?></span></td>
    <td><span class="badge-status open"><?= sanitize($r['aksi']) ?></span></td>
    <td><?= sanitize($r['modul'] ?? '-') ?></td>
    <td><?= sanitize($r['deskripsi'] ?? '-') ?></td>
    <td class="small text-muted"><?= sanitize($r['ip_address'] ?? '-') ?></td>
</tr>
<?php endforeach; if(empty($rows)): ?>
<tr><td colspan="6"><div class="empty-state"><i class="fas fa-inbox"></i><div>Belum ada aktivitas</div></div></td></tr>
<?php endif; ?>
</tbody>
</table>
</div></div>
<script>document.addEventListener('DOMContentLoaded',()=>{ if(window.jQuery && jQuery.fn.DataTable) jQuery('#tbl').DataTable({order:[[0,'desc']], pageLength:15}); });</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
