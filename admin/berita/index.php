<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM berita
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Kelola Berita</h2>

<a href="tambah.php"
class="btn btn-success mb-3">

Tambah Berita

</a>

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Gambar</th>
<th>Judul</th>
<th>Tanggal</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

while($b=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td>

<img
src="../../uploads/<?= $b['gambar'] ?>"
width="120">

</td>

<td><?= $b['judul'] ?></td>

<td><?= $b['tanggal'] ?></td>

<td>

<a
href="edit.php?id=<?= $b['id'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus.php?id=<?= $b['id'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>