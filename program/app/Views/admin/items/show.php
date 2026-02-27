<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h5><?= esc($item['name']) ?></h5>
            <div class="text-muted">Kategori: <?= esc($item['category_name'] ?? '') ?></div>
        </div>
        <a class="btn btn-outline-primary" href="/admin/items/<?= $item['id'] ?>/edit">Edit</a>
    </div>
    <div class="row mt-3">
        <div class="col-md-6">
            <p class="mb-1">Stok: <?= esc($item['stock_available']) ?>/<?= esc($item['stock_total']) ?></p>
            <p class="mb-1">Harga: Rp <?= number_format($item['price_rate'],0,',','.') ?></p>
            <p class="mb-1">Kondisi: <?= esc($item['condition']) ?></p>
            <p class="mb-1">Status: <?= $item['is_active'] ? 'Aktif' : 'Nonaktif' ?></p>
        </div>
        <div class="col-md-6">
            <p class="mb-1">Deskripsi:</p>
            <p><?= esc($item['description']) ?></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
