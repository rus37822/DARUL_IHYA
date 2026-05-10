<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['login'])){
  header("location:../login.php");
  exit;
}

/* FILTER */
$where = [];

if(isset($_GET['tanggal']) && $_GET['tanggal'] != ""){
  $tgl = $_GET['tanggal'];
  $where[] = "DATE(login_time) = '$tgl'";
}

if(isset($_GET['status']) && $_GET['status'] != ""){
  if($_GET['status'] == "online"){
    $where[] = "logout_time IS NULL";
  } elseif($_GET['status'] == "offline"){
    $where[] = "logout_time IS NOT NULL";
  }
}

$whereSQL = count($where) ? "WHERE ".implode(" AND ", $where) : "";

/* QUERY */
$data = mysqli_query($conn, "
  SELECT *,
  TIMESTAMPDIFF(MINUTE, login_time, logout_time) as durasi
  FROM aktivitas_user
  $whereSQL
  ORDER BY login_time DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aktivitas User</title>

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

/* FILTER */
.filter-wrap{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
}

.filter-wrap input,
.filter-wrap select{
  padding:10px 14px;
  border-radius:10px;
  border:1.5px solid var(--border);
  background:#fff;
  font-family:inherit;
  font-size:13px;
}

.filter-btn{
  padding:10px 16px;
  border:none;
  border-radius:10px;
  background:var(--teal-mid);
  color:white;
  font-weight:600;
  cursor:pointer;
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

/* ACTION TOP */
.top-action{
  padding:18px 20px 0;
}

.btn-danger{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:10px 14px;
  background:var(--danger-lt);
  color:var(--danger);
  border-radius:10px;
  font-size:13px;
  font-weight:600;
  transition:.2s;
}

.btn-danger:hover{
  transform:translateY(-1px);
}

/* LIST */
.activity-list{
  padding:8px 0;
}

.activity-card{
  display:grid;
  grid-template-columns:1.1fr 1fr 1fr .7fr .7fr auto;
  gap:15px;
  padding:18px 20px;
  border-bottom:1px solid var(--border);
  align-items:center;
  animation:fadeUp .35s ease both;
}

.activity-card:last-child{
  border-bottom:none;
}

.activity-card:hover{
  background:#fafcff;
}

.item-title{
  font-size:11px;
  font-weight:700;
  color:var(--muted);
  text-transform:uppercase;
  margin-bottom:5px;
}

.item-value{
  font-size:13px;
  font-weight:500;
  word-break:break-word;
}

.badge{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding:6px 12px;
  border-radius:999px;
  font-size:11px;
  font-weight:700;
}

.online{
  background:var(--ok-lt);
  color:var(--ok);
}

.offline{
  background:var(--danger-lt);
  color:var(--danger);
}

.btn-delete{
  border:none;
  background:var(--danger-lt);
  color:var(--danger);
  padding:9px 14px;
  border-radius:10px;
  font-size:12px;
  font-weight:600;
  cursor:pointer;
  transition:.2s;
}

.btn-delete:hover{
  transform:translateY(-1px);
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

/* MODAL */
.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:500;
}

.modal-box{
  background:#fff;
  padding:24px;
  width:90%;
  max-width:340px;
  border-radius:18px;
  text-align:center;
  animation:fadeUp .25s ease;
}

.modal-box h3{
  margin-bottom:10px;
}

.modal-box p{
  font-size:14px;
  color:var(--muted);
  margin-bottom:18px;
}

.modal-actions{
  display:flex;
  gap:10px;
}

.modal-actions button{
  flex:1;
  padding:10px;
  border:none;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
}

.yes{
  background:var(--danger);
  color:white;
}

.no{
  background:#eef2f7;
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

  .filter-wrap{
    flex-direction:column;
  }

  .activity-card{
    grid-template-columns:1fr;
    gap:12px;
  }

  .modal-actions{
    flex-direction:column;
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
    <a href="ganti-passwordadmin.php">Password</a>
    <a href="aktivitas.php" class="active">Aktivitas</a>

  </nav>

  <div class="sidebar-footer">
    <a href="../login.php" class="btn-logout">Keluar</a>
  </div>

</aside>

<!-- MAIN -->
<div class="main">

  <div class="topbar">
    <button class="hamburger" id="btnMenu">☰</button>
    <div class="topbar-title">Aktivitas User</div>
    <div style="width:34px"></div>
  </div>

  <div class="content">

    <div class="page-header">
      <h2>📊 Aktivitas User</h2>
      <p>Monitor aktivitas login user perpustakaan.</p>
    </div>

    <div class="panel">

      <div class="panel-header">

        <form class="filter-wrap" method="GET">

          <input type="date" name="tanggal">

          <select name="status">
            <option value="">Semua Status</option>
            <option value="online">Online</option>
            <option value="offline">Offline</option>
          </select>

          <button type="submit" class="filter-btn">
            Filter
          </button>

        </form>

        <div class="search-wrap">
          🔍
          <input type="text" id="search" placeholder="Cari user...">
        </div>

      </div>

      <div class="top-action">
        <a href="hapus-semua.php"
        class="btn-danger"
        onclick="return confirm('Hapus semua data aktivitas?')">
        🗑 Hapus Semua
        </a>
      </div>

      <div class="activity-list" id="activityList">

        <?php $i=0; while($d = mysqli_fetch_assoc($data)){ ?>

        <div class="activity-card" style="animation-delay:<?= $i*0.04 ?>s">

          <div>
            <div class="item-title">Username</div>
            <div class="item-value"><?= $d['username']; ?></div>
          </div>

          <div>
            <div class="item-title">Login</div>
            <div class="item-value"><?= $d['login_time']; ?></div>
          </div>

          <div>
            <div class="item-title">Logout</div>
            <div class="item-value">
              <?= $d['logout_time'] ? $d['logout_time'] : "-" ?>
            </div>
          </div>

          <div>
            <div class="item-title">Durasi</div>
            <div class="item-value">
              <?= $d['logout_time'] ? $d['durasi']." menit" : "-" ?>
            </div>
          </div>

          <div>
            <div class="item-title">Status</div>

            <?php if($d['logout_time']){ ?>
              <span class="badge offline">Offline</span>
            <?php } else { ?>
              <span class="badge online">Online</span>
            <?php } ?>

          </div>

          <div>
            <button class="btn-delete"
            onclick="openModal(<?= $d['id']; ?>)">
            Hapus
            </button>
          </div>

        </div>

        <?php $i++; } ?>

      </div>

      <div class="empty" id="emptyState">
        Tidak ada aktivitas ditemukan.
      </div>

    </div>

  </div>

</div>
</div>

<!-- MODAL -->
<div class="modal" id="modalHapus">

  <div class="modal-box">

    <h3>Hapus Aktivitas</h3>

    <p>Yakin ingin menghapus data aktivitas ini?</p>

    <div class="modal-actions">
      <button class="yes" onclick="hapusData()">Ya</button>
      <button class="no" onclick="tutupModal()">Batal</button>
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

let idHapus = null;

function openModal(id){
  idHapus = id;
  document.getElementById("modalHapus").style.display = "flex";
}

function tutupModal(){
  document.getElementById("modalHapus").style.display = "none";
}

function hapusData(){
  window.location.href = "hapus-aktivitas.php?id=" + idHapus;
}

document.getElementById("search").addEventListener("input", function(){

  let keyword = this.value.toLowerCase();
  let total = 0;

  document.querySelectorAll(".activity-card").forEach(card=>{

    const cocok = card.innerText.toLowerCase().includes(keyword);

    card.style.display = cocok ? "grid" : "none";

    if(cocok) total++;

  });

  document.getElementById("emptyState").style.display =
  total === 0 ? "block" : "none";

});
</script>

</body>
</html>