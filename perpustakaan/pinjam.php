<?php
include 'koneksi.php';

$id = $_POST['id_buku'];
$nama = $_POST['nama'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$jumlah = $_POST['jumlah'];

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$b = mysqli_fetch_array($data);

if($jumlah > $b['stok']){
  echo "<script>alert('Stok tidak cukup');window.history.back();</script>";
  exit;
}

// INSERT
$query = mysqli_query($conn, "INSERT INTO peminjaman 
(nama, judul_buku, id_buku, tanggal_pinjam, tanggal_kembali, status, jumlah)
VALUES
('$nama','$b[judul]','$id','$tgl_pinjam','$tgl_kembali','Dipinjam','$jumlah')");

if(!$query){
  die("Error: " . mysqli_error($conn));
}

// UPDATE STOK


header("location:berhasil.php?judul=".$b['judul']);
exit;
?>