<?php
$judul = $_GET['judul'];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Berhasil</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', sans-serif;
}

body{
  background:linear-gradient(135deg,#0b7c77,#0f9b95);
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  animation: fadePage 0.6s ease;
}

/* BOX */
.box{
  background:white;
  padding:30px;
  border-radius:15px;
  text-align:center;
  width:90%;
  max-width:350px;
  box-shadow:0 10px 25px rgba(0,0,0,0.2);

  /* animasi muncul */
  animation: zoomIn 0.5s ease;
}

h2{
  color:#2ecc71;
  margin-bottom:10px;
}

p{
  font-size:14px;
  color:#333;
}

/* BUTTON */
a{
  display:block;
  margin-top:20px;
  padding:12px;
  background:#0b7c77;
  color:white;
  text-decoration:none;
  border-radius:8px;
  transition:0.3s;
}

a:hover{
  background:#095c59;
  transform: translateY(-2px);
}

/* ANIMASI */
@keyframes fadePage{
  from{
    opacity:0;
  }
  to{
    opacity:1;
  }
}

@keyframes zoomIn{
  from{
    transform: scale(0.8);
    opacity:0;
  }
  to{
    transform: scale(1);
    opacity:1;
  }
}
</style>
</head>

<body>

<div class="box">
  <h2>✅ Berhasil!</h2>
  <p>Buku <b><?php echo $judul; ?></b> berhasil dipinjam</p>

  <a href="dbuser.php">⬅ Kembali</a>
</div>

</body>
</html>