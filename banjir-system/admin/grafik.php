<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// Pastikan koneksi database tersedia
if (!isset($conn) || !$conn) {
    die('Koneksi database gagal. Silakan periksa config/db.php');
}

// Query untuk 30 hari terakhir
$query = "SELECT DATE(created_at) as tanggal, COUNT(*) as jumlah 
          FROM laporan_banjir 
          WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
          GROUP BY DATE(created_at) 
          ORDER BY tanggal";
$result = mysqli_query($conn, $query);

$dates = [];
$counts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $dates[] = $row['tanggal'];
    $counts[] = $row['jumlah'];
}

// Query untuk status
$status_data = [];
$status_query = "SELECT status, COUNT(*) as total FROM laporan_banjir GROUP BY status";
$status_result = mysqli_query($conn, $status_query);
while ($row = mysqli_fetch_assoc($status_result)) {
    $status_data[$row['status']] = $row['total'];
}

// Default values jika tidak ada data
$status_default = ['diterima' => 0, 'ditindaklanjuti' => 0, 'dikerjakan' => 0, 'selesai' => 0];
$status_data = array_merge($status_default, $status_data);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Laporan - Admin BPBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0 bg-dark min-vh-100">
                <div class="text-center py-4 text-white">
                    <i class="fas fa-water fa-3x"></i>
                    <h5 class="mt-2">BPBD Kota</h5>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link text-white" href="index.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                    <a class="nav-link text-white" href="laporan.php"><i class="fas fa-list"></i> Semua Laporan</a>
                    <a class="nav-link text-white active bg-primary" href="grafik.php"><i class="fas fa-chart-bar"></i> Grafik</a>
                    <a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>

            <div class="col-md-10 p-4">
                <h2><i class="fas fa-chart-line"></i> Analisis Data Laporan</h2>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Statistik Berdasarkan Status</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Trend Laporan 30 Hari Terakhir</h5>
                            </div>
                            <div class="card-body">
                                <?php if (count($dates) > 0): ?>
                                    <canvas id="trendChart" height="300"></canvas>
                                <?php else: ?>
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                                        <p>Belum ada data laporan untuk ditampilkan</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Ringkasan</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3 mb-3">
                                        <div class="p-3 bg-primary text-white rounded">
                                            <h3><?= array_sum($status_data) ?></h3>
                                            <p>Total Laporan</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="p-3 bg-warning text-dark rounded">
                                            <h3><?= $status_data['diterima'] ?></h3>
                                            <p>Diterima</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="p-3 bg-info text-white rounded">
                                            <h3><?= $status_data['ditindaklanjuti'] ?></h3>
                                            <p>Ditindaklanjuti</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="p-3 bg-success text-white rounded">
                                            <h3><?= $status_data['selesai'] ?></h3>
                                            <p>Selesai</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Status Chart
        const ctx1 = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Diterima', 'Ditindaklanjuti', 'Dikerjakan', 'Selesai'],
                datasets: [{
                    data: [<?= $status_data['diterima'] ?>, <?= $status_data['ditindaklanjuti'] ?>, <?= $status_data['dikerjakan'] ?>, <?= $status_data['selesai'] ?>],
                    backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#198754']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        <?php if (count($dates) > 0): ?>
            // Trend Chart
            const ctx2 = document.getElementById('trendChart').getContext('2d');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: <?= json_encode($dates) ?>,
                    datasets: [{
                        label: 'Jumlah Laporan',
                        data: <?= json_encode($counts) ?>,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
</body>

</html>