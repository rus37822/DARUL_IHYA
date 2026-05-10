<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE user SET status='aktif' WHERE id='$id'");

header("location:verifikasi.php");
?>