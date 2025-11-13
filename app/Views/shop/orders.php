<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Riwayat Pesanan Saya</h3>

<?php if (empty($orders)): ?>
<div class="alert alert-info mt-3">Belum ada pesanan.</div>
<?php else: ?>
<table class="table table-striped mt-4">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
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
            <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            <td>
                <span class="badge 
            <?= $o['status']=='pending'?'bg-warning':($o['status']=='completed'?'bg-success':'bg-info') ?>">
                    <?= ucfirst($o['status']) ?>
                </span>
            </td>
            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
            <td>
                <a href="/orders/detail/<?= $o['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
                <?php if($o['status']=='shipped'): ?>
                <a href="/orders/complete/<?= $o['id'] ?>" class="btn btn-sm btn-success">Konfirmasi Selesai</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?= $this->endSection() ?>