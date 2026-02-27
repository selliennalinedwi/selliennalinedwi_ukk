<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Alat</h5>
    <a class="btn btn-primary" href="/admin/items/create">Tambah</a>
</div>
<table class="table table-hover align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($items as $i => $item): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><a href="/admin/items/<?= $item['id'] ?>" class="text-decoration-none"><?= esc($item['name']) ?></a></td>
            <td><?= esc($item['category_name']) ?></td>
            <td><?= esc($item['stock_available']) ?>/<?= esc($item['stock_total']) ?></td>
            <td>Rp <?= number_format($item['price_rate'],0,',','.') ?></td>
            <td><span class="badge bg-<?= $item['is_active'] ? 'success':'secondary' ?>"><?= $item['is_active'] ? 'Aktif':'Nonaktif' ?></span></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="/admin/items/<?= $item['id'] ?>/edit">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="/admin/items/<?= $item['id'] ?>/delete" onclick="return confirm('Hapus alat?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
