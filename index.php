<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BEM FST & FIK UNUGIRI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">

<a class="navbar-brand">
BEM FST & FIK
</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link">Beranda</a>
</li>

<li class="nav-item">
<a class="nav-link">Visi Misi</a>
</li>

<li class="nav-item">
<a class="nav-link">Anggota</a>
</li>

<li class="nav-item">
<a class="nav-link">Berita</a>
</li>

<li class="nav-item">
<a class="nav-link">Galeri</a>
</li>

<li class="nav-item">
<a class="nav-link">Aspirasi</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="admin/login.php">
        Login Admin
    </a>
</li>

</ul>

<a href="pendaftaran.php" class="btn btn-daftar ms-3">
Daftar Anggota
</a>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1>
SELAMAT DATANG DI
<br>
<span>BEM FST & FIK</span>
</h1>

<p>
BEM FST & FIK Universitas Nahdlatul Ulama Sunan Giri merupakan organisasi mahasiswa yang berperan dalam pengembangan kreativitas, kepemimpinan, aspirasi, serta berbagai kegiatan kemahasiswaan.
</p>

<div class="hero-btn">

<a href="aspirasi.php" class="btn btn-purple">
Aspirasi
</a>

<a href="pendaftaran.php" class="btn btn-outline-purple ms-2">
Daftar Anggota
</a>

</div>

</div>

<div class="col-lg-6">

<div class="hero-image">

<img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=800" alt="">

</div>

</div>

</div>

</div>

</section>

<!-- INFORMASI -->

<section class="py-5">

<div class="container">

<h2 class="section-title">
Informasi <span>BEM FST & FIK</span>
</h2>

<p class="section-subtitle">
Beragam informasi dan layanan kemahasiswaan
</p>

<div class="row g-4">

<div class="col-md-3">

<div class="info-card">

<div class="icon-circle">
<i class="fas fa-list"></i>
</div>

<h4>Visi & Misi</h4>

<p>Gambaran visi dan misi organisasi.</p>

</div>

</div>

<div class="col-md-3">

<div class="info-card">

<div class="icon-circle">
<i class="fas fa-users"></i>
</div>

<h4>Anggota</h4>

<p>Daftar anggota dan kepengurusan.</p>

</div>

</div>

<div class="col-md-3">

<div class="info-card">

<div class="icon-circle">
<i class="fas fa-road"></i>
</div>

<h4>Roadmap</h4>

<p>Program kerja satu periode.</p>

</div>

</div>

<div class="col-md-3">

<div class="info-card">

<div class="icon-circle">
<i class="fas fa-circle-question"></i>
</div>

<h4>FAQ</h4>

<p>Pertanyaan yang sering diajukan.</p>

</div>

</div>

</div>

</div>

</section>

<!-- PRODI -->

<section class="py-5">

<div class="container">

<h2 class="section-title">
Informasi Prodi
<span>FST & FIK</span>
</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-laptop-code"></i>
<h4>Teknik Informatika</h4>
</div>
</div>

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-database"></i>
<h4>Sistem Informasi</h4>
</div>
</div>

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-microchip"></i>
<h4>Sistem Komputer</h4>
</div>
</div>

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-chart-column"></i>
<h4>Statistika dan Sains Data</h4>
</div>
</div>

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-gears"></i>
<h4>Teknik Mesin</h4>
</div>
</div>

<div class="col-md-4">
<div class="prodi-card">
<i class="fas fa-flask"></i>
<h4>Farmasi</h4>
</div>
</div>

</div>

</div>

</section>

<!-- GALERI -->

<section class="container">

<div class="gallery">

<h3 class="mb-4">Galeri Kegiatan</h3>

<div class="row">

<div class="col-md-3">
<img src="https://picsum.photos/400/300?1">
</div>

<div class="col-md-3">
<img src="https://picsum.photos/400/300?2">
</div>

<div class="col-md-3">
<img src="https://picsum.photos/400/300?3">
</div>

<div class="col-md-3">
<img src="https://picsum.photos/400/300?4">
</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<div class="container">

<div class="row">

<div class="col-lg-6">

<h3>BEM FST & FIK UNUGIRI</h3>

<p>
Mewadahi kreativitas, aspirasi, dan pengembangan mahasiswa secara aktif dan profesional.
</p>

</div>

<div class="col-lg-3">

<h5>Kontak</h5>

<p>
Jl. Ahmad Yani No.10 Bojonegoro
</p>

<p>
bemfstfik@gmail.com
</p>

</div>

<div class="col-lg-3">

<h5>Media Sosial</h5>

<div class="social">

<a href="#">
<i class="fab fa-facebook-f"></i>
</a>

<a href="#">
<i class="fab fa-instagram"></i>
</a>

<a href="#">
<i class="fab fa-tiktok"></i>
</a>

<a href="#">
<i class="fab fa-youtube"></i>
</a>

</div>

</div>

</div>

</div>

</footer>

<a href="aspirasi.php" class="floating">
<i class="fas fa-bullhorn"></i>
Aspirasi
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>