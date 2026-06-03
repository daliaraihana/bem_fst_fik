<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$data =
mysqli_fetch_array(
mysqli_query(
$conn,
"SELECT * FROM berita
WHERE id='$id'"
)
);

?>

<!DOCTYPE html>
<html>
<head>

<title><?= $data['judul'] ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h1>
<?= $data['judul'] ?>
</h1>

<hr>

<img
src="uploads/<?= $data['gambar'] ?>"
class="img-fluid mb-4">

<p>
<?= nl2br($data['isi']) ?>
</p>

</div>

</body>
</html>