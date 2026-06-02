<?php
$page_title = 'Sistem Informasi Pelaporan Banjir | BPBD Kota';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';


if (!isset($conn) || !$conn) {
    die('Koneksi database gagal. Silakan periksa config/db.php');
}
// Ambil data untuk grafik
$query_status = "SELECT status, COUNT(*) as total FROM laporan_banjir GROUP BY status";
$result_status = mysqli_query($conn, $query_status);
$chart_data = [];
while ($row = mysqli_fetch_assoc($result_status)) {
    $chart_data[$row['status']] = $row['total'];
}

// Cek status berdasarkan email
$cek_result = null;
if (isset($_POST['cek_email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $query_cek = "SELECT * FROM laporan_banjir WHERE email = '$email' ORDER BY created_at DESC";
    $cek_result = mysqli_query($conn, $query_cek);
}
?>

<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 100px 0;
        margin-top: 0;
        border-radius: 0 0 30px 30px;
    }

    .hero-section h1 {
        font-size: 3rem;
        font-weight: bold;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-diterima {
        background: #ffc107;
        color: #000;
    }

    .status-ditindaklanjuti {
        background: #0dcaf0;
        color: #000;
    }

    .status-dikerjakan {
        background: #0d6efd;
        color: #fff;
    }

    .status-selesai {
        background: #198754;
        color: #fff;
    }

    .map-container {
        height: 300px;
        border-radius: 15px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0;
        }

        .hero-section h1 {
            font-size: 28px;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section" id="home">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Sistem Informasi Pelaporan Banjir</h1>
        <p class="lead mb-4">Laporkan daerah terdampak banjir dengan mudah dan cepat.<br>BPBD akan segera menindaklanjuti laporan Anda.</p>
        <a href="#lapor" class="btn btn-light btn-custom me-2">
            <i class="fas fa-upload"></i> Laporkan Sekarang
        </a>
        <a href="#cek" class="btn btn-outline-light btn-custom">
            <i class="fas fa-search"></i> Cek Status
        </a>
    </div>
</section>

<div class="container">
    <!-- Form Laporan -->
    <section id="lapor" class="my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">
                            <i class="fas fa-file-alt text-primary"></i> Form Pelaporan Banjir
                        </h3>
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?php
                                $error_msg = '';
                                switch ($_GET['error']) {
                                    case 'upload_failed':
                                        $error_msg = 'Gagal upload file.';
                                        break;
                                    case 'invalid_type':
                                        $error_msg = 'Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF.';
                                        break;
                                    case 'file_too_large':
                                        $error_msg = 'File terlalu besar. Maksimal 5MB.';
                                        break;
                                    case 'not_image':
                                        $error_msg = 'File bukan gambar yang valid.';
                                        break;
                                    case 'no_file':
                                        $error_msg = 'Silakan pilih file foto.';
                                        break;
                                    case 'db_error':
                                        $error_msg = 'Gagal menyimpan ke database.';
                                        break;
                                    default:
                                        $error_msg = 'Terjadi kesalahan. Silakan coba lagi.';
                                }
                                echo $error_msg;
                                ?>
                            </div>
                        <?php endif; ?>
                        <form action="proses_laporan.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama Anda">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" name="email" class="form-control" required placeholder="email@example.com">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Lokasi/Jalan</label>
                                <input type="text" name="jalan" class="form-control" required placeholder="Masukkan alamat lengkap">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Foto Banjir</label>
                                <input type="file" name="foto" class="form-control" accept="image/*" required>
                                <small class="text-muted">Upload foto banjir (JPG, PNG, maks 5MB)</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3" required placeholder="Deskripsikan kondisi banjir..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt text-danger"></i> GPS Lokasi Banjir
                                </label>
                                <div class="input-group">
                                    <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" readonly>
                                    <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" readonly>
                                    <button type="button" class="btn btn-primary" onclick="getLocation()">
                                        <i class="fas fa-location-dot"></i> Ambil Lokasi
                                    </button>
                                </div>
                                <small class="text-muted">Klik tombol untuk mengambil lokasi Anda saat ini</small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-custom w-100">
                                <i class="fas fa-paper-plane"></i> Kirim Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cek Status -->
    <section id="cek" class="my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">
                            <i class="fas fa-search text-info"></i> Cek Status Laporan
                        </h3>
                        <form method="POST" class="mb-4">
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
                                <button type="submit" name="cek_email" class="btn btn-info">
                                    <i class="fas fa-search"></i> Cek
                                </button>
                            </div>
                        </form>

                        <?php if ($cek_result && mysqli_num_rows($cek_result) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Lokasi</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($cek_result)): ?>
                                            <tr>
                                                <td>#<?= $row['id'] ?></td>
                                                <td><?= substr(htmlspecialchars($row['jalan']), 0, 50) ?>...</td>
                                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                                <td>
                                                    <span class="status-badge status-<?= $row['status'] ?>">
                                                        <?= ucfirst($row['status']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="detail_laporan.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php elseif ($cek_result): ?>
                            <div class="alert alert-warning">Tidak ada laporan dengan email tersebut</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grafik Statistik -->
    <section id="grafik" class="my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">
                            <i class="fas fa-chart-bar text-success"></i> Statistik Laporan Banjir
                        </h3>
                        <canvas id="statusChart" height="300"></canvas>
                        <div class="row mt-4 text-center">
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-warning bg-opacity-10 rounded">
                                    <h4><?= $chart_data['diterima'] ?? 0 ?></h4>
                                    <small>Diterima</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-info bg-opacity-10 rounded">
                                    <h4><?= $chart_data['ditindaklanjuti'] ?? 0 ?></h4>
                                    <small>Ditindaklanjuti</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-primary bg-opacity-10 rounded">
                                    <h4><?= $chart_data['dikerjakan'] ?? 0 ?></h4>
                                    <small>Dikerjakan</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 bg-success bg-opacity-10 rounded">
                                    <h4><?= $chart_data['selesai'] ?? 0 ?></h4>
                                    <small>Selesai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Diterima', 'Ditindaklanjuti', 'Dikerjakan', 'Selesai'],
            datasets: [{
                label: 'Jumlah Laporan',
                data: [
                    <?= $chart_data['diterima'] ?? 0 ?>,
                    <?= $chart_data['ditindaklanjuti'] ?? 0 ?>,
                    <?= $chart_data['dikerjakan'] ?? 0 ?>,
                    <?= $chart_data['selesai'] ?? 0 ?>
                ],
                backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#198754'],
                borderRadius: 10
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

    // GPS Location
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation tidak didukung browser ini");
        }
    }

    function showPosition(position) {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
        alert("Lokasi berhasil diambil!");
    }

    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                alert("Izin lokasi ditolak");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Info lokasi tidak tersedia");
                break;
            default:
                alert("Terjadi kesalahan");
        }
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>