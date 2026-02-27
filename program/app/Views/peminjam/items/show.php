<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h5><?= esc($item['name']) ?></h5>
            <div class="text-muted">Stok tersedia: <?= esc($item['stock_available']) ?></div>
            <div class="fw-semibold">Rp <?= number_format($item['price_rate'],0,',','.') ?>/hari</div>
        </div>
        <?php if ($item['stock_available'] > 0): ?>
            <a class="btn btn-primary" href="/peminjam/loans/create/<?= $item['id'] ?>">Pinjam</a>
        <?php endif; ?>
    </div>
    <p class="mt-3"><?= esc($item['description']) ?></p>
</div>
<?= $this->endSection() ?>
