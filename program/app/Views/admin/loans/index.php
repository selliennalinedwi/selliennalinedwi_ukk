<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Peminjaman</h5>
    <a class="btn btn-primary" href="/admin/loans/create">Tambah</a>
</div>
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Peminjam</th><th>Tanggal</th><th>Status</th><th>Deposit</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($loans as $i => $loan): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($loan['borrower_name']) ?></td>
            <td><?= esc($loan['start_date']) ?> s/d <?= esc($loan['end_date_plan']) ?></td>
            <td><span class="badge bg-secondary badge-status"><?= esc($loan['status']) ?></span></td>
            <td>Rp <?= number_format($loan['deposit'],0,',','.') ?></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="/admin/loans/<?= $loan['id'] ?>">Detail</a>
                <a class="btn btn-sm btn-outline-secondary" href="/admin/loans/<?= $loan['id'] ?>/edit">Edit</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
