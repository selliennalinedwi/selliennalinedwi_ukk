<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Edit Kategori</h5>
<form method="post" action="/admin/categories/<?= $category['id'] ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="<?= old('name', $category['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3"><?= old('description', $category['description']) ?></textarea>
    </div>
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-secondary" href="/admin/categories">Batal</a>
</form>
<?= $this->endSection() ?>
