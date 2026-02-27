<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Peminjaman</h5>
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Peminjam</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($loans as $i => $loan): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($loan['borrower_name']) ?></td>
            <td><?= esc($loan['start_date']) ?> - <?= esc($loan['end_date_plan']) ?></td>
            <td><span class="badge bg-secondary badge-status"><?= esc($loan['status']) ?></span></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="/petugas/loans/<?= $loan['id'] ?>">Detail</a>
                <?php if ($loan['status']==='pending'): ?>
                    <form class="d-inline" method="post" action="/petugas/loans/<?= $loan['id'] ?>/approve"><?= csrf_field() ?><button class="btn btn-sm btn-success" onclick="return confirm('Approve?')">Approve</button></form>
                    <form class="d-inline" method="post" action="/petugas/loans/<?= $loan['id'] ?>/reject"><?= csrf_field() ?><button class="btn btn-sm btn-danger" onclick="return confirm('Reject?')">Reject</button></form>
                <?php elseif ($loan['status']==='approved'): ?>
                    <form class="d-inline" method="post" action="/petugas/loans/<?= $loan['id'] ?>/start"><?= csrf_field() ?><button class="btn btn-sm btn-warning">Set Ongoing</button></form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
