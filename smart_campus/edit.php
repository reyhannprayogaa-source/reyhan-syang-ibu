<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<form method="post">
    Nama: <input type="text" name="nama" value="<?= $d['nama'] ?>"><br>
    NIM: <input type="text" name="nim" value="<?= $d['nim'] ?>"><br>
    <button name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$_POST[nama]', nim='$_POST[nim]' WHERE id='$id'");
    header("Location: datamahasiswa.php");
}
?>