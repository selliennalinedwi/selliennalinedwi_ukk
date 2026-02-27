<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Activity Logs</h5>
<?php $req = service('request'); ?>
<form class="row g-2 mb-3" method="get">
    <div class="col-md-3">
        <select name="user_id" class="form-select">
            <option value="">Semua User</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= ($u['id']==($req->getGet('user_id'))) ? 'selected' : '' ?>><?= esc($u['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <input type="text" name="action" class="form-control" placeholder="Action" value="<?= esc($req->getGet('action')) ?>">
    </div>
    <div class="col-md-2">
        <input type="date" name="from" class="form-control" value="<?= esc($req->getGet('from')) ?>">
    </div>
    <div class="col-md-2">
        <input type="date" name="to" class="form-control" value="<?= esc($req->getGet('to')) ?>">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>
<table class="table table-hover align-middle">
    <thead class="table-light">
        <tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Entity</th><th>Meta</th><th>IP</th></tr>
    </thead>
    <tbody>
    <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= esc($log['created_at']) ?></td>
            <td><?= esc($log['user_name']) ?></td>
            <td><?= esc($log['action']) ?></td>
            <td><?= esc($log['entity']) ?> #<?= esc($log['entity_id']) ?></td>
            <td><code><?= esc($log['metadata']) ?></code></td>
            <td><?= esc($log['ip']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
