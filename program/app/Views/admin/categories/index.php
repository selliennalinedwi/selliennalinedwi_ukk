<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Kategori</h5>
    <a class="btn btn-primary" href="/admin/categories/create">Tambah</a>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $i => $cat): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($cat['name']) ?></td>
            <td><?= esc($cat['description']) ?></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="/admin/categories/<?= $cat['id'] ?>/edit">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="/admin/categories/<?= $cat['id'] ?>/delete" onclick="return confirm('Hapus kategori?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
