<?php

include 'config/koneksi.php';

$data =
mysqli_query(
$conn,
"SELECT * FROM berita
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Berita BEM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h1 class="mb-4">
Berita & Kegiatan
</h1>

<div class="row">

<?php

while($b=mysqli_fetch_array($data)){

?>

<div class="col-md-4 mb-4">

<div class="card h-100">

<img
src="uploads/<?= $b['gambar'] ?>"
class="card-img-top"
style="height:220px;object-fit:cover;">

<div class="card-body">

<h5>
<?= $b['judul'] ?>
</h5>

<p>

<?= substr(
strip_tags($b['isi']),
0,
120
) ?>

...

</p>

<a
href="detail-berita.php?id=<?= $b['id'] ?>"
class="btn btn-primary">

Baca Selengkapnya

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>