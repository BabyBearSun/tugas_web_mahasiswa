<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$data = ['nim' => '', 'nama' => '', 'jurusan' => ''];
if ($id) {
    $res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2><?= $id ? 'Edit' : 'Tambah'; ?> Data Mahasiswa</h2>
    <form action="proses.php" method="POST" enctype="multipart/form-data" onsubmit="return validasi()">
        <input type="hidden" name="id" value="<?= $id; ?>">
        <p>NIM: <input type="text" name="nim" id="nim" value="<?= $data['nim']; ?>"></p>
        <p>Nama: <input type="text" name="nama" id="nama" value="<?= $data['nama']; ?>"></p>
        <p>Jurusan: <input type="text" name="jurusan" id="jurusan" value="<?= $data['jurusan']; ?>"></p>
        <p>Foto: <input type="file" name="foto" id="foto"></p>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <script>
    function validasi() {
        let nim = document.getElementById('nim').value;
        let nama = document.getElementById('nama').value;
        let foto = document.getElementById('foto');

        if (nim == "" || nama == "") {
            alert("NIM dan Nama tidak boleh kosong!");
            return false;
        }
        if (foto.files.length > 0) {
            let file = foto.files[0];
            let ext = file.name.split('.').pop().toLowerCase();
            if (!['jpg', 'jpeg', 'png'].includes(ext)) {
                alert("Format file harus JPG, JPEG, atau PNG!");
                return false;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert("Ukuran file maksimal 2MB!");
                return false;
            }
        }
        return true;
    }
    </script>
</body>
</html>