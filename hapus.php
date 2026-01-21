<?php
include 'koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];

// Menghapus data berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM tiket_bioskop WHERE id = '$id'");

if ($query) {
    echo "<script>alert('Data berhasil dihapus'); window.location='index.php';</script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>