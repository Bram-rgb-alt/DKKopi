<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Daftar Pesanan</h3>
<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($orders as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= $o['user_id'] ?></td>
            <td>Rp <?= number_format($o['total'],0,',','.') ?></td>
            <td><span class="badge bg-info"><?= $o['status'] ?></span></td>
            <td><?= $o['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>