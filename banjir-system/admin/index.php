<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Ambil statistik
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_banjir"))['total'];
$diterima = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_banjir WHERE status='diterima'"))['total'];
$ditindaklanjuti = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_banjir WHERE status='ditindaklanjuti'"))['total'];
$dikerjakan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_banjir WHERE status='dikerjakan'"))['total'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM laporan_banjir WHERE status='selesai'"))['total'];

// 5 laporan terbaru
$recent = mysqli_query($conn, "SELECT * FROM laporan_banjir ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin BPBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4c9f70;
            --warning: #f9c74f;
            --danger: #f94144;
            --info: #4d908e;
            --dark: #2b2d42;
            --light: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styles */
        .sidebar {
            background: #1a1a2e;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .logo {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar .logo i {
            font-size: 50px;
            color: #667eea;
        }

        .sidebar .logo h4 {
            color: white;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .sidebar .logo p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            margin-bottom: 0;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            transition: all 0.3s;
            border-radius: 10px;
            margin: 5px 15px;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background: rgba(102, 126, 234, 0.3);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
            transition: all 0.3s;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title h3 {
            margin-bottom: 0;
            color: var(--dark);
        }

        .page-title p {
            margin-bottom: 0;
            color: #666;
            font-size: 14px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info .badge-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 8px 15px;
            border-radius: 50px;
            color: white;
            font-size: 14px;
        }

        .user-info .btn-website {
            background: #f0f2f5;
            border: none;
            padding: 8px 15px;
            border-radius: 10px;
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s;
        }

        .user-info .btn-website:hover {
            background: #667eea;
            color: white;
        }

        /* Stats Cards */
        .stats-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stats-card .card-body {
            padding: 25px;
            position: relative;
            z-index: 1;
        }

        .stats-card .stats-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 70px;
            opacity: 0.15;
            z-index: 0;
        }

        .stats-card h3 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .stats-card p {
            margin-bottom: 0;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .stats-card.bg-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stats-card.bg-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stats-card.bg-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stats-card.bg-success {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .quick-action-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            border: 1px solid #e0e0e0;
        }

        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            border-color: #667eea;
        }

        .quick-action-card i {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .quick-action-card h6 {
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        .quick-action-card p {
            font-size: 12px;
            margin-bottom: 0;
            opacity: 0.7;
            color: #666;
        }

        /* Card Styles */
        .custom-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            background: white;
        }

        .custom-card .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 20px 25px;
            border-radius: 20px 20px 0 0;
        }

        .custom-card .card-header h5 {
            margin-bottom: 0;
            color: var(--dark);
            font-weight: 600;
        }

        .custom-card .card-header h5 i {
            color: var(--primary);
            margin-right: 10px;
        }

        .custom-card .card-body {
            padding: 25px;
        }

        /* Table Styles */
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
        }

        .table-custom thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .table-custom thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: #f8f9fa;
        }

        .table-custom tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f0f0f0;
        }

        /* Badge Styles */
        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-diterima {
            background: #f9c74f;
            color: #333;
        }

        .badge-ditindaklanjuti {
            background: #4d908e;
            color: white;
        }

        .badge-dikerjakan {
            background: #4361ee;
            color: white;
        }

        .badge-selesai {
            background: #4c9f70;
            color: white;
        }

        /* Button Styles */
        .action-btn {
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        /* Mobile Toggle */
        .toggle-sidebar {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1100;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -260px;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .toggle-sidebar {
                display: block;
            }

            .top-navbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .stats-card h3 {
                font-size: 28px;
            }

            .stats-card .stats-icon {
                font-size: 50px;
            }
        }

        /* Loading Animation */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            visibility: hidden;
        }

        .loading.show {
            visibility: visible;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-water"></i>
            <h4>BPBD Admin</h4>
            <p><?= $_SESSION['admin_username'] ?? 'Administrator' ?></p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="index.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link" href="laporan.php">
                <i class="fas fa-list"></i> Semua Laporan
            </a>
            <a class="nav-link" href="grafik.php">
                <i class="fas fa-chart-bar"></i> Grafik & Statistik
            </a>
            <a class="nav-link" href="../index.php">
                <i class="fas fa-globe"></i> Lihat Website
            </a>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Toggle Button for Mobile -->
    <button class="toggle-sidebar" id="toggleSidebar">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="page-title">
                <h3><i class="fas fa-tachometer-alt"></i> Dashboard</h3>
                <p>Kelola dan pantau laporan banjir</p>
            </div>
            <div class="user-info">
                <div class="badge-admin">
                    <i class="fas fa-user-shield"></i> <?= $_SESSION['admin_username'] ?>
                </div>
                <a href="../index.php" class="btn-website">
                    <i class="fas fa-globe"></i> Website
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3><?= $total ?></h3>
                        <p>Total Laporan</p>
                        <small><i class="fas fa-chart-line"></i> Semua laporan</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3><?= $diterima ?></h3>
                        <p>Diterima</p>
                        <small><i class="fas fa-hourglass-half"></i> Menunggu</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="fas fa-spinner"></i>
                        </div>
                        <h3><?= $ditindaklanjuti + $dikerjakan ?></h3>
                        <p>Diproses</p>
                        <small><i class="fas fa-cogs"></i> Sedang ditangani</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3><?= $selesai ?></h3>
                        <p>Selesai</p>
                        <small><i class="fas fa-trophy"></i> Telah selesai</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="laporan.php" class="quick-action-card">
                <i class="fas fa-list" style="color: #667eea;"></i>
                <h6>Semua Laporan</h6>
                <p>Lihat dan kelola semua laporan</p>
            </a>
            <a href="grafik.php" class="quick-action-card">
                <i class="fas fa-chart-line" style="color: #4c9f70;"></i>
                <h6>Statistik</h6>
                <p>Analisis data laporan</p>
            </a>
            <a href="../index.php#lapor" class="quick-action-card">
                <i class="fas fa-plus-circle" style="color: #f9c74f;"></i>
                <h6>Tambah Laporan</h6>
                <p>Buat laporan baru</p>
            </a>
        </div>

        <!-- Recent Reports -->
        <div class="custom-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-history"></i>
                    Laporan Terbaru
                    <span class="badge bg-primary ms-2"><?= mysqli_num_rows($recent) ?> Laporan</span>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelapor</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                                    <tr>
                                        <td><span class="badge bg-dark">#<?= $row['id'] ?></span></td>
                                        <td>
                                            <strong><?= htmlspecialchars($row['nama']) ?></strong><br>
                                            <small><?= htmlspecialchars($row['email']) ?></small>
                                        </td>
                                        <td><?= substr(htmlspecialchars($row['jalan']), 0, 35) ?>...</td>
                                        <td>
                                            <span class="badge-status badge-<?= $row['status'] ?>">
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                                            <br><small><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm action-btn">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm action-btn" onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p>Belum ada laporan</p>
                                        <a href="../index.php#lapor" class="btn btn-primary">Buat Laporan</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Progress Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-chart-simple"></i>
                    <strong>Progress:</strong>
                    <?= $selesai ?> dari <?= $total ?> laporan selesai
                    (<?= $total > 0 ? round(($selesai / $total) * 100, 1) : 0 ?>%)
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: <?= $total > 0 ? ($selesai / $total) * 100 : 0 ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar mobile
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Loading effect
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.href && !this.href.includes('javascript:') && this.getAttribute('onclick') === null) {
                    document.getElementById('loading').classList.add('show');
                }
            });
        });

        window.addEventListener('load', function() {
            document.getElementById('loading').classList.remove('show');
        });
    </script>
</body>

</html>