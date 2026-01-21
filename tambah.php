<?php 
include 'koneksi.php';
if(isset($_POST['submit'])){
    $judul = $_POST['judul'];
    $tgl = $_POST['jadwal'];
    $jam = $_POST['jam'];
    $std = $_POST['studio'];
    
    mysqli_query($koneksi, "INSERT INTO tiket_bioskop VALUES('', '$judul', '$tgl', '$jam', '$std')");
    header("location:index.php");
}
?>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul Film" required><br>
    <input type="date" name="jadwal" required><br>
    <input type="time" name="jam" required><br>
    <input type="text" name="studio" placeholder="Nama Studio" required><br>
    <button type="submit" name="submit">Simpan</button>
</form>