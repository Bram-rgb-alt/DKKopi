<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="mb-4">Dashboard Admin</h3>

<!-- Statistik Kartu -->
<div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h5>Users</h5>
                <h2><?= $userCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <h5>Products</h5>
                <h2><?= $productCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-warning text-white">
            <div class="card-body">
                <h5>Orders</h5>
                <h2><?= $orderCount ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body">
                <h5>Revenue</h5>
                <h3>Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Penjualan -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-light">
        <strong>Grafik Penjualan (7 Hari Terakhir)</strong>
    </div>
    <div class="card-body">
        <canvas id="salesChart" height="120"></canvas>
    </div>
</div>

<!-- Tabel Pesanan Terbaru -->
<div class="card shadow-sm">
    <div class="card-header bg-light">
        <strong>Pesanan Terbaru</strong>
    </div>
    <div class="card-body">
        <?php if (empty($latestOrders)): ?>
        <p class="text-muted">Belum ada pesanan.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($latestOrders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= $o['user_id'] ?></td>
                        <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge 
                <?= $o['status'] == 'pending' ? 'bg-warning' : 
                   ($o['status'] == 'completed' ? 'bg-success' : 'bg-danger') ?>">
                                <?= ucfirst($o['status']) ?>
                            </span>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= $labels ?>,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: <?= $totals ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderWidth: 2,
            tension: 0.3,
            fill: true,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString()
                }
            }
        }
    }
});
</script>

<?= $this->endSection() ?>