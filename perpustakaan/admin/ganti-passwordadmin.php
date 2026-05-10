<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['login'])){
  header("location:../login.php");
  exit;
}

if(isset($_POST['ubah'])){
  $lama = $_POST['lama'];
  $baru = $_POST['baru'];
  $konfirmasi = $_POST['konfirmasi'];

  $data = mysqli_query($conn, "SELECT * FROM admin WHERE id=1");
  $admin = mysqli_fetch_assoc($data);

  if($lama != $admin['password']){
    $error = "Password lama salah!";
  } 
  elseif($baru != $konfirmasi){
    $error = "Konfirmasi password tidak cocok!";
  } 
  else {

    $query = mysqli_query($conn, "UPDATE admin SET password='$baru' WHERE id=1");

    if($query){
      $success = "Password berhasil diganti!";
    } else {
      $error = "Gagal mengganti password!";
    }

  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ganti Password</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root{
  --teal:#0a6b66;
  --teal-dark:#063f3c;
  --teal-mid:#0d8a84;
  --teal-lt:#e6f5f4;
  --ink:#111c24;
  --muted:#6b7a8d;
  --border:#dce4ee;
  --card:#ffffff;
  --bg:#f2f5f9;
  --danger:#e05252;
  --danger-lt:#fdf0f0;
  --ok:#2aaa6e;
  --ok-lt:#edfaf4;
  --sidebar-w:240px;
  --topbar-h:58px;
  --radius:14px;
  --shadow:0 2px 16px rgba(10,107,102,.07);
  --shadow-md:0 6px 24px rgba(10,107,102,.11);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:'DM Sans',sans-serif;
  background:var(--bg);
  color:var(--ink);
}

a{
  text-decoration:none;
  color:inherit;
}

/* LAYOUT */
.wrapper{
  display:flex;
  min-height:100vh;
}

/* SIDEBAR */
.sidebar{
  width:var(--sidebar-w);
  background:var(--teal-dark);
  position:sticky;
  top:0;
  height:100vh;
  overflow-y:auto;
  flex-shrink:0;
  z-index:300;
  transition:.3s;
}

.sidebar-brand{
  padding:22px 18px 16px;
  border-bottom:1px solid rgba(255,255,255,.08);
  display:flex;
  align-items:center;
  gap:10px;
}

.sidebar-brand-icon{
  width:36px;
  height:36px;
  border-radius:10px;
  background:rgba(255,255,255,.12);
  display:grid;
  place-items:center;
  font-size:17px;
}

.sidebar-brand-text{
  font-family:'Playfair Display',serif;
  font-size:15px;
  font-weight:700;
  color:#fff;
}

.sidebar-brand-sub{
  font-size:11px;
  color:rgba(255,255,255,.45);
}

.sidebar-nav{
  padding:12px 10px;
}

.sidebar-label{
  font-size:10px;
  font-weight:700;
  letter-spacing:1px;
  text-transform:uppercase;
  color:rgba(255,255,255,.35);
  padding:14px 8px 6px;
}

.sidebar-nav a{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 12px;
  margin-bottom:4px;
  border-radius:10px;
  color:rgba(255,255,255,.72);
  font-size:13px;
  font-weight:500;
  transition:.2s;
}

.sidebar-nav a:hover,
.sidebar-nav a.active{
  background:rgba(255,255,255,.1);
  color:#fff;
}

.sidebar-footer{
  padding:12px;
  border-top:1px solid rgba(255,255,255,.08);
}

.btn-logout{
  width:100%;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:10px;
  border-radius:10px;
  background:rgba(224,82,82,.18);
  color:#ff9d9d !important;
  font-size:13px;
  font-weight:600;
}

/* MAIN */
.main{
  flex:1;
  display:flex;
  flex-direction:column;
  min-width:0;
}

.topbar{
  display:none;
  height:var(--topbar-h);
  background:#fff;
  border-bottom:1px solid var(--border);
  padding:0 18px;
  align-items:center;
  justify-content:space-between;
  position:sticky;
  top:0;
  z-index:200;
  box-shadow:var(--shadow);
}

.topbar-title{
  font-family:'Playfair Display',serif;
  font-size:16px;
  font-weight:700;
}

.hamburger{
  width:34px;
  height:34px;
  border:none;
  background:none;
  font-size:24px;
  cursor:pointer;
}

.content{
  padding:28px;
  flex:1;
}

/* HEADER */
.page-header{
  margin-bottom:22px;
}

.page-header h2{
  font-family:'Playfair Display',serif;
  font-size:24px;
  font-weight:700;
}

.page-header p{
  font-size:13px;
  color:var(--muted);
  margin-top:4px;
}

/* PANEL */
.panel{
  background:var(--card);
  border-radius:var(--radius);
  border:1px solid var(--border);
  box-shadow:var(--shadow);
  overflow:hidden;
  max-width:720px;
  animation:fadeUp .35s ease;
}

.panel-header{
  padding:18px 20px;
  border-bottom:1px solid var(--border);
}

.panel-title{
  font-family:'Playfair Display',serif;
  font-size:17px;
  font-weight:700;
}

.form-area{
  padding:22px 20px;
}

.alert{
  padding:12px 14px;
  border-radius:10px;
  margin-bottom:16px;
  font-size:13px;
  font-weight:500;
}

.error{
  background:var(--danger-lt);
  color:var(--danger);
}

.success{
  background:var(--ok-lt);
  color:var(--ok);
}

.form-group{
  margin-bottom:16px;
}

.form-group label{
  display:block;
  margin-bottom:6px;
  font-size:13px;
  font-weight:600;
  color:#425466;
}

.input-wrap{
  position:relative;
}

.input-wrap input{
  width:100%;
  padding:13px 45px 13px 14px;
  border:1.5px solid var(--border);
  border-radius:10px;
  outline:none;
  font-family:inherit;
  transition:.2s;
  background:#fff;
}

.input-wrap input:focus{
  border-color:var(--teal-mid);
  box-shadow:0 0 0 3px rgba(13,138,132,.12);
}

.eye-btn{
  position:absolute;
  right:10px;
  top:50%;
  transform:translateY(-50%);
  width:30px;
  height:30px;
  border:none;
  border-radius:8px;
  background:var(--bg);
  cursor:pointer;
}

.form-actions{
  margin-top:20px;
}

.btn-submit{
  width:100%;
  border:none;
  padding:13px;
  border-radius:10px;
  background:var(--teal);
  color:#fff;
  font-weight:600;
  cursor:pointer;
  transition:.2s;
}

.btn-submit:hover{
  background:var(--teal-mid);
  transform:translateY(-1px);
}

/* OVERLAY */
.overlay{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.4);
  backdrop-filter:blur(3px);
  z-index:250;
}

.overlay.active{
  display:block;
}

/* ANIM */
@keyframes fadeUp{
  from{
    opacity:0;
    transform:translateY(10px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

/* MOBILE */
@media(max-width:768px){

  .sidebar{
    position:fixed;
    left:-100%;
  }

  .sidebar.active{
    left:0;
  }

  .topbar{
    display:flex;
  }

  .content{
    padding:18px 14px 40px;
  }

  .panel{
    max-width:100%;
  }

}
</style>
</head>

<body>

<div class="overlay" id="overlay"></div>

<div class="wrapper">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

  <div class="sidebar-brand">
    <div class=""></div>

    <div>
      <div class="sidebar-brand-text">Darul Ihya</div>
      <div class="sidebar-brand-sub">Panel Admin</div>
    </div>
  </div>

  <nav class="sidebar-nav">

    <div class="sidebar-label">Menu Utama</div>

    <a href="dashboard.php">Dashboard</a>
    <a href="tambah.php">Tambah Buku</a>
    <a href="peminjaman.php">Peminjaman</a>
    <a href="verifikasi.php">Verifikasi</a>

    <div class="sidebar-label">Pengaturan</div>

    <a href="user.php">User</a>
    <a href="ganti-passwordadmin.php" class="active">Password</a>
    <a href="aktivitas.php">Aktivitas</a>

  </nav>

  <div class="sidebar-footer">
    <a href="../login.php" class="btn-logout">Keluar</a>
  </div>

</aside>

<!-- MAIN -->
<div class="main">

  <div class="topbar">
    <button class="hamburger" id="btnMenu">☰</button>
    <div class="topbar-title">Ganti Password</div>
    <div style="width:34px"></div>
  </div>

  <div class="content">

    <div class="page-header">
      <h2>🔑 Ganti Password</h2>
      <p>Perbarui password admin untuk menjaga keamanan akun.</p>
    </div>

    <div class="panel">

      <div class="panel-header">
        <div class="panel-title">
          Form Ganti Password
        </div>
      </div>

      <div class="form-area">

        <?php if(isset($error)){ ?>
          <div class="alert error">
            <?= $error ?>
          </div>
        <?php } ?>

        <?php if(isset($success)){ ?>
          <div class="alert success">
            <?= $success ?>
          </div>
        <?php } ?>

        <form method="POST">

          <div class="form-group">
            <label>Password Lama</label>

            <div class="input-wrap">
              <input type="password" name="lama" id="lama" required>

              <button 
              type="button"
              class="eye-btn"
              onclick="togglePass('lama')">
              👁
              </button>
            </div>
          </div>

          <div class="form-group">
            <label>Password Baru</label>

            <div class="input-wrap">
              <input type="password" name="baru" id="baru" required>

              <button 
              type="button"
              class="eye-btn"
              onclick="togglePass('baru')">
              👁
              </button>
            </div>
          </div>

          <div class="form-group">
            <label>Konfirmasi Password</label>

            <div class="input-wrap">
              <input type="password" name="konfirmasi" id="konfirmasi" required>

              <button 
              type="button"
              class="eye-btn"
              onclick="togglePass('konfirmasi')">
              👁
              </button>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn-submit" name="ubah">
              Simpan Password Baru
            </button>
          </div>

        </form>

      </div>

    </div>

  </div>

</div>
</div>

<script>
const btn = document.getElementById("btnMenu");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");

btn.onclick = function(){
  sidebar.classList.toggle("active");
  overlay.classList.toggle("active");
};

overlay.onclick = function(){
  sidebar.classList.remove("active");
  overlay.classList.remove("active");
};

function togglePass(id){
  let input = document.getElementById(id);

  input.type = input.type === "password"
  ? "text"
  : "password";
}
</script>

</body>
</html>