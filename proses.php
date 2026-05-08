<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $nama_foto = $_FILES['foto']['name'];

    if ($nama_foto != "") {
        $ext = pathinfo($nama_foto, PATHINFO_EXTENSION);
        $foto_baru = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_baru);
        
        if ($id == "") {
            $sql = "INSERT INTO mahasiswa VALUES (NULL, '$nim', '$nama', '$jurusan', '$foto_baru')";
        } else {
            $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', foto='$foto_baru' WHERE id='$id'";
        }
    } else {
        $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berhasil!'); window.location='index.php';</script>";
    }
}
?>