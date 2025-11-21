<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Manajemen Produk</h3>
<a href="/admin/products/create" class="btn btn-success mb-3">+ Tambah Produk</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= esc($p['name']) ?></td>
            <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
            <td><?= $p['stock'] ?></td>
            <td>
                <a href="/admin/products/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger"
                    onclick="return confirm('Hapus produk?')">Hapus</a>
                <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>