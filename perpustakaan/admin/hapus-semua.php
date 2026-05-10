<?php
include '../koneksi.php';
mysqli_query($conn, "DELETE FROM aktivitas_user");
header("location:aktivitas.php");