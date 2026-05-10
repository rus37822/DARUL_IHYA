<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  $query = mysqli_query($conn, "UPDATE user SET username='$u', password='$p' WHERE id='$id'");

  if($query){
    header("location:berhasil-update.php?user=".$u);
    exit;
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', sans-serif;
}

body {
  background: linear-gradient(135deg, #0b7c77, #0f9b95);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 15px;

  animation: fadePage 0.6s ease;
}

/* BOX */
.box {
  background: white;
  padding: 25px;
  border-radius: 15px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);

  transform: scale(0.9);
  opacity: 0;
  animation: zoomIn 0.5s ease forwards;
}

/* JUDUL */
h3 {
  text-align: center;
  margin-bottom: 15px;
  color: #0b7c77;
  font-size: 20px;
}

/* INPUT */
input {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  border-radius: 10px;
  border: 1px solid #ccc;
  font-size: 14px;
  transition: 0.3s;
}

input:focus{
  border-color: #0b7c77;
  outline: none;
  box-shadow: 0 0 5px rgba(11,124,119,0.4);
}

/* BUTTON */
button {
  width: 100%;
  padding: 12px;
  background: #0b7c77;
  color: white;
  border: none;
  border-radius: 10px;
  margin-top: 10px;
  font-size: 15px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #095c59;
  transform: translateY(-2px);
}

/* BACK */
.back {
  display: block;
  margin-top: 10px;
  text-align: center;
  text-decoration: none;
  color: #0b7c77;
  font-size: 14px;
  transition: 0.3s;
}

.back:hover{
  transform: translateY(-2px);
}

/* ANIMASI */
@keyframes fadePage{
  from{ opacity:0; }
  to{ opacity:1; }
}

@keyframes zoomIn{
  to{
    opacity:1;
    transform: scale(1);
  }
}

/* RESPONSIVE */
@media (max-width: 600px) {
  h3 {
    font-size: 18px;
  }
}
</style>
</head>

<body>

<div class="box">
  <h3>Edit User</h3>

  <form method="POST">
    <input type="text" name="username" value="<?php echo $d['username']; ?>" required>
    <input type="text" name="password" value="<?php echo $d['password']; ?>" required>
    <button name="update">Update</button>
  </form>

  <a href="user.php" class="back">⬅ Kembali</a>
</div>

</body>
</html>