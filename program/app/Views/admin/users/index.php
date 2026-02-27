<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h5 class="mb-0">Users</h5>
    <a class="btn btn-primary" href="/admin/users/create">Tambah</a>
</div>
<table class="table table-striped align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($users as $i => $u): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($u['name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td class="text-capitalize"><?= esc($u['role']) ?></td>
            <td><span class="badge bg-<?= $u['is_active'] ? 'success':'secondary' ?>"><?= $u['is_active']?'Aktif':'Nonaktif' ?></span></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="/admin/users/<?= $u['id'] ?>/edit">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="/admin/users/<?= $u['id'] ?>/delete" onclick="return confirm('Hapus user?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
