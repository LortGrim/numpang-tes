<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id_laporan = $_GET['id'];

// Hapus tanggapan terkait terlebih dahulu
$query_tanggapan = "DELETE FROM tanggapan WHERE id_laporan = $id_laporan";
mysqli_query($conn, $query_tanggapan);

// Hapus foto laporan jika ada
$query_foto = "SELECT foto FROM laporan WHERE id_laporan = $id_laporan";
$result_foto = mysqli_query($conn, $query_foto);
$laporan = mysqli_fetch_assoc($result_foto);

if(!empty($laporan['foto']) && file_exists("uploads/laporan/" . $laporan['foto'])) {
    unlink("uploads/laporan/" . $laporan['foto']);
}

// Hapus laporan
$query = "DELETE FROM laporan WHERE id_laporan = $id_laporan";
if(mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Laporan berhasil dihapus!";
} else {
    $_SESSION['error'] = "Terjadi kesalahan: " . mysqli_error($conn);
}

header("Location: index_laporan.php");
exit();
?>