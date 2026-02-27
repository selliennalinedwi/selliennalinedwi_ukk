<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Catat Pengembalian</h5>
<form method="post" action="/admin/returns">
    <?= csrf_field() ?>
    <input type="hidden" name="loan_id" value="<?= esc($loan['id']) ?>">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tanggal Kembali Real</label>
            <input type="date" name="return_date_real" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Denda Kerusakan</label>
            <input type="number" name="damage_fee" class="form-control" value="0" min="0" step="1000">
        </div>
        <div class="col-md-12">
            <label class="form-label">Catatan Kondisi</label>
            <textarea name="condition_notes" class="form-control" rows="3"></textarea>
        </div>
        <div class="col-md-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="2"></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="/admin/returns">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
