<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Pengembalian</h5>
<table class="table table-striped">
    <thead class="table-light">
        <tr><th>#</th><th>Loan</th><th>Peminjam</th><th>Tanggal</th><th>Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($returns as $i => $ret): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td>#<?= esc($ret['loan_id']) ?></td>
            <td><?= esc($ret['borrower_name'] ?? '') ?></td>
            <td><?= esc($ret['return_date_real']) ?></td>
            <td>Rp <?= number_format($ret['total_fee'],0,',','.') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
