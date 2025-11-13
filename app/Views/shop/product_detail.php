<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-5">
        <img src="/<?= $product['image'] ?: 'assets/images/no-image.png' ?>" class="img-fluid rounded shadow-sm">
    </div>
    <div class="col-md-7">
        <h3><?= esc($product['name']) ?></h3>
        <h5 class="text-success">Rp <?= number_format($product['price'], 0, ',', '.') ?></h5>
        <p class="mt-3"><?= esc($product['description']) ?></p>

        <?php if(session()->get('isLoggedIn') && session()->get('role') == 'user'): ?>
        <form action="/cart/add/<?= $product['id'] ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-success">
                <i class="bi bi-cart"></i> Tambah ke Keranjang
            </button>
        </form>
        <?php else: ?>
        <a href="/login" class="btn btn-outline-primary">Login untuk Membeli</a>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>