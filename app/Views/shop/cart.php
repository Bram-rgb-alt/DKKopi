<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Keranjang Belanja</h3>

<?php if(empty($cart)): ?>
<div class="alert alert-info mt-3">Keranjang Anda masih kosong.</div>
<?php else: ?>
<table class="table table-striped mt-4">
    <thead class="table-dark">
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($cart as $item): ?>
        <tr>
            <td><?= esc($item['name']) ?></td>
            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            <td>
                <a href="/cart/remove/<?= $item['id'] ?>" class="btn btn-sm btn-danger">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="text-end">
    <h5>Total: Rp <?= number_format($total, 0, ',', '.') ?></h5>
    <a href="/checkout" class="btn btn-success mt-3">Lanjut ke Checkout</a>
</div>
<?php endif; ?>

<?= $this->endSection() ?>