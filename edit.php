<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM tiket_bioskop WHERE id='$id'");
$row = mysqli_fetch_array($data);

// Proses Update saat tombol Simpan ditekan
if (isset($_POST['update'])) {
    $judul  = $_POST['judul_film'];
    $jadwal = $_POST['jadwal'];
    $jam    = $_POST['jam'];
    $studio = $_POST['studio'];

    $update = mysqli_query($koneksi, "UPDATE tiket_bioskop SET 
                judul_film='$judul', 
                jadwal='$jadwal', 
                jam='$jam', 
                studio='$studio' 
                WHERE id='$id'");

    if ($update) {
        header("location:index.php");
    } else {
        echo "Gagal mengupdate data";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card shadow p-4" style="max-width: 600px;">
        <h3>Edit Jadwal Film</h3>
        <hr>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Film</label>
                <input type="text" name="judul_film" class="form-control" value="<?php echo $row['judul_film']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Jadwal (Tanggal)</label>
                <input type="date" name="jadwal" class="form-control" value="<?php echo $row['jadwal']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Jam</label>
                <input type="time" name="jam" class="form-control" value="<?php echo $row['jam']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Studio</label>
                <input type="text" name="studio" class="form-control" value="<?php echo $row['studio']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>