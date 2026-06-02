<?php
require_once 'config/db.php';

// Pastikan koneksi database tersedia
if (!isset($conn) || !$conn) {
    die('Koneksi database gagal. Silakan periksa config/db.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM laporan_banjir WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$laporan = mysqli_fetch_assoc($result);

// Cek apakah foto ada
$foto_path = $laporan['foto'];
$foto_exists = !empty($laporan['foto']) && file_exists($foto_path);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Banjir #<?= $laporan['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
        }

        .status-diterima {
            background: #ffc107;
        }

        .status-ditindaklanjuti {
            background: #0dcaf0;
        }

        .status-dikerjakan {
            background: #0d6efd;
            color: white;
        }

        .status-selesai {
            background: #198754;
            color: white;
        }

        .map-container {
            height: 400px;
            border-radius: 15px;
            overflow: hidden;
        }

        .foto-banjir {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .no-foto {
            padding: 50px;
            background: #f8f9fa;
            border-radius: 15px;
            text-align: center;
            color: #999;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        .info-value {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-file-alt text-primary"></i> Detail Laporan #<?= $laporan['id'] ?></h2>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>

                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Laporan berhasil dikirim! ID Laporan Anda: #<?= $laporan['id'] ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-label"><i class="fas fa-user"></i> Nama Pelapor</div>
                                <div class="info-value"><?= htmlspecialchars($laporan['nama']) ?></div>

                                <div class="info-label"><i class="fas fa-envelope"></i> Email</div>
                                <div class="info-value"><?= htmlspecialchars($laporan['email']) ?></div>

                                <div class="info-label"><i class="fas fa-map-marker-alt"></i> Lokasi/Jalan</div>
                                <div class="info-value"><?= nl2br(htmlspecialchars($laporan['jalan'])) ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label"><i class="fas fa-calendar"></i> Tanggal Laporan</div>
                                <div class="info-value"><?= date('d F Y H:i:s', strtotime($laporan['created_at'])) ?></div>

                                <div class="info-label"><i class="fas fa-chart-line"></i> Status</div>
                                <div class="info-value">
                                    <span class="status-badge status-<?= $laporan['status'] ?>">
                                        <?= strtoupper($laporan['status']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="info-label"><i class="fas fa-file-alt"></i> Keterangan</div>
                        <div class="info-value"><?= nl2br(htmlspecialchars($laporan['keterangan'])) ?></div>

                        <div class="info-label"><i class="fas fa-image"></i> Foto Banjir</div>
                        <?php if ($foto_exists): ?>
                            <div class="text-center mb-4">
                                <img src="<?= $laporan['foto'] ?>" class="foto-banjir" alt="Foto Banjir">
                            </div>
                        <?php else: ?>
                            <div class="no-foto mb-4">
                                <i class="fas fa-camera fa-3x mb-3"></i>
                                <p>Tidak ada foto yang tersedia untuk laporan ini.</p>
                            </div>
                        <?php endif; ?>

                        <?php if ($laporan['latitude'] && $laporan['longitude']): ?>
                            <div class="info-label"><i class="fas fa-map"></i> Lokasi di Peta</div>
                            <div id="map" class="map-container"></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        <?php if ($laporan['latitude'] && $laporan['longitude']): ?>
            var map = L.map('map').setView([<?= $laporan['latitude'] ?>, <?= $laporan['longitude'] ?>], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            L.marker([<?= $laporan['latitude'] ?>, <?= $laporan['longitude'] ?>])
                .addTo(map)
                .bindPopup('<b>Lokasi Banjir</b><br><?= addslashes($laporan['jalan']) ?>')
                .openPopup();
        <?php endif; ?>
    </script>
</body>

</html>