<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include '../../config/koneksi.php';

$id = $_GET['id'];

$data =
mysqli_fetch_array(
mysqli_query(
$conn,
"SELECT * FROM berita WHERE id='$id'"
)
);

if(isset($_POST['update'])){

$judul = $_POST['judul'];
$isi = $_POST['isi'];

if($_FILES['gambar']['name']!=""){

$gambar =
$_FILES['gambar']['name'];

$tmp =
$_FILES['gambar']['tmp_name'];

move_uploaded_file(
$tmp,
"../../uploads/".$gambar
);

mysqli_query($conn,"
UPDATE berita SET

judul='$judul',
isi='$isi',
gambar='$gambar'

WHERE id='$id'
");

}else{

mysqli_query($conn,"
UPDATE berita SET

judul='$judul',
isi='$isi'

WHERE id='$id'
");

}

header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Edit Berita</h2>

<form
method="POST"
enctype="multipart/form-data">

<input
class="form-control mb-3"
type="text"
name="judul"
value="<?= $data['judul'] ?>">

<textarea
class="form-control mb-3"
rows="8"
name="isi"><?= $data['isi'] ?></textarea>

<img
src="../../uploads/<?= $data['gambar'] ?>"
width="200"
class="mb-3">

<input
class="form-control mb-3"
type="file"
name="gambar">

<button
class="btn btn-primary"
name="update">

Update

</button>

</form>

</div>

</body>
</html>