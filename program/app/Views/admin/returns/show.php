<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card p-3">
    <h5>Pengembalian #<?= esc($return['id']) ?></h5>
    <p class="mb-1">Loan: #<?= esc($return['loan_id']) ?></p>
    <p class="mb-1">Tanggal Kembali: <?= esc($return['return_date_real']) ?></p>
    <p class="mb-1">Denda Telat: Rp <?= number_format($return['late_fee'],0,',','.') ?></p>
    <p class="mb-1">Denda Rusak: Rp <?= number_format($return['damage_fee'],0,',','.') ?></p>
    <p class="mb-1">Total: Rp <?= number_format($return['total_fee'],0,',','.') ?></p>
    <p class="mb-1">Catatan: <?= esc($return['notes']) ?></p>
</div>
<?= $this->endSection() ?>
