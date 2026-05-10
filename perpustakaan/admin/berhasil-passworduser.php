<?php
$user = $_GET['user'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Berhasil</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
  background: linear-gradient(135deg,#0b7c77,#0f9b95);
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  font-family:sans-serif;
}

.box{
  background:white;
  padding:30px;
  border-radius:15px;
  text-align:center;
  animation:fadeUp 0.5s ease;
}

h2{ color:#2ecc71; }

a{
  display:block;
  margin-top:15px;
  padding:10px;
  background:#0b7c77;
  color:white;
  text-decoration:none;
  border-radius:8px;
}

@keyframes fadeUp{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<div class="box">
  <h2>✅ Berhasil!</h2>
  <p>User <b><?php echo $user; ?></b> berhasil diupdate</p>
  <a href="user.php">⬅ Kembali</a>
</div>

</body>
</html>