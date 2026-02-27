<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Pengembalian</h5>
<table class="table table-striped align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Loan</th><th>Peminjam</th><th>Tanggal Kembali</th><th>Denda</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($returns as $i => $ret): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td>#<?= esc($ret['loan_id']) ?></td>
            <td><?= esc($ret['borrower_name'] ?? '') ?></td>
            <td><?= esc($ret['return_date_real']) ?></td>
            <td>Rp <?= number_format($ret['total_fee'],0,',','.') ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="/admin/returns/<?= $ret['id'] ?>">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
