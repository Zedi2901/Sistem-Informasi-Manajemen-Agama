<?php // frontend/layouts/navbar.php ?>
<nav class="topbar">
    <button class="btn btn-link sidebar-toggle d-md-none p-0 me-1" id="sidebarToggle" style="font-size:1.25rem;color:var(--emerald-700)"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></div>
    <div class="dropdown ms-auto">
        <a href="#" class="user-info dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle"></i>
            <span class="d-none d-sm-inline"><?= sanitize($u['nama']) ?></span>
            <span class="badge-role role-<?= htmlspecialchars($u['role']) ?>"><?= role_label($u['role']) ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:14px;">
            <li><a class="dropdown-item" href="<?= base_url('frontend/profile/index.php') ?>"><i class="fas fa-id-badge me-2"></i> Profil Saya</a></li>
            <li><a class="dropdown-item" href="<?= base_url('frontend/profile/password.php') ?>"><i class="fas fa-key me-2"></i> Ganti Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= base_url('backend/auth/logout.php') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>
</nav>
