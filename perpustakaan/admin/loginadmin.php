<?php
session_start();
include '../koneksi.php';

$error = "";

if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p'");

  if(mysqli_num_rows($cek) > 0){
    $_SESSION['login'] = true;
    header("location:dashboard.php");
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin</title>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', sans-serif;
}

body {
  min-height: 100vh;
  background: linear-gradient(135deg, #ececf1, #0b7c77);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 15px;
}

/* BOX */
.login-box {
  background: white;
  padding: 25px;
  width: 100%;
  max-width: 350px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  text-align: center;
  animation: fadeIn 0.5s ease;
}

.login-box h2 {
  margin-bottom: 15px;
  color: #0b7c77;
  font-size: 18px;
}

/* ALERT */
.alert {
  background: #fdecea;
  color: #e74c3c;
  padding: 8px;
  border-radius: 6px;
  margin-bottom: 10px;
  font-size: 13px;
}

/* INPUT */
.login-box input {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
}

.login-box input:focus {
  border-color: #0b7c77;
  outline: none;
}

/* BUTTON */
.login-box button {
  width: 100%;
  padding: 10px;
  background: #0b7c77;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-top: 10px;
  font-size: 14px;
  transition: 0.3s;
}

.login-box button:hover {
  background: #095c59;
}

/* ANIMASI */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* RESPONSIVE TAMBAHAN */
@media (max-width: 400px){
  .login-box {
    padding: 20px;
  }

  .login-box h2 {
    font-size: 16px;
  }
}





/* KEMBALI */
.btn-kembali {
  display: block;
  margin-top: 15px;
  padding: 10px;
  border: 1px solid #0b7c77;
  color: #0b7c77;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s;
}

.btn-kembali:hover {
  background: #0b7c77;
  color: white;
  transform: translateY(-2px);
}
</style>

</head>

<body>

<div class="login-box">
  <h2>🔐 Login Admin</h2>

  <?php if($error) { ?>
    <div class="alert"><?php echo $error; ?></div>
  <?php } ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>

    <a href="../login.php" class="btn-kembali">⬅ Kembali</a>

  </form>
</div>

</body>
</html>