<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Total Alat</div>
            <div class="fs-3 fw-bold text-primary"><?= esc($totalItems ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Pending</div>
            <div class="fs-3 fw-bold text-warning"><?= esc($pendingLoans ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Ongoing</div>
            <div class="fs-3 fw-bold text-info"><?= esc($ongoingLoans ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <div class="text-muted">Returned</div>
            <div class="fs-3 fw-bold text-success"><?= esc($returnedLoans ?? 0) ?></div>
        </div>
    </div>
</div>
<?php if (($user['role'] ?? '') === 'peminjam'): ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <div class="text-muted">Peminjaman Saya</div>
            <div class="fs-3 fw-bold"><?= esc($myLoans ?? 0) ?></div>
        </div>
        <a class="btn btn-primary" href="/peminjam/items">Cari Alat</a>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
