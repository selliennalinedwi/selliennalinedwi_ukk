<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Edit User</h5>
<form method="post" action="/admin/users/<?= $user['id'] ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="<?= old('name', $user['name']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                <option value="petugas" <?= $user['role']=='petugas'?'selected':'' ?>>Petugas</option>
                <option value="peminjam" <?= $user['role']=='peminjam'?'selected':'' ?>>Peminjam</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="col-12 form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= $user['is_active']?'checked':'' ?>>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/admin/users">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
