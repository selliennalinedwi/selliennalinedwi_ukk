<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Rental PS') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #6f42c1;
            --bs-primary-rgb: 111,66,193;
            --sidebar-width: 220px;
        }
        body { background: #f7f6fb; }
        .sidebar { width: var(--sidebar-width); min-height: 100vh; background: linear-gradient(180deg, #6f42c1, #5a34a0); color: #fff; }
        .sidebar a { color: #f2e8ff; text-decoration: none; display: block; padding: .65rem 1rem; border-radius: .35rem; }
        .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,.12); color: #fff; }
        .content { margin-left: var(--sidebar-width); padding: 1.5rem; }
        .navbar-brand { font-weight: 700; letter-spacing: .2px; }
        .card { border: none; box-shadow: 0 6px 16px rgba(0,0,0,.05); }
        .form-control, .form-select { border-radius: .5rem; }
        .badge-status { text-transform: capitalize; }
    </style>
</head>
<body>
<?php $user = session('user'); ?>
<div class="d-flex">
    <aside class="sidebar p-3">
        <div class="d-flex align-items-center mb-4">
            <div class="me-2 bg-white text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">PS</div>
            <div>
                <div class="fw-semibold">Rental PS</div>
                <small><?= esc($user['name'] ?? '') ?></small>
            </div>
        </div>
        <nav class="d-grid gap-1">
            <a class="<?= url_is('dashboard') ? 'active' : '' ?>" href="/dashboard">Dashboard</a>
            <?php if (($user['role'] ?? '') === 'admin'): ?>
                <a href="/admin/users">Users</a>
                <a href="/admin/categories">Kategori</a>
                <a href="/admin/items">Alat</a>
                <a href="/admin/loans">Peminjaman</a>
                <a href="/admin/returns">Pengembalian</a>
                <a href="/admin/activity-logs">Aktivitas</a>
            <?php elseif (($user['role'] ?? '') === 'petugas'): ?>
                <a href="/petugas/loans">Peminjaman</a>
                <a href="/petugas/returns">Pengembalian</a>
            <?php elseif (($user['role'] ?? '') === 'peminjam'): ?>
                <a href="/peminjam/items">Daftar Alat</a>
                <a href="/peminjam/loans">Peminjaman Saya</a>
                <a href="/peminjam/returns">Pengembalian</a>
            <?php endif; ?>
            <a href="<?= route_to('auth.logout') ?>">Logout</a>
        </nav>
    </aside>
    <main class="content flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0"><?= esc($title ?? 'Dashboard') ?></h4>
                <small class="text-muted text-capitalize">Role: <?= esc($user['role'] ?? '-') ?></small>
            </div>
        </div>
        <?= view('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
