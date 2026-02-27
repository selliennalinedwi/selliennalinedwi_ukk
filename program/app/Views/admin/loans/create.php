<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Buat Peminjaman</h5>
<form method="post" action="/admin/loans">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Peminjam</label>
            <select name="borrower_id" class="form-select" required>
                <option value="">Pilih</option>
                <?php foreach ($borrowers as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= old('borrower_id')==$b['id']?'selected':'' ?>><?= esc($b['name']) ?> (<?= esc($b['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Alat</label>
            <select name="item_id" class="form-select" required>
                <?php foreach ($items as $it): ?>
                    <option value="<?= $it['id'] ?>" <?= old('item_id')==$it['id']?'selected':'' ?>><?= esc($it['name']) ?> (stok <?= $it['stock_available'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Qty</label>
            <input type="number" name="qty" class="form-control" value="<?= old('qty',1) ?>" min="1" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="<?= old('start_date') ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kembali Rencana</label>
            <input type="date" name="end_date_plan" class="form-control" value="<?= old('end_date_plan') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Deposit</label>
            <input type="number" name="deposit" class="form-control" value="<?= old('deposit',0) ?>" min="0" step="1000">
        </div>
        <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="3"><?= old('notes') ?></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="/admin/loans">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
