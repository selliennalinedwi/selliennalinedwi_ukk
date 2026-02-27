<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Edit Peminjaman</h5>
<form method="post" action="/admin/loans/<?= $loan['id'] ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="<?= old('start_date', $loan['start_date']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kembali Rencana</label>
            <input type="date" name="end_date_plan" class="form-control" value="<?= old('end_date_plan', $loan['end_date_plan']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Deposit</label>
            <input type="number" name="deposit" class="form-control" value="<?= old('deposit', $loan['deposit']) ?>" min="0" step="1000">
        </div>
        <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="notes" class="form-control" rows="3"><?= old('notes', $loan['notes']) ?></textarea>
        </div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/admin/loans">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
