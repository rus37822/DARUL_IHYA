<?php
include '../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola User</title>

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
  --warn:#e07b22;
  --warn-lt:#fef3e8;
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
}

.panel-header{
  padding:18px 20px;
  border-bottom:1px solid var(--border);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
}

.panel-title{
  font-family:'Playfair Display',serif;
  font-size:17px;
  font-weight:700;
}

/* SEARCH */
.search-wrap{
  display:flex;
  align-items:center;
  gap:8px;
  background:var(--bg);
  border:1.5px solid var(--border);
  border-radius:999px;
  padding:8px 14px;
  width:240px;
  transition:.2s;
}

.search-wrap:focus-within{
  border-color:var(--teal-mid);
  box-shadow:0 0 0 3px rgba(13,138,132,.12);
}

.search-wrap input{
  width:100%;
  border:none;
  background:none;
  outline:none;
  font-size:13px;
  font-family:inherit;
}

/* USER LIST */
.user-list{
  padding:8px 0;
}

.user-card{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:15px;
  padding:16px 20px;
  border-bottom:1px solid var(--border);
  transition:.2s;
  animation:fadeUp .35s ease both;
}

.user-card:last-child{
  border-bottom:none;
}

.user-card:hover{
  background:#fafcff;
}

.user-left{
  flex:1;
  min-width:0;
}

.username{
  font-size:15px;
  font-weight:600;
  margin-bottom:5px;
}

.pass{
  font-size:13px;
  color:var(--muted);
  margin-bottom:8px;
  display:flex;
  align-items:center;
  gap:6px;
  flex-wrap:wrap;
}

.eye-btn{
  border:none;
  background:var(--bg);
  width:28px;
  height:28px;
  border-radius:8px;
  cursor:pointer;
}

.badge{
  display:inline-flex;
  align-items:center;
  padding:5px 10px;
  border-radius:999px;
  font-size:11px;
  font-weight:700;
  text-transform:capitalize;
}

.aktif{
  background:var(--ok-lt);
  color:var(--ok);
}

.pending{
  background:var(--warn-lt);
  color:var(--warn);
}

.nonaktif{
  background:var(--danger-lt);
  color:var(--danger);
}

/* ACTION */
.actions{
  display:flex;
  gap:8px;
  flex-shrink:0;
}

.btn{
  padding:8px 12px;
  border-radius:8px;
  font-size:12px;
  font-weight:600;
  transition:.2s;
}

.btn:hover{
  transform:translateY(-1px);
}

.edit{
  background:var(--warn-lt);
  color:var(--warn);
}

.disable{
  background:var(--danger-lt);
  color:var(--danger);
}

.enable{
  background:var(--ok-lt);
  color:var(--ok);
}

/* EMPTY */
.empty{
  padding:40px 20px;
  text-align:center;
  color:var(--muted);
  display:none;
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

  .panel-header{
    flex-direction:column;
    align-items:stretch;
  }

  .search-wrap{
    width:100%;
  }

  .user-card{
    flex-direction:column;
    align-items:flex-start;
  }

  .actions{
    width:100%;
    flex-wrap:wrap;
  }

  .actions a{
    flex:1;
    text-align:center;
  }
}
</style>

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

    <a href="user.php" class="active">User</a>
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
    <button class="hamburger" id="btnMenu">☰</button>
    <div class="topbar-title">Kelola User</div>
    <div style="width:34px"></div>
  </div>

  <div class="content">

    <div class="page-header">
      <h2>👤 Kelola User</h2>
      <p>Kelola akun user perpustakaan dengan mudah.</p>
    </div>

    <div class="panel">

      <div class="panel-header">

        <div class="panel-title">
          Data User
        </div>

        <div class="search-wrap">
          🔍
          <input type="text" id="search" placeholder="Cari user...">
        </div>

      </div>

      <div class="user-list" id="userList">

        <?php $i=0; while($d = mysqli_fetch_assoc($data)){ ?>

        <div class="user-card" style="animation-delay:<?= $i*0.04 ?>s">

          <div class="user-left">

            <div class="username">
              <?= $d['username']; ?>
            </div>

            <div class="pass">
              Password:
              <span id="p<?= $d['id']; ?>">••••••</span>

              <button 
              class="eye-btn"
              onclick="togglePass(<?= $d['id']; ?>,'<?= $d['password']; ?>')">
              👁
              </button>
            </div>

            <span class="badge <?= $d['status']; ?>">
              <?= $d['status']; ?>
            </span>

          </div>

          <div class="actions">

            <a href="edit-passworduser.php?id=<?= $d['id']; ?>" class="btn edit">
              Edit
            </a>

            <?php if($d['status'] == 'aktif'){ ?>

            <a href="nonaktifkan.php?id=<?= $d['id']; ?>" class="btn disable">
              Nonaktifkan
            </a>

            <?php } elseif($d['status'] == 'nonaktif'){ ?>

            <a href="aktifkan.php?id=<?= $d['id']; ?>" class="btn enable">
              Aktifkan
            </a>

            <?php } ?>

          </div>

        </div>

        <?php $i++; } ?>

      </div>

      <div class="empty" id="emptyState">
        Tidak ada user ditemukan.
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

function togglePass(id, pass){
  let el = document.getElementById("p"+id);
  el.innerText = el.innerText === "••••••" ? pass : "••••••";
}

document.getElementById("search").addEventListener("input", function(){

  let keyword = this.value.toLowerCase();
  let total = 0;

  document.querySelectorAll(".user-card").forEach(card=>{

    const cocok = card.innerText.toLowerCase().includes(keyword);

    card.style.display = cocok ? "flex" : "none";

    if(cocok) total++;

  });

  document.getElementById("emptyState").style.display =
  total === 0 ? "block" : "none";

});
</script>