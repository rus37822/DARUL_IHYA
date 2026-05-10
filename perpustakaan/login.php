<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$u' AND password='$p'");

  if(mysqli_num_rows($cek) > 0){

    $data = mysqli_fetch_assoc($cek);

    if($data['status'] == 'nonaktif'){
      $error = "❌ Akun dinonaktifkan admin!";
    }
    elseif(empty($data['status']) || strtolower(trim($data['status'])) == 'pending'){
      $error = "⏳ Akun belum diverifikasi admin!";
    }
    else {

      // ✅ SESSION
      $_SESSION['user'] = $u;

      // ✅ SIMPAN LOGIN TIME
      mysqli_query($conn, "INSERT INTO aktivitas_user (username, login_time) VALUES ('$u', NOW())");

      // ✅ SIMPAN ID LOGIN
      $_SESSION['login_id'] = mysqli_insert_id($conn);

      // ✅ MASUK
      header("location:dbuser.php");
      exit;
    }

  } else {
    $error = "⚠️ Username atau password salah!";
  }
}
?>


<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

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
  padding: 20px;
}

/* BOX */
.login-box {
  background: white;
  padding: 30px 25px;
  width: 100%;
  max-width: 350px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  text-align: center;
  animation: fadeIn 0.5s ease;
}

.login-box h2 {
  margin-bottom: 20px;
  color: #0b7c77;
}

/* ALERT */
.alert {
  background: #ffe6e6;
  color: #c0392b;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 15px;
  font-size: 14px;
  border-left: 5px solid #e74c3c;
  animation: fadeIn 0.4s ease;
}

/* INPUT */
.input-group {
  position: relative;
}

.login-box input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #ccc;
  outline: none;
  font-size: 14px;
}

.login-box input:focus {
  border-color: #0b7c77;
}

/* ICON PASSWORD */
.show-pass {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  font-size: 14px;
  color: gray;
}

/* BUTTON */
.login-box button {
  width: 100%;
  padding: 12px;
  background: #0b7c77;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

.login-box button:hover {
  background: #095c59;
}

/* LINK */
.login-box a {
  color: #0b7c77;
  text-decoration: none;
}

.login-box a:hover {
  text-decoration: underline;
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

/* RESPONSIVE */
@media (max-width: 480px) {
  .login-box {
    padding: 25px 20px;
  }

  .login-box h2 {
    font-size: 20px;
  }

  .alert {
    font-size: 13px;
  }
}
</style>

</head>

<body>

<div class="login-box">
  <h2>Login Guru/Siswa</h2>

  <?php if(isset($error)) { ?>
    <div class="alert">
      <?php echo $error; ?>
    </div>
  <?php } ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>

    <div class="input-group">
      <input type="password" name="password" id="password" placeholder="Password" required>
      <span class="show-pass" onclick="togglePass()"></span>
    </div>

    <button name="login">Login</button>
  </form>

  <p style="margin-top:10px;">
    Belum punya akun? <a href="register.php">Daftar</a>
  </p>

  <a href="../index.php" class="btn-kembali">⬅ Kembali</a>
</div>

<script>
function togglePass(){
  var p = document.getElementById("password");
  if(p.type === "password"){
    p.type = "text";
  } else {
    p.type = "password";
  }
}
</script>

</body>
</html>