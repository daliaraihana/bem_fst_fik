<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}
include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM aspirasi
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Aspirasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Aspirasi Mahasiswa</h2>

<table class="table table-bordered">

<tr>

<th>Nama</th>
<th>Aspirasi</th>

</tr>

<?php while($a=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $a['nama'] ?></td>

<td><?= $a['isi'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>