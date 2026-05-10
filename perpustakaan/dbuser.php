<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
  header("location:login.php");
  exit;
}

$user = $_SESSION['user'];

$peminjaman = mysqli_query($conn, "
  SELECT * FROM peminjaman 
  WHERE nama='$user' AND status='Dipinjam'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan · MTs Darul Ihya</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
  --teal:      #0a6b66;
  --teal-mid:  #0d8a84;
  --teal-lt:   #e6f5f4;
  --accent:    #f0a500;
  --danger:    #e05252;
  --danger-lt: #fdf0f0;
  --ok:        #2aaa6e;
  --ok-lt:     #edfaf4;
  --ink:       #1a2535;
  --muted:     #6b7a8d;
  --border:    #dce4ee;
  --card:      #ffffff;
  --bg:        #f4f7fb;
  --nav-h:     64px;
  --radius:    14px;
  --shadow:    0 4px 24px rgba(10,107,102,.08);
  --shadow-lg: 0 12px 40px rgba(10,107,102,.13);
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--ink);
  min-height: 100vh;
}

/* ── SCROLLBAR ── */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--teal-mid); border-radius: 99px; }

/* ── NAV ── */
nav {
  position: sticky;
  top: 0;
  z-index: 100;
  height: var(--nav-h);
  background: var(--teal);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px;
  box-shadow: 0 2px 20px rgba(0,0,0,.18);
}

.logo {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  color: #fff;
  letter-spacing: .3px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.logo-icon {
  width: 34px; height: 34px;
  background: rgba(255,255,255,.15);
  border-radius: 8px;
  display: grid; place-items: center;
  font-size: 18px;
}

.nav-links {
  display: flex;
  gap: 6px;
  list-style: none;
}

.nav-links a {
  color: rgba(255,255,255,.85);
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  padding: 7px 14px;
  border-radius: 8px;
  transition: background .2s, color .2s;
}

.nav-links a:hover,
.nav-links a.active {
  background: rgba(255,255,255,.15);
  color: #fff;
}

.hamburger {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 6px;
  border-radius: 8px;
  color: #fff;
  flex-direction: column;
  gap: 5px;
}

.hamburger span {
  display: block;
  width: 22px; height: 2px;
  background: #fff;
  border-radius: 2px;
  transition: transform .3s, opacity .3s;
}

/* ── LAYOUT ── */
.wrapper {
  max-width: 1140px;
  margin: 0 auto;
  padding: 28px 20px 60px;
}

/* ── TOPBAR ── */
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 28px;
}

.greeting h2 {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  line-height: 1.2;
}

.greeting p {
  font-size: 13px;
  color: var(--muted);
  margin-top: 2px;
}

.btn-logout {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #fff;
  color: var(--danger);
  border: 1.5px solid var(--danger);
  padding: 8px 16px;
  border-radius: 99px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: background .2s, color .2s;
}

.btn-logout:hover {
  background: var(--danger);
  color: #fff;
}

/* ── SECTION TITLE ── */
.section-title {
  font-family: 'Playfair Display', serif;
  font-size: 17px;
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
  color: var(--ink);
}

/* ── LOANS CARD ── */
.card {
  background: var(--card);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 22px 24px;
  margin-bottom: 28px;
  border: 1px solid var(--border);
}

.loan-empty {
  color: var(--muted);
  font-size: 14px;
  padding: 8px 0;
}

.loan-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 14px 0;
  border-bottom: 1px solid var(--border);
  animation: fadeUp .35s ease both;
}

.loan-item:last-child { border-bottom: none; }

.loan-book-name {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 3px;
}

.loan-date {
  font-size: 12px;
  color: var(--muted);
  display: flex;
  align-items: center;
  gap: 4px;
}

.badge {
  flex-shrink: 0;
  font-size: 12px;
  font-weight: 600;
  padding: 5px 12px;
  border-radius: 99px;
  letter-spacing: .3px;
}

.badge.ok   { background: var(--ok-lt);     color: var(--ok); }
.badge.late { background: var(--danger-lt); color: var(--danger); }

/* ── SEARCH ── */
.search-wrap {
  display: flex;
  gap: 10px;
  margin-bottom: 24px;
}

.search-wrap input {
  flex: 1;
  padding: 11px 18px;
  border-radius: 99px;
  border: 1.5px solid var(--border);
  background: var(--card);
  font-family: inherit;
  font-size: 14px;
  color: var(--ink);
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}

.search-wrap input:focus {
  border-color: var(--teal-mid);
  box-shadow: 0 0 0 3px rgba(13,138,132,.12);
}

.search-wrap input::placeholder { color: var(--muted); }

.btn-search {
  padding: 11px 22px;
  border-radius: 99px;
  border: none;
  background: var(--teal);
  color: #fff;
  font-family: inherit;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 7px;
  transition: background .2s, transform .15s;
  white-space: nowrap;
}

.btn-search:hover { background: var(--teal-mid); transform: translateY(-1px); }
.btn-search:active { transform: translateY(0); }

/* ── BOOK GRID ── */
.books-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
  gap: 20px;
}

.book-card {
  background: var(--card);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  overflow: hidden;
  box-shadow: var(--shadow);
  display: flex;
  flex-direction: column;
  transition: transform .25s, box-shadow .25s;
  animation: fadeUp .4s ease both;
}

.book-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg);
}

.book-cover {
  position: relative;
  overflow: hidden;
  aspect-ratio: 2/3;
  background: var(--teal-lt);
}

.book-cover img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .35s;
}

.book-card:hover .book-cover img { transform: scale(1.05); }

.book-cover-placeholder {
  width: 100%; height: 100%;
  display: grid; place-items: center;
  font-size: 48px;
  color: var(--teal);
  background: var(--teal-lt);
}

.book-body {
  padding: 12px 14px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.book-title {
  font-weight: 600;
  font-size: 13px;
  line-height: 1.4;
  color: var(--ink);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.book-author {
  font-size: 11.5px;
  color: var(--muted);
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.btn-detail {
  display: block;
  margin: 10px 14px 14px;
  padding: 9px;
  text-align: center;
  border-radius: 9px;
  background: var(--teal);
  color: #fff;
  text-decoration: none;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: .2px;
  transition: background .2s;
}

.btn-detail:hover { background: var(--teal-mid); }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ── */
@media (max-width: 680px) {
  nav { padding: 0 16px; }

  .nav-links {
    display: none;
    flex-direction: column;
    position: absolute;
    top: var(--nav-h);
    left: 0; right: 0;
    background: var(--teal);
    padding: 12px 16px 18px;
    gap: 4px;
    box-shadow: 0 8px 20px rgba(0,0,0,.15);
  }

  .nav-links.open { display: flex; }

  .nav-links a { padding: 10px 14px; font-size: 15px; }

  .hamburger { display: flex; }

  .wrapper { padding: 20px 14px 50px; }

  .card { padding: 18px 16px; }

  .books-grid {
    grid-template-columns: repeat(auto-fill, minmax(145px, 1fr));
    gap: 14px;
  }

  .topbar { flex-direction: column; align-items: flex-start; }
}

@media (max-width: 400px) {
  .books-grid { grid-template-columns: 1fr 1fr; }
  .search-wrap { flex-direction: column; }
  .btn-search { border-radius: 10px; justify-content: center; }
}
</style>
</head>

<body>

<!-- NAV -->
<nav>
  <div class="logo">
    <div class="logo-icon">📚</div>
    MTs Darul Ihya
  </div>

  <ul class="nav-links" id="navLinks">
    <li><a href="../index.php">Beranda</a></li>
    <li><a href="../kontak.php">Alamat</a></li>
    <li><a href="dbuser.php">Perpustakaan</a></li>
  </ul>

  <button class="hamburger" id="hamburger" onclick="toggleNav()" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- WRAPPER -->
<div class="wrapper">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="greeting">
      <h2>Halo, <?php echo htmlspecialchars($_SESSION['user']); ?> 👋</h2>
      <p>Selamat datang di portal perpustakaan digital</p>
    </div>
    <a href="logout.php" class="btn-logout">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Keluar
    </a>
  </div>

  <!-- LOANS -->
  <div class="card">
    <div class="section-title">📌 Buku Dipinjam</div>

    <?php 
    if(mysqli_num_rows($peminjaman) > 0):
      $i = 0;
      while($p = mysqli_fetch_array($peminjaman)):
        $i++;
        $telat = (date("Y-m-d") > $p['tanggal_kembali']);
    ?>
      <div class="loan-item" style="animation-delay:<?php echo $i * 0.06; ?>s">
        <div>
          <div class="loan-book-name"><?php echo htmlspecialchars($p['judul_buku']); ?></div>
          <div class="loan-date">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Kembali: <?php echo $p['tanggal_kembali']; ?>
          </div>
        </div>
        <span class="badge <?php echo $telat ? 'late' : 'ok'; ?>">
          <?php echo $telat ? '⚠ Telat' : '✓ Dipinjam'; ?>
        </span>
      </div>
    <?php endwhile; else: ?>
      <p class="loan-empty">Tidak ada buku yang sedang dipinjam.</p>
    <?php endif; ?>
  </div>

  <!-- SEARCH -->
  <form method="GET" class="search-wrap">
    <input
      type="text"
      name="cari"
      placeholder="Cari judul buku…"
      value="<?php echo htmlspecialchars(isset($_GET['cari']) ? $_GET['cari'] : ''); ?>"
      autocomplete="off"
    >
    <button type="submit" class="btn-search">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      Cari
    </button>
  </form>

  <!-- BOOK GRID -->
  <div class="section-title">📖 Koleksi Buku</div>
  <div class="books-grid">
  <?php
  $cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
  $data = mysqli_query($conn, "SELECT * FROM buku WHERE judul LIKE '%$cari%'");
  $j = 0;
  while($d = mysqli_fetch_array($data)):
    $j++;
  ?>
    <div class="book-card" style="animation-delay:<?php echo $j * 0.05; ?>s">
      <div class="book-cover">
        <?php if(!empty($d['cover'])): ?>
          <img src="cover/<?php echo htmlspecialchars($d['cover']); ?>" alt="<?php echo htmlspecialchars($d['judul']); ?>" loading="lazy">
        <?php else: ?>
          <div class="book-cover-placeholder">📗</div>
        <?php endif; ?>
      </div>
      <div class="book-body">
        <div class="book-title"><?php echo htmlspecialchars($d['judul']); ?></div>
        <div class="book-author"><?php echo htmlspecialchars($d['penulis']); ?></div>
      </div>
      <a href="detail.php?id=<?php echo (int)$d['id']; ?>" class="btn-detail">Lihat Detail</a>
    </div>
  <?php endwhile; ?>
  </div>

</div><!-- /wrapper -->

<script>
function toggleNav() {
  const nav = document.getElementById('navLinks');
  const btn = document.getElementById('hamburger');
  const open = nav.classList.toggle('open');
  btn.setAttribute('aria-expanded', open);
}

// close nav on outside click
document.addEventListener('click', function(e) {
  const nav = document.getElementById('navLinks');
  const btn = document.getElementById('hamburger');
  if (!nav.contains(e.target) && !btn.contains(e.target)) {
    nav.classList.remove('open');
  }
});
</script>

</body>
</html>