<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query($conn,"
SELECT * FROM anggota
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Data Anggota</h2>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Prodi</th>
<th>Email</th>
</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama'] ?></td>

<td><?= $d['nim'] ?></td>

<td><?= $d['prodi'] ?></td>

<td><?= $d['email'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>