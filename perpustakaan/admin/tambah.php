<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
  $judul   = $_POST['judul'];
  $penulis = $_POST['penulis'];
  $stok    = $_POST['stok'];

  $cover = $_FILES['cover']['name'];
  $tmp   = $_FILES['cover']['tmp_name'];

  // VALIDASI EXTENSION
  $ext = strtolower(pathinfo($cover, PATHINFO_EXTENSION));
  $allowed = ['jpg','jpeg','png'];

  if(!in_array($ext, $allowed)){
    echo "<script>alert('Cover harus JPG/PNG!');</script>";
  } else {

    // AUTO RENAME FILE
    $newName = time().'.'.$ext;
    move_uploaded_file($tmp, "../cover/".$newName);

    $isi = isset($_POST['isi']) ? $_POST['isi'] : '';

    $query = "INSERT INTO buku (judul, penulis, stok, cover, isi) 
          VALUES ('$judul','$penulis','$stok','$newName','$isi')";

    if(mysqli_query($conn, $query)){
      header("location:dashboard.php");
    } else {
      echo "ERROR: " . mysqli_error($conn);
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Buku · Admin Perpustakaan</title>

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
  --radius:14px;
  --shadow:0 2px 16px rgba(10,107,102,.07);
  --shadow-md:0 8px 24px rgba(10,107,102,.12);
  --sidebar-w:240px;
  --topbar-h:58px;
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
  overflow-x:hidden;
}

a{
  text-decoration:none;
  color:inherit;
}

::-webkit-scrollbar{
  width:5px;
}

::-webkit-scrollbar-thumb{
  background:var(--teal-mid);
  border-radius:99px;
}

/* LAYOUT */
.layout{
  display:flex;
  min-height:100vh;
}

/* SIDEBAR */
.sidebar{
  width:var(--sidebar-w);
  background:var(--teal-dark);

  display:flex;
  flex-direction:column;
  flex-shrink:0;

  position:sticky;
  top:0;

  height:100vh;
  overflow-y:auto;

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
  color:rgba(255,255,255,.4);
}

.sidebar-nav{
  flex:1;
  padding:12px 10px;

  display:flex;
  flex-direction:column;
  gap:2px;
}

.sidebar-label{
  font-size:10px;
  font-weight:700;
  letter-spacing:1px;
  text-transform:uppercase;

  color:rgba(255,255,255,.32);

  padding:14px 8px 5px;
}

.sidebar-nav a{
  display:flex;
  align-items:center;
  gap:10px;

  padding:10px 12px;
  border-radius:10px;

  color:rgba(255,255,255,.72);
  font-size:13.5px;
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
  display:flex;
  align-items:center;
  justify-content:center;

  width:100%;
  height:44px;

  border-radius:10px;

  background:rgba(224,82,82,.18);
  color:#ff9d9d;

  font-size:13px;
  font-weight:600;

  transition:.2s;
}

.btn-logout:hover{
  background:rgba(224,82,82,.28);
}

/* MAIN */
.main{
  flex:1;
  display:flex;
  flex-direction:column;
  min-width:0;
}

/* TOPBAR */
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

  cursor:pointer;
  font-size:23px;

  border-radius:8px;
}

/* CONTENT */
.content{
  flex:1;
  padding:28px;

  display:flex;
  flex-direction:column;
  align-items:center;
}

/* PAGE HEADER */
.page-header{
  width:100%;
  max-width:720px;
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

/* FORM CARD */
.form-card{
  width:100%;
  max-width:720px;

  background:var(--card);

  border:1px solid var(--border);
  border-radius:18px;

  padding:24px;

  box-shadow:var(--shadow);

  animation:fadeUp .35s ease;
}

.form-grid{
  display:grid;
  gap:18px;
}

/* FORM */
.form-group{
  display:flex;
  flex-direction:column;
}

.form-group label{
  font-size:13px;
  font-weight:600;
  color:#415164;

  margin-bottom:7px;
}

.form-group input,
.form-group textarea{
  width:100%;

  padding:13px 14px;

  border-radius:12px;
  border:1.5px solid var(--border);

  background:#fff;

  font-family:inherit;
  font-size:14px;
  color:var(--ink);

  outline:none;
  transition:.25s;
}

.form-group input:hover,
.form-group textarea:hover{
  border-color:#c7d5e3;
}

.form-group input:focus,
.form-group textarea:focus{
  border-color:var(--teal-mid);
  box-shadow:0 0 0 4px rgba(13,138,132,.1);
}

textarea{
  resize:none;
  min-height:170px;
  line-height:1.6;
}

input[type=file]{
  cursor:pointer;
  background:#fafcff;
}

/* PREVIEW */
.preview{
  margin-top:12px;

  width:100%;
  height:220px;

  border:2px dashed #ccd7e2;
  border-radius:16px;

  overflow:hidden;

  display:flex;
  align-items:center;
  justify-content:center;

  background:#f8fbfd;
  color:var(--muted);

  font-size:14px;
  font-weight:500;

  transition:.25s;
}

.preview:hover{
  border-color:var(--teal-mid);
}

.preview img{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* BUTTON */
.form-action{
  display:flex;
  justify-content:flex-end;
  gap:10px;
  margin-top:8px;
}

.btn{
  height:44px;

  border:none;
  border-radius:11px;

  font-family:inherit;
  font-size:13px;
  font-weight:600;

  cursor:pointer;
  transition:.25s;

  display:flex;
  align-items:center;
  justify-content:center;
}

.btn-save{
  width:170px;

  background:linear-gradient(135deg,var(--teal),var(--teal-mid));
  color:#fff;

  box-shadow:0 8px 18px rgba(10,107,102,.16);
}

.btn-save:hover{
  transform:translateY(-2px);
}

.btn-cancel{
  width:120px;

  background:#fff;
  border:1.5px solid var(--border);

  color:var(--muted);
}

.btn-cancel:hover{
  background:#f8fafc;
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
    top:0;
    bottom:0;
  }

  .sidebar.open{
    left:0;
  }

  .topbar{
    display:flex;
  }

  .content{
    padding:18px 14px 42px;
  }

  .page-header{
    max-width:100%;
  }

  .page-header h2{
    font-size:22px;
  }

  .form-card{
    max-width:100%;
    padding:20px;
    border-radius:16px;
  }

  .preview{
    height:180px;
  }

  .form-action{
    flex-direction:column;
  }

  .btn-save,
  .btn-cancel{
    width:100%;
  }
}
</style>
</head>

<body>

<div class="overlay" id="overlay"></div>

<div class="layout">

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
      <a href="tambah.php" class="active">Tambah Buku</a>
      <a href="peminjaman.php">Peminjaman</a>
      <a href="verifikasi.php">Verifikasi</a>

      <div class="sidebar-label">Pengaturan</div>

      <a href="user.php">User</a>
      <a href="ganti-passwordadmin.php">Password</a>
      <a href="aktivitas.php">Aktivitas</a>

    </nav>

    <div class="sidebar-footer">
      <a href="../login.php" class="btn-logout">Keluar</a>
    </div>

  </aside>

  <!-- MAIN -->
  <div class="main">

    <div class="topbar">
      <button class="hamburger" id="hamburger">☰</button>

      <div class="topbar-title">Tambah Buku</div>

      <div style="width:34px"></div>
    </div>

    <div class="content">

      <div class="page-header">
        <h2>📚 Tambah Buku</h2>
        <p>Tambahkan koleksi buku baru ke perpustakaan.</p>
      </div>

      <div class="form-card">

        <form method="POST" enctype="multipart/form-data">

          <div class="form-grid">

            <div class="form-group">
              <label>Judul Buku</label>
              <input type="text" name="judul" required>
            </div>

            <div class="form-group">
              <label>Penulis</label>
              <input type="text" name="penulis" required>
            </div>

            <div class="form-group">
              <label>Isi Buku (Opsional)</label>
              <textarea name="isi" placeholder="Isi buku untuk dibaca langsung..."></textarea>
            </div>

            <div class="form-group">
              <label>Jumlah Stok</label>
              <input type="number" name="stok" required>
            </div>

            <div class="form-group">
              <label>Cover Buku</label>

              <input type="file" name="cover" id="coverInput" required>

              <div class="preview" id="previewBox">
                Preview Cover
              </div>
            </div>

            <div class="form-action">

              <button class="btn btn-save" name="simpan">
                💾 Simpan Buku
              </button>

              <a href="dashboard.php" class="btn btn-cancel">
                Batal
              </a>

            </div>

          </div>

        </form>

      </div>

    </div>

  </div>

</div>

<script>
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const hamburger = document.getElementById('hamburger');

hamburger.onclick = () => {
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
};

overlay.onclick = () => {
  sidebar.classList.remove('open');
  overlay.classList.remove('active');
};

// PREVIEW IMAGE
const input = document.getElementById("coverInput");
const preview = document.getElementById("previewBox");

input.addEventListener("change", function(){

  const file = this.files[0];

  if(file){

    const reader = new FileReader();

    reader.onload = function(e){
      preview.innerHTML = `<img src="${e.target.result}">`;
    }

    reader.readAsDataURL(file);
  }

});
</script>

</body>
</html>