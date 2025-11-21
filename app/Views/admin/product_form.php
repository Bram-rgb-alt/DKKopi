<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="mb-4">Tambah Produk</h3>

<form method="post" action="/admin/products/store" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama produk" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Masukkan harga produk" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" placeholder="Masukkan jumlah stok" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3" placeholder="Tulis deskripsi produk..."></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar Produk</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
        <div class="form-text">Pilih file gambar (jpg, png, jpeg).</div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="/admin/products" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</form>

<?= $this->endSection() ?>