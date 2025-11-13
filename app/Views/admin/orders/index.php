<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Daftar Semua Pesanan</h3>
<table class="table table-striped mt-4">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($orders as $o): ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= $o['user_id'] ?></td>
            <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            <td><span class="badge bg-secondary"><?= ucfirst($o['status']) ?></span></td>
            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
            <td><a href="/admin/orders/view/<?= $o['id'] ?>" class="btn btn-sm btn-primary">Lihat</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>