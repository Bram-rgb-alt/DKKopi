<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Detail Pesanan #<?= $order['id'] ?></h3>
<p>Status: <span class="badge bg-info"><?= ucfirst($order['status']) ?></span></p>
<p><strong>Total:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
<p><strong>Alamat:</strong> <?= esc($order['address']) ?></p>

<h5 class="mt-4">Item Pesanan:</h5>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($items as $i): ?>
        <tr>
            <td><?= esc($i['product_name']) ?></td>
            <td><?= $i['quantity'] ?></td>
            <td>Rp <?= number_format($i['price'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($i['price'] * $i['quantity'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="/orders" class="btn btn-secondary mt-3">Kembali</a>

<?= $this->endSection() ?>