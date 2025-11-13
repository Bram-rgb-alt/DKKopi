<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Checkout</h3>
<p class="text-muted">Total belanja Anda: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>

<form method="post" action="/checkout/process">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Alamat Pengiriman</label>
        <textarea name="address" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Metode Pembayaran</label>
        <select name="payment_method" class="form-select">
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="COD">COD (Bayar di Tempat)</option>
        </select>
    </div>
    <button class="btn btn-primary">Proses Pesanan</button>
</form>

<?= $this->endSection() ?>