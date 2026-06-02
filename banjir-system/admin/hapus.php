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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Ambil nama foto untuk dihapus
    $query = "SELECT foto FROM laporan_banjir WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Hapus file foto jika ada
        if (!empty($row['foto']) && file_exists('../' . $row['foto'])) {
            unlink('../' . $row['foto']);
        }

        // Hapus data dari database
        $delete_query = "DELETE FROM laporan_banjir WHERE id = $id";
        if (mysqli_query($conn, $delete_query)) {
            header("Location: laporan.php?deleted=1");
        } else {
            header("Location: laporan.php?error=delete_failed");
        }
    } else {
        header("Location: laporan.php?error=not_found");
    }
} else {
    header("Location: laporan.php?error=invalid_id");
}
exit;
