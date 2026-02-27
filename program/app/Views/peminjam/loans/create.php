<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Ajukan Peminjaman</h5>
<div class="card p-3">
    <div class="mb-2"><strong><?= esc($item['name']) ?></strong></div>
    <div class="text-muted">Stok: <?= esc($item['stock_available']) ?></div>
    <div class="text-muted">Rp <?= number_format($item['price_rate'],0,',','.') ?>/hari</div>
</div>
<form method="post" action="/peminjam/loans">
    <?= csrf_field() ?>
    <input type="hidden" name="item_id" value="<?= esc($item['id']) ?>">
    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <label class="form-label">Qty</label>
            <input type="number" name="qty" class="form-control" value="<?= old('qty',1) ?>" min="1" max="<?= $item['stock_available'] ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="<?= old('start_date') ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kembali Rencana</label>
            <input type="date" name="end_date_plan" class="form-control" value="<?= old('end_date_plan') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="3"><?= old('notes') ?></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary">Ajukan</button>
        <a class="btn btn-secondary" href="/peminjam/items">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
