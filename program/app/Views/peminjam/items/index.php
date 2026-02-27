<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Daftar Alat</h5>
    <?php $req = service('request'); ?>
    <form class="d-flex gap-2" method="get">
        <input type="text" name="q" class="form-control" placeholder="Cari..." value="<?= esc($req->getGet('q')) ?>">
        <select name="category" class="form-select" style="max-width:180px">
            <option value="">Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $req->getGet('category')==$cat['id']?'selected':'' ?>><?= esc($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>
</div>
<div class="row g-3">
    <?php foreach ($items as $item): ?>
    <div class="col-md-4">
        <div class="card h-100 p-3">
            <h6 class="fw-bold mb-1"><?= esc($item['name']) ?></h6>
            <div class="text-muted small mb-2">Stok: <?= esc($item['stock_available']) ?></div>
            <div class="fw-semibold">Rp <?= number_format($item['price_rate'],0,',','.') ?>/hari</div>
            <p class="small text-muted mb-2"><?= esc($item['description']) ?></p>
            <a class="btn btn-primary w-100" href="/peminjam/items/<?= $item['id'] ?>">Detail</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
