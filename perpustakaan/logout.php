<?php
session_start();
include 'koneksi.php';

// ✅ UPDATE LOGOUT TIME
if(isset($_SESSION['login_id'])){
  $id = $_SESSION['login_id'];
  mysqli_query($conn, "UPDATE aktivitas_user SET logout_time=NOW() WHERE id='$id'");
}

// ✅ HAPUS SESSION
session_destroy();

// ✅ BALIK KE LOGIN
header("location:login.php");
exit;
?>