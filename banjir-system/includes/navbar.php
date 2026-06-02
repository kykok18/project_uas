<?php
// Cek apakah sudah login sebagai admin untuk menampilkan menu berbeda
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-water me-2 text-primary"></i>
            Siaga Banjir | BPBD
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php#home">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#lapor">Buat Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#cek">Cek Status</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#grafik">Statistik</a></li>
                <?php if ($is_admin): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/index.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                        </a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-2" href="admin/login.php">
                            <i class="fas fa-lock"></i> Admin
                        </a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<style>
    body {
        padding-top: 76px;
    }
</style>