<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['login'])){
  header("location:login.php");
  exit;
}

$total_buku    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM buku"));
$total_pinjam  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status='Dipinjam'"));
$total_kembali = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status='Dikembalikan'"));
$total_telat   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM peminjaman WHERE status='Dipinjam' AND tanggal_kembali < CURDATE()"));

$buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
$rows = [];
while($d = mysqli_fetch_assoc($buku)) $rows[] = $d;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard · Admin Perpustakaan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
  --teal:      #0a6b66;
  --teal-dark: #063f3c;
  --teal-mid:  #0d8a84;
  --teal-lt:   #e6f5f4;
  --ink:       #111c24;
  --muted:     #6b7a8d;
  --border:    #dce4ee;
  --card:      #ffffff;
  --bg:        #f2f5f9;
  --danger:    #e05252;
  --danger-lt: #fdf0f0;
  --ok:        #2aaa6e;
  --ok-lt:     #edfaf4;
  --warn:      #e07b22;
  --warn-lt:   #fef3e8;
  --blue:      #3a7bd5;
  --blue-lt:   #eef3fd;
  --sidebar-w: 240px;
  --topbar-h:  58px;
  --radius:    12px;
  --shadow:    0 2px 16px rgba(10,107,102,.07);
  --shadow-md: 0 6px 24px rgba(10,107,102,.11);
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--ink); min-height:100vh; }
::-webkit-scrollbar { width:5px; }
::-webkit-scrollbar-thumb { background:var(--teal-mid); border-radius:99px; }
a { color:inherit; text-decoration:none; }

/* ── LAYOUT ── */
.layout { display:flex; min-height:100vh; }

/* ── SIDEBAR ── */
.sidebar {
  width:var(--sidebar-w); background:var(--teal-dark);
  display:flex; flex-direction:column; flex-shrink:0;
  position:sticky; top:0; height:100vh; overflow-y:auto;
  transition:transform .28s ease; z-index:300;
}

.sidebar-brand {
  padding:22px 18px 16px;
  border-bottom:1px solid rgba(255,255,255,.08);
  display:flex; align-items:center; gap:10px;
}

.sidebar-brand-icon {
  width:36px; height:36px; background:rgba(255,255,255,.12);
  border-radius:9px; display:grid; place-items:center; font-size:17px; flex-shrink:0;
}

.sidebar-brand-text { font-family:'Playfair Display',serif; font-size:15px; font-weight:700; color:#fff; line-height:1.2; }
.sidebar-brand-sub  { font-size:11px; color:rgba(255,255,255,.4); }

.sidebar-nav { flex:1; padding:12px 10px; display:flex; flex-direction:column; gap:2px; }

.sidebar-label {
  font-size:10px; font-weight:700; letter-spacing:1.1px; text-transform:uppercase;
  color:rgba(255,255,255,.32); padding:14px 8px 5px;
}

.sidebar-nav a {
  display:flex; align-items:center; gap:10px;
  padding:9px 12px; border-radius:9px;
  color:rgba(255,255,255,.7); font-size:13.5px; font-weight:500;
  transition:background .2s, color .2s;
}

.sidebar-nav a:hover, .sidebar-nav a.active { background:rgba(255,255,255,.1); color:#fff; }
.sidebar-nav a .ni { font-size:15px; width:20px; text-align:center; flex-shrink:0; }

.sidebar-footer { padding:12px; border-top:1px solid rgba(255,255,255,.08); }

.btn-logout {
  display:flex; align-items:center; justify-content:center; gap:8px; width:100%;
  padding:10px; border-radius:9px; background:rgba(224,82,82,.18);
  color:#f98080 !important; font-size:13px; font-weight:600; transition:background .2s;
}
.btn-logout:hover { background:rgba(224,82,82,.3); }

/* ── MAIN ── */
.main { flex:1; display:flex; flex-direction:column; min-width:0; }

.topbar {
  display:none; height:var(--topbar-h); background:var(--card);
  border-bottom:1px solid var(--border); padding:0 18px;
  align-items:center; justify-content:space-between;
  position:sticky; top:0; z-index:200; box-shadow:var(--shadow);
}

.topbar-title { font-family:'Playfair Display',serif; font-size:16px; font-weight:700; }

.hamburger {
  display:flex; flex-direction:column; justify-content:center; gap:5px;
  width:34px; height:34px; background:none; border:none; cursor:pointer;
  border-radius:8px; padding:4px; transition:background .2s;
}
.hamburger:hover { background:var(--teal-lt); }
.hamburger span { display:block; height:2px; width:100%; background:var(--ink); border-radius:2px; transition:transform .3s, opacity .3s; }
.hamburger.open span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
.hamburger.open span:nth-child(2) { opacity:0; }
.hamburger.open span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }

.content { padding:28px 28px 60px; flex:1; }

.page-header { margin-bottom:22px; }
.page-header h2 { font-family:'Playfair Display',serif; font-size:22px; font-weight:700; }
.page-header p  { font-size:13px; color:var(--muted); margin-top:3px; }

/* ── STATS ── */
.stats-grid {
  display:grid; grid-template-columns:repeat(auto-fill, minmax(185px, 1fr));
  gap:14px; margin-bottom:26px;
}

.stat-card {
  background:var(--card); border-radius:var(--radius); border:1px solid var(--border);
  padding:18px; display:flex; align-items:center; gap:14px;
  box-shadow:var(--shadow); transition:transform .2s, box-shadow .2s;
  animation:fadeUp .35s ease both;
}
.stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }

.stat-icon { width:44px; height:44px; border-radius:10px; display:grid; place-items:center; font-size:19px; flex-shrink:0; }
.stat-icon.blue   { background:var(--blue-lt); }
.stat-icon.orange { background:var(--warn-lt); }
.stat-icon.green  { background:var(--ok-lt);   }
.stat-icon.red    { background:var(--danger-lt); }

.stat-num { font-family:'Playfair Display',serif; font-size:28px; font-weight:700; line-height:1; }
.stat-lbl { font-size:12px; color:var(--muted); margin-top:3px; }

/* ── PANEL ── */
.panel { background:var(--card); border-radius:var(--radius); border:1px solid var(--border); box-shadow:var(--shadow); overflow:hidden; }

.panel-header {
  display:flex; align-items:center; justify-content:space-between;
  flex-wrap:wrap; gap:12px; padding:16px 20px;
  border-bottom:1px solid var(--border);
}

.panel-title { font-family:'Playfair Display',serif; font-size:16px; font-weight:700; display:flex; align-items:center; gap:8px; }

.search-wrap {
  display:flex; align-items:center; gap:8px;
  background:var(--bg); border:1.5px solid var(--border);
  border-radius:99px; padding:7px 14px;
  transition:border-color .2s, box-shadow .2s;
}
.search-wrap:focus-within { border-color:var(--teal-mid); box-shadow:0 0 0 3px rgba(13,138,132,.1); }
.search-wrap svg { color:var(--muted); flex-shrink:0; }
.search-wrap input { border:none; background:transparent; font-family:inherit; font-size:13.5px; color:var(--ink); outline:none; width:180px; }
.search-wrap input::placeholder { color:var(--muted); }

.book-list { padding:6px 0; }

.book-item {
  display:flex; align-items:center; justify-content:space-between; gap:12px;
  padding:11px 20px; border-bottom:1px solid var(--border);
  transition:background .15s; animation:fadeUp .3s ease both;
}
.book-item:last-child { border-bottom:none; }
.book-item:hover { background:#fafcff; }

.book-num   { font-size:12px; color:var(--muted); width:24px; text-align:center; flex-shrink:0; }
.book-title { flex:1; font-size:14px; font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

.book-actions { display:flex; gap:6px; flex-shrink:0; }

.btn-sm {
  display:inline-flex; align-items:center; gap:5px;
  padding:6px 12px; border-radius:7px;
  font-family:inherit; font-size:12.5px; font-weight:600;
  cursor:pointer; border:none; transition:opacity .2s, transform .15s;
}
.btn-sm:hover { opacity:.85; transform:translateY(-1px); }
.btn-sm:active { transform:scale(.97); }
.btn-view   { background:var(--blue-lt);   color:var(--blue); }
.btn-delete { background:var(--danger-lt); color:var(--danger); }

.empty-state { text-align:center; padding:36px 20px; color:var(--muted); font-size:14px; display:none; }

/* ── MODAL ── */
.modal-backdrop {
  position:fixed; inset:0; background:rgba(0,0,0,.45); backdrop-filter:blur(4px);
  display:none; place-items:center; z-index:500;
}
.modal-backdrop.open { display:grid; }

.modal-box {
  background:var(--card); border-radius:16px; padding:26px 26px 22px;
  width:90%; max-width:350px; box-shadow:0 20px 60px rgba(0,0,0,.2);
  animation:popIn .22s ease;
}

@keyframes popIn { from{opacity:0;transform:scale(.9);} to{opacity:1;transform:scale(1);} }

.modal-icon { width:50px; height:50px; background:var(--danger-lt); border-radius:50%; display:grid; place-items:center; font-size:22px; margin:0 auto 14px; }
.modal-box h3 { font-family:'Playfair Display',serif; font-size:18px; text-align:center; margin-bottom:6px; }
.modal-box p  { font-size:13px; color:var(--muted); text-align:center; margin-bottom:20px; }
.modal-btns   { display:flex; gap:10px; }
.btn-modal { flex:1; padding:11px; border-radius:9px; border:none; font-family:inherit; font-size:14px; font-weight:600; cursor:pointer; transition:opacity .2s; }
.btn-modal:hover { opacity:.88; }
.btn-cancel  { background:var(--bg); color:var(--muted); border:1.5px solid var(--border); }
.btn-confirm { background:var(--danger); color:#fff; }

/* ── OVERLAY ── */
.overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.4); backdrop-filter:blur(3px); z-index:250; }
.overlay.active { display:block; }

/* ── ANIM ── */
@keyframes fadeUp { from{opacity:0;transform:translateY(10px);} to{opacity:1;transform:translateY(0);} }

/* ── RESPONSIVE ── */
@media (max-width:768px) {
  .sidebar { position:fixed; top:0; left:0; bottom:0; transform:translateX(-100%); }
  .sidebar.open { transform:translateX(0); box-shadow:6px 0 24px rgba(0,0,0,.18); }
  .topbar { display:flex; }
  .content { padding:18px 14px 48px; }
  .stats-grid { grid-template-columns:1fr 1fr; gap:12px; }
  .panel-header { flex-direction:column; align-items:stretch; }
  .search-wrap { width:100%; }
  .search-wrap input { width:100%; }
}

@media (max-width:400px) {
  .stat-num { font-size:24px; }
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
      <a href="dashboard.php" class="active"></span> Dashboard</a>
      <a href="tambah.php"></span> Tambah Buku</a>
      <a href="peminjaman.php"></span> Peminjaman</a>
      <a href="verifikasi.php"></span> Verifikasi</a>
      <div class="sidebar-label">Pengaturan</div>
      <a href="user.php"></span> User</a>
      <a href="ganti-passwordadmin.php"></span> Password</a>
      <a href="aktivitas.php"></span> Aktivitas</a>
    </nav>

    <div class="sidebar-footer">
      <a href="../login.php" class="btn-logout">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Keluar
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">

    <div class="topbar">
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
      <div class="topbar-title">Dashboard</div>
      <div style="width:34px"></div>
    </div>

    <div class="content">

      <div class="page-header">
        <h2>📊 Dashboard</h2>
        <p>Selamat datang kembali — ringkasan perpustakaan hari ini.</p>
      </div>

      <!-- STATS -->
      <div class="stats-grid">
        <div class="stat-card" style="animation-delay:.04s">
          <div class="stat-icon blue">📗</div>
          <div><div class="stat-num"><?= $total_buku ?></div><div class="stat-lbl">Total Buku</div></div>
        </div>
        <div class="stat-card" style="animation-delay:.08s">
          <div class="stat-icon orange">📤</div>
          <div><div class="stat-num"><?= $total_pinjam ?></div><div class="stat-lbl">Dipinjam</div></div>
        </div>
        <div class="stat-card" style="animation-delay:.12s">
          <div class="stat-icon green">📥</div>
          <div><div class="stat-num"><?= $total_kembali ?></div><div class="stat-lbl">Dikembalikan</div></div>
        </div>
        <div class="stat-card" style="animation-delay:.16s">
          <div class="stat-icon red">⚠️</div>
          <div><div class="stat-num"><?= $total_telat ?></div><div class="stat-lbl">Terlambat</div></div>
        </div>
      </div>

      <!-- BOOK LIST -->
      <div class="panel">
        <div class="panel-header">
          <div class="panel-title">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Daftar Buku
          </div>
          <div class="search-wrap">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchBuku" placeholder="Cari judul buku…" autocomplete="off">
          </div>
        </div>

        <div class="book-list" id="bookList">
          <?php foreach($rows as $idx => $d): ?>
          <div class="book-item" style="animation-delay:<?= $idx * 0.025 ?>s">
            <span class="book-num"><?= $idx + 1 ?></span>
            <span class="book-title" title="<?= htmlspecialchars($d['judul']) ?>"><?= htmlspecialchars($d['judul']) ?></span>
            <div class="book-actions">
              <a href="detail-buku.php?id=<?= (int)$d['id'] ?>" class="btn-sm btn-view">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Lihat
              </a>
              <button class="btn-sm btn-delete" onclick="konfirmasiHapus(<?= (int)$d['id'] ?>, '<?= addslashes(htmlspecialchars($d['judul'])) ?>')">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                Hapus
              </button>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="empty-state" id="emptyState">Tidak ada buku yang cocok.</div>
      </div>

    </div>
  </div>
</div>

<!-- MODAL -->
<div class="modal-backdrop" id="modalHapus">
  <div class="modal-box">
    <div class="modal-icon">🗑️</div>
    <h3>Hapus Buku?</h3>
    <p id="modalDesc">Tindakan ini tidak dapat dibatalkan.</p>
    <div class="modal-btns">
      <button class="btn-modal btn-cancel" onclick="tutupModal()">Batal</button>
      <button class="btn-modal btn-confirm" onclick="hapusData()">Ya, Hapus</button>
    </div>
  </div>
</div>

<script>
const sidebar   = document.getElementById('sidebar');
const overlay   = document.getElementById('overlay');
const hamburger = document.getElementById('hamburger');

function openSidebar()  { sidebar.classList.add('open');    overlay.classList.add('active');    hamburger.classList.add('open'); }
function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); hamburger.classList.remove('open'); }

hamburger.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
overlay.addEventListener('click', closeSidebar);

document.getElementById('searchBuku').addEventListener('input', function() {
  const kw = this.value.toLowerCase();
  let n = 0;
  document.querySelectorAll('.book-item').forEach(item => {
    const ok = item.querySelector('.book-title').textContent.toLowerCase().includes(kw);
    item.style.display = ok ? 'flex' : 'none';
    if (ok) n++;
  });
  document.getElementById('emptyState').style.display = n === 0 ? 'block' : 'none';
});

let idHapus = null;

function konfirmasiHapus(id, judul) {
  idHapus = id;
  document.getElementById('modalDesc').textContent = 'Buku "' + judul + '" akan dihapus permanen.';
  document.getElementById('modalHapus').classList.add('open');
}

function tutupModal() { document.getElementById('modalHapus').classList.remove('open'); idHapus = null; }
function hapusData()  { if (idHapus) window.location.href = 'hapus.php?id=' + idHapus; }

document.getElementById('modalHapus').addEventListener('click', e => { if (e.target === document.getElementById('modalHapus')) tutupModal(); });
</script>

</body>
</html>