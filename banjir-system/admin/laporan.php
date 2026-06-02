<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Ambil semua laporan
$query = "SELECT * FROM laporan_banjir ORDER BY created_at DESC";
$laporan = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Laporan - Admin BPBD</title>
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

        select.form-select-sm {
            border-radius: 8px;
            font-size: 12px;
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

            .table-custom thead th,
            .table-custom tbody td {
                padding: 10px;
                font-size: 12px;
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
            <a class="nav-link" href="index.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link active" href="laporan.php">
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
                <h3><i class="fas fa-list"></i> Semua Laporan</h3>
                <p>Kelola dan pantau semua laporan banjir</p>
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

        <!-- Laporan Table -->
        <div class="custom-card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-database"></i>
                    Data Laporan Banjir
                    <span class="badge bg-primary ms-2"><?= mysqli_num_rows($laporan) ?> Laporan</span>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($laporan)): ?>
                                <tr>
                                    <td><span class="badge bg-dark">#<?= $row['id'] ?></span></td>
                                    <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                                    <td><small><?= htmlspecialchars($row['email']) ?></small></td>
                                    <td><?= substr(htmlspecialchars($row['jalan']), 0, 30) ?>...</td>
                                    <td>
                                        <form method="POST" action="update_status.php" class="d-flex gap-2">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                                <option value="diterima" <?= $row['status'] == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                                <option value="ditindaklanjuti" <?= $row['status'] == 'ditindaklanjuti' ? 'selected' : '' ?>>Ditindaklanjuti</option>
                                                <option value="dikerjakan" <?= $row['status'] == 'dikerjakan' ? 'selected' : '' ?>>Dikerjakan</option>
                                                <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                            </select>
                                            <button type="submit" class="btn btn-success btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                                        <br><small><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm action-btn" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm action-btn" title="Hapus" onclick="return confirm('Yakin hapus laporan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar mobile
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
</body>

</html>