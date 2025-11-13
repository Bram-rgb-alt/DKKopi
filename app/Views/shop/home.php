<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="text-center mb-4">Katalog DKKopi</h3>
<div class="row">
    <?php foreach($products as $p): ?>
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="/<?= $p['image'] ?? 'assets/images/no-image.png' ?>" class="card-img-top"
                style="height:200px;object-fit:cover;">
            <div class="card-body text-center">
                <h6><?= esc($p['name']) ?></h6>
                <p class="text-muted">Rp <?= number_format($p['price'],0,',','.') ?></p>
                <a href="/product/<?= $p['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>