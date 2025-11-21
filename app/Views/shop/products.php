<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 class="mb-4 text-center">Katalog Produk DKKopi</h2>

<div class="row">
    <?php if (empty($products)): ?>
    <div class="col-12 text-center">
        <p class="text-muted">Belum ada produk yang tersedia saat ini.</p>
    </div>
    <?php else: ?>
    <?php foreach($products as $p): ?>
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-lg border-0 rounded-4 hover-zoom">
            <?php 
                        // Ambil path gambar dari database
                        $imgPath = !empty($p['image']) ? base_url($p['image']) : base_url('assets/images/no-image.png');
                    ?>
            <img src="<?= $imgPath ?>" alt="<?= esc($p['name']) ?>" class="card-img-top rounded-top-4"
                style="height: 220px; object-fit: cover;">



            <div class="card-body d-flex flex-column text-center">
                <h6 class="card-title mb-1"><?= esc($p['name']) ?></h6>
                <p class="text-muted small mb-2">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
                <div class="mt-auto">
                    <a href="/product/<?= $p['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                    <?php if(session()->get('isLoggedIn') && session()->get('role') == 'user'): ?>
                    <form action="/cart/add/<?= $p['id'] ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="bi bi-cart-plus"></i> Beli
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>