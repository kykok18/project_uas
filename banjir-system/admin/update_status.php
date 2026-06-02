<?php
session_start();

// Panggil koneksi database
require_once '../config/db.php';

// Cek koneksi database
if (!isset($conn) || !$conn) {
    die("Koneksi database tidak tersedia. Silakan periksa file config/db.php");
}

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "UPDATE laporan_banjir SET status = '$status' WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: laporan.php?success=1");
    } else {
        header("Location: laporan.php?error=1");
    }
} else {
    header("Location: laporan.php");
}
exit;
