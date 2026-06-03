<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../config/koneksi.php';

if(!isset($_SESSION['admin'])){
header("Location:login.php");
}

$totalBerita =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM berita")
);

$totalAnggota =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM anggota")
);

$totalAspirasi =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM aspirasi")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f6f6f6;
}

.sidebar{
width:250px;
height:100vh;
position:fixed;
background:#8a2be2;
padding-top:30px;
}

.sidebar a{
display:block;
padding:15px 25px;
color:white;
text-decoration:none;
}

.sidebar a:hover{
background:rgba(255,255,255,.15);
}

.content{
margin-left:250px;
padding:30px;
}

.card{
border:none;
border-radius:20px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

</style>

</head>

<body>

<div class="sidebar">

<h3 class="text-center text-white">
BEM Admin
</h3>

<hr class="text-white">

<a href="dashboard.php">
<i class="fas fa-home"></i>
Dashboard
</a>

<a href="berita/index.php">
<i class="fas fa-newspaper"></i>
Berita
</a>

<a href="anggota.php">
<i class="fas fa-users"></i>
Anggota
</a>

<a href="aspirasi.php">
<i class="fas fa-comment"></i>
Aspirasi
</a>

<a href="logout.php">
<i class="fas fa-right-from-bracket"></i>
Logout
</a>

<a href="logout.php" class="btn btn-danger">
    Logout
</a>

</div>

<div class="content">

<h2>Dashboard Admin</h2>

<div class="row mt-4">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h5>Total Berita</h5>

<h1><?= $totalBerita ?></h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h5>Total Anggota</h5>

<h1><?= $totalAnggota ?></h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h5>Total Aspirasi</h5>

<h1><?= $totalAspirasi ?></h1>

</div>

</div>

</div>

</div>

</div>

</body>
</html>