<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Detail Pesanan #<?= $order['id'] ?></h3>
<p><strong>Pelanggan:</strong> <?= esc($user['username']) ?> (ID: <?= $user['id'] ?>)</p>
<p><strong>Total:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
<p><strong>Alamat:</strong> <?= esc($order['address']) ?></p>

<h5 class="mt-4">Item Pesanan</h5>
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

<form action="/admin/orders/update-status/<?= $order['id'] ?>" method="post" class="mt-4">
    <?= csrf_field() ?>
    <label class="form-label"><strong>Ubah Status Pesanan:</strong></label>
    <select name="status" class="form-select w-auto d-inline-block">
        <option <?= $order['status']=='pending'?'selected':'' ?> value="pending">Pending</option>
        <option <?= $order['status']=='processing'?'selected':'' ?> value="processing">Diproses</option>
        <option <?= $order['status']=='shipped'?'selected':'' ?> value="shipped">Dikirim</option>
        <option <?= $order['status']=='completed'?'selected':'' ?> value="completed">Selesai</option>
        <option <?= $order['status']=='cancelled'?'selected':'' ?> value="cancelled">Dibatalkan</option>
    </select>
    <button class="btn btn-primary">Update</button>
</form>

<a href="/admin/orders" class="btn btn-secondary mt-3">Kembali</a>

<?= $this->endSection() ?>