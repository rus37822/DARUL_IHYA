<?php
include '../koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "UPDATE user SET status='nonaktif' WHERE id='$id'");

header("location:user.php");
?>