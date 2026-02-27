<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-3">
    <h5>Peminjaman #<?= $loan['id'] ?></h5>
    <p>Peminjam: <?= esc($loan['borrower_name']) ?></p>
    <p>Tanggal: <?= esc($loan['start_date']) ?> - <?= esc($loan['end_date_plan']) ?></p>
    <p>Status: <span class="badge bg-secondary badge-status"><?= esc($loan['status']) ?></span></p>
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
</div>
<?= $this->endSection() ?>
