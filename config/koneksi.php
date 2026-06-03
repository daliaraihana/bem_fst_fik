<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "bem_fst_fik";

$conn = mysqli_connect(
$host,
$user,
$pass,
$db
);

if(!$conn){
    die("Koneksi database gagal");
}
?>