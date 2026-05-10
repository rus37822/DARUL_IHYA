<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE peminjaman SET status='Dikembalikan' WHERE id='$id'");

header("location:peminjaman.php");
?>