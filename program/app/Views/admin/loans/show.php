<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between">
        <div>
            <h5>Peminjaman #<?= $loan['id'] ?></h5>
            <div class="text-muted">Peminjam: <?= esc($loan['borrower_name']) ?></div>
            <div class="text-muted">Tanggal: <?= esc($loan['start_date']) ?> - <?= esc($loan['end_date_plan']) ?></div>
        </div>
        <div>
            <span class="badge bg-secondary badge-status">Status: <?= esc($loan['status']) ?></span>
        </div>
    </div>
    <hr>
    <h6>Item</h6>
    <table class="table table-sm">
        <thead><tr><th>Nama</th><th>Qty</th><th>Harga</th></tr></thead>
        <tbody>
            <?php foreach ($items as $it): ?>
            <tr>
                <td><?= esc($it['item_name']) ?></td>
                <td><?= esc($it['qty']) ?></td>
                <td>Rp <?= number_format($it['price_at_time'],0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="mt-3">
        <form method="post" action="/admin/loans/<?= $loan['id'] ?>/status" class="d-flex gap-2 align-items-end">
            <?= csrf_field() ?>
            <div>
                <label class="form-label">Ubah Status</label>
                <select name="status" class="form-select" required>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="returned">Returned</option>
                </select>
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
