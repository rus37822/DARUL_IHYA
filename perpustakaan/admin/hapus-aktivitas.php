<?php
session_start();
include '../koneksi.php';

if(isset($_GET['id'])){
  $id = $_GET['id'];

  mysqli_query($conn, "DELETE FROM aktivitas_user WHERE id='$id'");
}

header("location:aktivitas.php");
exit;