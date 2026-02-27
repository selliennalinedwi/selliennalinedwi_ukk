<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Edit Alat</h5>
<form method="post" action="/admin/items/<?= $item['id'] ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="<?= old('name', $item['name']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= old('category_id', $item['category_id'])==$cat['id']?'selected':'' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stok Total</label>
            <input type="number" name="stock_total" class="form-control" value="<?= old('stock_total', $item['stock_total']) ?>" min="0" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stok Tersedia</label>
            <input type="number" name="stock_available" class="form-control" value="<?= old('stock_available', $item['stock_available']) ?>" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga Sewa / hari</label>
            <input type="number" name="price_rate" class="form-control" value="<?= old('price_rate', $item['price_rate']) ?>" min="0" step="1000" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kondisi</label>
            <input type="text" name="condition" class="form-control" value="<?= old('condition', $item['condition']) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Foto (URL opsional)</label>
            <input type="text" name="photo" class="form-control" value="<?= old('photo', $item['photo']) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"><?= old('description', $item['description']) ?></textarea>
        </div>
        <div class="col-12 form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= $item['is_active'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>
    </div>
    <div class="mt-3">
        <button class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/admin/items">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
