<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  mysqli_query($conn, "INSERT INTO user VALUES(NULL,'$u','$p','pending')");
  $success = "✅ Akun berhasil dibuat! Tunggu verifikasi admin.";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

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

/* CARD */
.register-box {
  background: white;
  padding: 30px 25px;
  width: 100%;
  max-width: 350px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  text-align: center;
  animation: fadeIn 0.5s ease;
}

.register-box h2 {
  margin-bottom: 20px;
  color: #0b7c77;
}

/* ALERT */
.alert-success {
  background: #eafaf1;
  color: #27ae60;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 15px;
  font-size: 14px;
  border-left: 5px solid #2ecc71;
  animation: fadeIn 0.4s ease;
}

/* INPUT */
.input-group {
  position: relative;
}

.register-box input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border-radius: 8px;
  border: 1px solid #ccc;
  outline: none;
  font-size: 14px;
}

.register-box input:focus {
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
.register-box button {
  width: 100%;
  padding: 12px;
  background: #0b7c77;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

.register-box button:hover {
  background: #095c59;
}

/* LINK */
.register-box a {
  color: #0b7c77;
  text-decoration: none;
}

.register-box a:hover {
  text-decoration: underline;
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
  .register-box {
    padding: 25px 20px;
  }

  .register-box h2 {
    font-size: 20px;
  }

  .alert-success {
    font-size: 13px;
  }
}
</style>

</head>

<body>

<div class="register-box">
  <h2>📝 Register</h2>

  <!-- NOTIF -->
  <?php if(isset($success)) { ?>
    <div class="alert-success">
      <?php echo $success; ?>
    </div>

    <script>
      setTimeout(() => {
        window.location.href = "login.php";
      }, 2000);
    </script>
  <?php } ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>

    <div class="input-group">
      <input type="password" name="password" id="password" placeholder="Password" required>
      <span class="show-pass" onclick="togglePass()"></span>
    </div>

    <button name="daftar">Daftar</button>
  </form>

  <p style="margin-top:10px;">
    Sudah punya akun? <a href="login.php">Login</a>
  </p>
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