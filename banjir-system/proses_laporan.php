<?php
require_once 'config/db.php';

// Pastikan koneksi database tersedia
if (!isset($conn) || !$conn) {
    die('Koneksi database gagal. Silakan periksa config/db.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jalan = mysqli_real_escape_string($conn, $_POST['jalan']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    // Cek apakah folder uploads/foto ada
    $target_dir = "uploads/foto/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $target_file = $target_dir . time() . "_" . basename($foto);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi gambar
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $check = getimagesize($_FILES['foto']['tmp_name']);
        if ($check !== false) {
            if ($_FILES['foto']['size'] <= 5000000) {
                if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                        $foto_path = $target_file;

                        $query = "INSERT INTO laporan_banjir (nama, email, jalan, foto, keterangan, latitude, longitude, status) 
                                  VALUES ('$nama', '$email', '$jalan', '$foto_path', '$keterangan', '$latitude', '$longitude', 'diterima')";

                        if (mysqli_query($conn, $query)) {
                            $id = mysqli_insert_id($conn);
                            header("Location: detail_laporan.php?id=$id&success=1");
                            exit;
                        } else {
                            header("Location: index.php?error=db_error#lapor");
                            exit;
                        }
                    } else {
                        header("Location: index.php?error=upload_failed#lapor");
                        exit;
                    }
                } else {
                    header("Location: index.php?error=invalid_type#lapor");
                    exit;
                }
            } else {
                header("Location: index.php?error=file_too_large#lapor");
                exit;
            }
        } else {
            header("Location: index.php?error=not_image#lapor");
            exit;
        }
    } else {
        header("Location: index.php?error=no_file#lapor");
        exit;
    }
} else {
    header("Location: index.php");
}
