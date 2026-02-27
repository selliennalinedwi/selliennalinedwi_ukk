<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Peminjaman Saya</h5>
<table class="table table-bordered align-middle">
    <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th>Status</th><th>Deposit</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($loans as $i => $loan): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($loan['start_date']) ?> - <?= esc($loan['end_date_plan']) ?></td>
            <td><span class="badge bg-secondary badge-status"><?= esc($loan['status']) ?></span></td>
            <td>Rp <?= number_format($loan['deposit'],0,',','.') ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="/peminjam/loans/<?= $loan['id'] ?>">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
