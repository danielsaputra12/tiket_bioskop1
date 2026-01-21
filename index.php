<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Pertandingan - Sistem Tiket</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #eee; }
        .btn-tambah { background: #5cb85c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; float: right; }
        .edit { color: blue; text-decoration: none; }
        .hapus { color: red; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Pertandingan Bioskop</h2>
    <a href="tambah.php" class="btn-tambah">+ Tambah</a>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Film</th>
                <th>Jadwal</th>
                <th>Jam</th>
                <th>Studio</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tiket_bioskop ORDER BY id DESC");
            $no = 1;
            while($data = mysqli_fetch_array($query)) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$data['judul_film']}</td>
                    <td>{$data['jadwal']}</td>
                    <td>{$data['jam']}</td>
                    <td>{$data['studio']}</td>
                    <td>
                        <a href='edit.php?id={$data['id']}' class='edit'>Edit</a> | 
                        <a href='hapus.php?id={$data['id']}' class='hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                    </td>
                </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>