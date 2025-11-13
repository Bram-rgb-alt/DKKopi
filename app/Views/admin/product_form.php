<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Tambah Produk</h3>
<form method="post" action="/admin/products/store">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <label>Gambar URL</label>
    <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="/admin/products" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->endSection() ?>