<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,"
SELECT * FROM admin
WHERE username='$username'
AND password='$password'
");

if(mysqli_num_rows($query)>0){

$_SESSION['admin']=true;

header("Location:dashboard.php");

}else{

echo "
<script>
alert('Username atau Password Salah');
</script>
";

}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f2e9f7;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.card{
width:400px;
border:none;
border-radius:25px;
box-shadow:0 10px 30px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="card">

<div class="card-body p-5">

<h2 class="text-center mb-4">
Login Admin
</h2>

<form method="POST">

<input
class="form-control mb-3"
type="text"
name="username"
placeholder="Username">

<input
class="form-control mb-3"
type="password"
name="password"
placeholder="Password">

<button
class="btn btn-primary w-100"
name="login">

Login

</button>

</form>

</div>

</div>

</body>
</html>