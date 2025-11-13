<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Edit Produk</h3>
<form method="post" action="/admin/products/update/<?= $product['id'] ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" value="<?= esc($product['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= esc($product['price']) ?>"
            required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" value="<?= esc($product['stock']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"><?= esc($product['description']) ?></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar Saat Ini</label><br>
        <?php if($product['image']): ?>
        <img src="/<?= $product['image'] ?>" width="120" class="mb-2 rounded">
        <?php else: ?>
        <p class="text-muted">Belum ada gambar</p>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Ganti Gambar (opsional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <button class="btn btn-success">Perbarui</button>
    <a href="/admin/products" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->endSection() ?>