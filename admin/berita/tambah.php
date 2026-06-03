<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../../config/koneksi.php';

if(isset($_POST['simpan'])){

$judul = $_POST['judul'];
$isi = $_POST['isi'];

$gambar = $_FILES['gambar']['name'];

$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
$tmp,
"../../uploads/".$gambar
);

mysqli_query($conn,"
INSERT INTO berita
(
judul,
isi,
gambar
)

VALUES
(
'$judul',
'$isi',
'$gambar'
)
");

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Tambah Berita</h2>

<form
method="POST"
enctype="multipart/form-data">

<input
class="form-control mb-3"
type="text"
name="judul"
placeholder="Judul Berita">

<textarea
class="form-control mb-3"
rows="8"
name="isi"
placeholder="Isi Berita"></textarea>

<input
class="form-control mb-3"
type="file"
name="gambar">

<button
class="btn btn-primary"
name="simpan">

Simpan

</button>

</form>

</div>

</body>
</html>