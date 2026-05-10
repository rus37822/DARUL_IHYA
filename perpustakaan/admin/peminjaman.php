<?php
include '../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peminjaman · Admin Perpustakaan</title>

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
  --radius:14px;
  --shadow:0 2px 16px rgba(10,107,102,.07);
  --shadow-md:0 6px 24px rgba(10,107,102,.11);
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
  transition:transform .3s ease;
  z-index:300;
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
  flex:1;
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
  border-radius:10px;
  color:rgba(255,255,255,.72);
  font-size:13px;
  font-weight:500;
  transition:.2s;
  margin-bottom:3px;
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
  justify-content:center;
  align-items:center;
  width:100%;
  padding:10px;
  border-radius:10px;
  background:rgba(224,82,82,.18);
  color:#ff9d9d;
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
  font-size:22px;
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
}

.panel-top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:14px;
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
  border-radius:99px;
  padding:8px 14px;
  min-width:250px;
}

.search-wrap input{
  border:none;
  outline:none;
  background:transparent;
  width:100%;
  font-family:inherit;
  font-size:13px;
}

/* FILTER */
.filter{
  display:flex;
  gap:8px;
  flex-wrap:wrap;
  margin-top:14px;
}

.filter button{
  border:none;
  padding:8px 14px;
  border-radius:999px;
  background:var(--bg);
  color:var(--muted);
  font-size:12px;
  font-weight:600;
  cursor:pointer;
  transition:.2s;
}

.filter button.active,
.filter button:hover{
  background:var(--teal);
  color:white;
}

/* LIST */
.list{
  padding:10px;
}

.card{
  border:1px solid var(--border);
  border-radius:14px;
  padding:18px;
  margin-bottom:12px;
  transition:.2s;
  animation:fadeUp .3s ease both;
}

.card:hover{
  transform:translateY(-2px);
  box-shadow:var(--shadow-md);
}

.card-top{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap:10px;
  margin-bottom:12px;
}

.user{
  font-size:16px;
  font-weight:700;
}

.book{
  font-size:13px;
  color:var(--muted);
  margin-top:3px;
}

.badge{
  padding:7px 12px;
  border-radius:999px;
  font-size:11px;
  font-weight:700;
}

.badge.ok{
  background:var(--ok-lt);
  color:var(--ok);
}

.badge.warn{
  background:var(--warn-lt);
  color:var(--warn);
}

.badge.danger{
  background:var(--danger-lt);
  color:var(--danger);
}

.card-info{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:12px;
  margin-bottom:14px;
}

.info-box{
  background:#fafcff;
  border:1px solid var(--border);
  border-radius:10px;
  padding:12px;
}

.info-label{
  font-size:11px;
  color:var(--muted);
  margin-bottom:5px;
}

.info-value{
  font-size:14px;
  font-weight:600;
}

/* BUTTON */
.actions{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
}

.btn{
  padding:10px 14px;
  border-radius:10px;
  font-size:12px;
  font-weight:600;
  transition:.2s;
}

.btn-return{
  background:var(--teal-lt);
  color:var(--teal);
}

.btn-delete{
  background:var(--danger-lt);
  color:var(--danger);
}

.btn:hover{
  transform:translateY(-1px);
}

/* EMPTY */
.empty{
  text-align:center;
  padding:40px 20px;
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
    left:0;
    transform:translateX(-100%);
  }

  .sidebar.open{
    transform:translateX(0);
  }

  .topbar{
    display:flex;
  }

  .content{
    padding:18px 14px 40px;
  }

  .panel-top{
    flex-direction:column;
    align-items:stretch;
  }

  .search-wrap{
    width:100%;
    min-width:100%;
  }

  .card-top{
    flex-direction:column;
  }

  .actions{
    flex-direction:column;
  }

  .btn{
    text-align:center;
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
    <a href="tambah.php">Tambah Buku</a>
    <a href="peminjaman.php" class="active">Peminjaman</a>
    <a href="verifikasi.php">Verifikasi</a>

    <div class="sidebar-label">Pengaturan</div>

    <a href="user.php">User</a>
    <a href="ganti-passwordadmin.php">Password</a>
    <a href="aktivitas.php">Aktivitas</a>

  </nav>

  <div class="sidebar-footer">
    <a href="../login.php" class="btn-logout">
      Keluar
    </a>
  </div>

</aside>

<!-- MAIN -->
<div class="main">

  <div class="topbar">
    <button class="hamburger" id="hamburger">☰</button>
    <div class="topbar-title">Peminjaman</div>
    <div style="width:34px;"></div>
  </div>

  <div class="content">

    <div class="page-header">
      <h2>📋 Data Peminjaman</h2>
      <p>Kelola seluruh data peminjaman buku perpustakaan.</p>
    </div>

    <div class="panel">

      <div class="panel-header">

        <div class="panel-top">

          <div class="panel-title">
            Daftar Peminjaman
          </div>

          <div class="search-wrap">
            🔍
            <input type="text" id="search" placeholder="Cari nama atau judul buku...">
          </div>

        </div>

        <div class="filter">
          <button onclick="setFilter('all')" class="active">Semua</button>
          <button onclick="setFilter('Dipinjam')">Dipinjam</button>
          <button onclick="setFilter('Telat')">Telat</button>
          <button onclick="setFilter('Dikembalikan')">Dikembalikan</button>
        </div>

      </div>

      <div class="list" id="listData">

<?php
$i=0;
while($d=mysqli_fetch_array($data)){

  $hari_ini = date("Y-m-d");
  $telat = ($hari_ini > $d['tanggal_kembali'] && $d['status']=='Dipinjam');

  $status = $d['status'];

  if($telat){
    $status = "Telat";
    $badge = "danger";
  }elseif($d['status']=='Dikembalikan'){
    $badge = "ok";
  }else{
    $badge = "warn";
  }
?>

<div class="card" data-status="<?= $status ?>" style="animation-delay:<?= $i*0.05 ?>s">

  <div class="card-top">

    <div>
      <div class="user">👤 <?= $d['nama'] ?></div>
      <div class="book">📚 <?= $d['judul_buku'] ?></div>
    </div>

    <div class="badge <?= $badge ?>">
      <?= $status ?>
    </div>

  </div>

  <div class="card-info">

    <div class="info-box">
      <div class="info-label">Jumlah Buku</div>
      <div class="info-value"><?= $d['jumlah'] ?> Buku</div>
    </div>

    <div class="info-box">
      <div class="info-label">Tanggal Kembali</div>
      <div class="info-value"><?= $d['tanggal_kembali'] ?></div>
    </div>

  </div>

  <div class="actions">

<?php if($d['status']=='Dipinjam'){ ?>

    <a href="kembalikan.php?id=<?= $d['id'] ?>" class="btn btn-return">
      📥 Kembalikan
    </a>

<?php } else { ?>

    <a href="hapus-peminjaman.php?id=<?= $d['id'] ?>"
       onclick="return confirm('Yakin hapus data?')"
       class="btn btn-delete">
      🗑️ Hapus
    </a>

<?php } ?>

  </div>

</div>

<?php $i++; } ?>

<div class="empty" id="emptyData">
  Tidak ada data ditemukan.
</div>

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

// FILTER
let currentFilter = "all";

function setFilter(filter){

  currentFilter = filter;

  document.querySelectorAll(".filter button").forEach(btn=>{
    btn.classList.remove("active");
  });

  event.target.classList.add("active");

  renderData();
}

document.getElementById("search").addEventListener("input", renderData);

function renderData(){

  const keyword = document.getElementById("search").value.toLowerCase();
  let total = 0;

  document.querySelectorAll(".card").forEach(card=>{

    const text = card.innerText.toLowerCase();
    const status = card.getAttribute("data-status");

    const cocokSearch = text.includes(keyword);
    const cocokFilter = currentFilter === "all" || status === currentFilter;

    if(cocokSearch && cocokFilter){
      card.style.display = "block";
      total++;
    }else{
      card.style.display = "none";
    }

  });

  document.getElementById("emptyData").style.display = total === 0 ? "block" : "none";
}
</script>

</body>
</html>