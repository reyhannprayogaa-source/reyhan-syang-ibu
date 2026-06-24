<?php
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3>Selamat Datang di Dashboard</h3>
        <a href="datamahasiswa.php" class="btn btn-primary mt-3">Data Mahasiswa</a>
    </div>
</div>

</body>
</html>