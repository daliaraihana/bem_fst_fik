<?php

include 'config/koneksi.php';

if(isset($_POST['kirim'])){

$nama = $_POST['nama'];
$isi  = $_POST['isi'];

mysqli_query($conn,"
INSERT INTO aspirasi
(
nama,
isi
)

VALUES
(
'$nama',
'$isi'
)
");

echo "
<script>
alert('Aspirasi berhasil dikirim');
window.location='aspirasi.php';
</script>
";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Aspirasi Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2>Kirim Aspirasi</h2>

<form method="POST">

<input
class="form-control mb-3"
type="text"
name="nama"
placeholder="Nama">

<textarea
class="form-control mb-3"
name="isi"
rows="6"
placeholder="Tulis aspirasi"></textarea>

<button
class="btn btn-success"
name="kirim">

Kirim Aspirasi

</button>

</form>

</div>

</body>
</html>