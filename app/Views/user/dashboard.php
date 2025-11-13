<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Selamat datang, <?= session()->get('username') ?></h2>
<p>Ini dashboard user sederhana.</p>

<?= $this->endSection() ?>