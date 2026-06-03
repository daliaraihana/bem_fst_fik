<?php

include 'config/koneksi.php';

if(isset($_POST['daftar'])){

$nama     = $_POST['nama'];
$nim      = $_POST['nim'];
$prodi    = $_POST['prodi'];
$angkatan = $_POST['angkatan'];
$email    = $_POST['email'];
$nohp     = $_POST['nohp'];
$alasan   = $_POST['alasan'];

mysqli_query($conn,"
INSERT INTO anggota
(
nama,
nim,
prodi,
angkatan,
email,
nohp,
alasan
)

VALUES
(
'$nama',
'$nim',
'$prodi',
'$angkatan',
'$email',
'$nohp',
'$alasan'
)
");

echo "
<script>
alert('Pendaftaran berhasil');
window.location='pendaftaran.php';
</script>
";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Pendaftaran Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h2 class="mb-4">
Pendaftaran Anggota BEM
</h2>

<form method="POST">

<input
class="form-control mb-3"
type="text"
name="nama"
placeholder="Nama Lengkap"
required>

<input
class="form-control mb-3"
type="text"
name="nim"
placeholder="NIM"
required>

<select
class="form-select mb-3"
name="prodi">

<option>Teknik Informatika</option>
<option>Sistem Informasi</option>
<option>Sistem Komputer</option>
<option>Statistika dan Sains Data</option>
<option>Teknik Mesin</option>
<option>Farmasi</option>

</select>

<input
class="form-control mb-3"
type="text"
name="angkatan"
placeholder="Angkatan">

<input
class="form-control mb-3"
type="email"
name="email"
placeholder="Email">

<input
class="form-control mb-3"
type="text"
name="nohp"
placeholder="Nomor HP">

<textarea
class="form-control mb-3"
name="alasan"
rows="5"
placeholder="Alasan Bergabung"></textarea>

<button
class="btn btn-primary"
name="daftar">

Daftar

</button>

</form>

</div>

</body>
</html>