<?php
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];

    mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) 
    VALUES ('$nim', '$nama', '$jurusan', '$angkatan')");

    header("Location: datamahasiswa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<form method="post">
    NIM: <input type="text" name="nim"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    Jurusan: <input type="text" name="jurusan"><br><br>
    Angkatan: <input type="text" name="angkatan"><br><br>

    <button name="simpan">Simpan</button>
</form>

</body>
</html>