<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'DKKopi') ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar-brand {
        font-weight: bold;
        letter-spacing: 0.5px;
    }

    .nav-link.active {
        font-weight: 600;
        color: #ffc107 !important;
    }

    footer {
        background: #212529;
        color: #ccc;
        padding: 30px 0;
        margin-top: 50px;
    }

    footer a {
        color: #ffc107;
        text-decoration: none;
    }

    footer a:hover {
        text-decoration: underline;
    }

    main.container {
        min-height: 70vh;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: #198754 !important;
        color: #fff !important;
    }
    </style>
</head>

<body>
    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-cup-hot"></i> DKKopi
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a href="/" class="nav-link <?= uri_string() == '' ? 'active' : '' ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="/products"
                            class="nav-link <?= uri_string() == 'products' ? 'active' : '' ?>">Produk</a>
                    </li>

                    <?php if (session()->get('isLoggedIn') && session()->get('role') == 'user'): ?>
                    <li class="nav-item">
                        <a href="/cart" class="nav-link <?= uri_string() == 'cart' ? 'active' : '' ?>">Keranjang</a>
                    </li>
                    <li class="nav-item">
                        <a href="/orders"
                            class="nav-link <?= str_contains(uri_string(), 'orders') ? 'active' : '' ?>">Pesanan
                            Saya</a>
                    </li>
                    <?php endif; ?>

                    <?php if (session()->get('role') == 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= str_contains(uri_string(), 'admin') ? 'active' : '' ?>"
                            href="#" role="button" data-bs-toggle="dropdown">
                            Admin Panel
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/admin">Dashboard</a></li>
                            <li><a class="dropdown-item" href="/admin/products">Produk</a></li>
                            <li><a class="dropdown-item" href="/admin/orders">Pesanan</a></li>
                            <li><a class="dropdown-item" href="/admin/users">User</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- ============ AUTH AREA ============ -->
                <ul class="navbar-nav">
                    <?php if (session()->get('isLoggedIn')): ?>
                    <li class="nav-item me-2 text-white d-flex align-items-center">
                        <i class="bi bi-person-circle me-1"></i>
                        Halo, <strong class="ms-1"><?= esc(session()->get('username')) ?></strong>
                    </li>
                    <li class="nav-item">
                        <a href="/logout" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item me-2">
                        <a href="/login" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/register" class="btn btn-success btn-sm">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ================= FLASH MESSAGE ================= -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="container my-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-1">&copy; <?= date('Y') ?> <strong>DKKopi</strong>. Semua hak dilindungi.</p>
            <small>
                Dibangun dengan ☕ oleh <a href="#">Tim DKKopi</a> menggunakan
                <a href="https://codeigniter.com/" target="_blank">CodeIgniter 4</a> dan Bootstrap 5.
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>