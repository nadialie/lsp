<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if ($_SESSION['status'] != "login") {
    header("location:login.php");
}

// Ambil ID dari URL
$id = $_GET['id'];

// Hapus data dari database
$hapus = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");

if ($hapus) {
    // Kembali ke dashboard setelah berhasil
    header("location:admin_dashboard.php");
} else {
    echo "Gagal menghapus data.";
}
?>