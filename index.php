<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>

    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="form.php" class="btn">Tambah Mahasiswa Baru</a>
    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><img src="uploads/<?= $row['foto']; ?>" width="50"></td>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['jurusan']; ?></td>
            <td>
    <a href="form.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
</td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>