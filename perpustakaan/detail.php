<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
  header("location:login.php");
  exit;
}

$id  = (int)$_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$d   = mysqli_fetch_array($data);

if(!$d){ header("location:dbuser.php"); exit; }

$mode = isset($_GET['mode']) ? $_GET['mode'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($d['judul']); ?> · Perpustakaan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
  --teal:      #0a6b66;
  --teal-mid:  #0d8a84;
  --teal-lt:   #e6f5f4;
  --orange:    #e07b22;
  --orange-lt: #fef3e8;
  --ink:       #1a2535;
  --muted:     #6b7a8d;
  --border:    #dce4ee;
  --card:      #ffffff;
  --bg:        #f4f7fb;
  --nav-h:     64px;
  --radius:    16px;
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

::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: var(--teal-mid); border-radius: 99px; }

/* ── NAV ── */
nav {
  position: sticky; top: 0; z-index: 100;
  height: var(--nav-h);
  background: var(--teal);
  display: flex; align-items: center; justify-content: space-between;
  padding: 0 28px;
  box-shadow: 0 2px 20px rgba(0,0,0,.15);
}

.logo {
  font-family: 'Playfair Display', serif;
  font-size: 19px; color: #fff;
  display: flex; align-items: center; gap: 10px;
  text-decoration: none;
}

.logo-icon {
  width: 32px; height: 32px;
  background: rgba(255,255,255,.15);
  border-radius: 8px;
  display: grid; place-items: center;
  font-size: 16px;
}

.nav-back {
  display: inline-flex; align-items: center; gap: 7px;
  color: rgba(255,255,255,.85);
  text-decoration: none;
  font-size: 14px; font-weight: 500;
  padding: 7px 14px;
  border-radius: 8px;
  border: 1.5px solid rgba(255,255,255,.25);
  transition: background .2s, color .2s;
}

.nav-back:hover { background: rgba(255,255,255,.15); color: #fff; }

/* ── WRAPPER ── */
.wrapper {
  max-width: 860px;
  margin: 0 auto;
  padding: 32px 20px 64px;
}

/* ── HERO CARD ── */
.hero-card {
  background: var(--card);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  display: grid;
  grid-template-columns: 220px 1fr;
  margin-bottom: 20px;
  animation: fadeUp .4s ease both;
}

.hero-cover {
  background: var(--teal-lt);
  display: flex; align-items: center; justify-content: center;
  overflow: hidden;
  min-height: 280px;
}

.hero-cover img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform .4s;
}

.hero-card:hover .hero-cover img { transform: scale(1.04); }

.hero-cover-placeholder {
  font-size: 64px;
  color: var(--teal);
}

.hero-body {
  padding: 28px 28px 24px;
  display: flex; flex-direction: column; justify-content: space-between;
  gap: 16px;
}

.book-meta { display: flex; flex-direction: column; gap: 8px; }

.book-title {
  font-family: 'Playfair Display', serif;
  font-size: 24px; line-height: 1.3;
  color: var(--ink);
}

.book-author {
  font-size: 14px; color: var(--muted); font-weight: 400;
}

.book-author span { font-weight: 600; color: var(--ink); }

.stock-badge {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 13px; font-weight: 600;
  padding: 5px 12px;
  border-radius: 99px;
  width: fit-content;
}

.stock-badge.available  { background: #edfaf4; color: #2aaa6e; }
.stock-badge.unavailable{ background: #fdf0f0; color: #e05252; }

.action-btns {
  display: flex; gap: 10px; flex-wrap: wrap;
}

.btn {
  flex: 1; min-width: 120px;
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 11px 18px;
  border-radius: 10px;
  font-family: inherit; font-size: 14px; font-weight: 600;
  text-decoration: none; border: none; cursor: pointer;
  transition: transform .2s, box-shadow .2s, opacity .2s;
}

.btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.12); }
.btn:active { transform: translateY(0); }

.btn-read  { background: var(--teal);   color: #fff; }
.btn-borrow{ background: var(--orange); color: #fff; }
.btn-active{ box-shadow: 0 0 0 3px rgba(10,107,102,.25) !important; }

/* ── CONTENT CARD ── */
.content-card {
  background: var(--card);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  padding: 28px;
  margin-bottom: 20px;
  animation: fadeUp .45s ease both;
}

.content-card-title {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  color: var(--teal);
  margin-bottom: 18px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; gap: 8px;
}

/* ── READER ── */
.reader {
  font-size: 15px; line-height: 1.9;
  color: #3d4a5c;
}

.reader h2, .reader h3 {
  color: var(--teal);
  margin: 18px 0 8px;
  font-family: 'Playfair Display', serif;
}

.reader p { margin-bottom: 10px; }

/* ── FORM ── */
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 16px;
}

.form-group { display: flex; flex-direction: column; gap: 5px; }
.form-group.full { grid-column: 1 / -1; }

label {
  font-size: 12.5px; font-weight: 600;
  color: var(--muted); text-transform: uppercase; letter-spacing: .5px;
}

input[type="date"],
input[type="number"] {
  padding: 11px 14px;
  border-radius: 10px;
  border: 1.5px solid var(--border);
  background: #fff;
  font-family: inherit; font-size: 14px; color: var(--ink);
  outline: none;
  transition: border-color .2s, box-shadow .2s;
  width: 100%;
}

input:focus {
  border-color: var(--teal-mid);
  box-shadow: 0 0 0 3px rgba(13,138,132,.12);
}

.stock-hint {
  font-size: 11.5px; color: var(--muted); margin-top: 3px;
}

.btn-submit {
  width: 100%;
  padding: 13px;
  border-radius: 10px; border: none;
  background: linear-gradient(135deg, var(--teal), var(--teal-mid));
  color: #fff;
  font-family: inherit; font-size: 15px; font-weight: 600;
  cursor: pointer; letter-spacing: .2px;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: opacity .2s, transform .2s;
}

.btn-submit:hover { opacity: .9; transform: translateY(-1px); }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(18px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ── */
@media (max-width: 640px) {
  nav { padding: 0 16px; }

  .wrapper { padding: 20px 14px 50px; }

  .hero-card { grid-template-columns: 1fr; }

  .hero-cover { min-height: 220px; }

  .hero-body { padding: 20px 18px 18px; }

  .book-title { font-size: 20px; }

  .action-btns { flex-direction: column; }

  .btn { flex: none; width: 100%; }

  .content-card { padding: 20px 16px; }

  .form-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="dbuser.php" class="logo">
    <div class="logo-icon">📚</div>
    MTs Darul Ihya
  </a>
  <a href="dbuser.php" class="nav-back">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
    Kembali
  </a>
</nav>

<div class="wrapper">

  <!-- HERO -->
  <div class="hero-card">
    <div class="hero-cover">
      <?php if(!empty($d['cover'])): ?>
        <img src="cover/<?php echo htmlspecialchars($d['cover']); ?>" alt="<?php echo htmlspecialchars($d['judul']); ?>">
      <?php else: ?>
        <div class="hero-cover-placeholder">📗</div>
      <?php endif; ?>
    </div>

    <div class="hero-body">
      <div class="book-meta">
        <div class="book-title"><?php echo htmlspecialchars($d['judul']); ?></div>
        <?php if(!empty($d['penulis'])): ?>
          <div class="book-author">oleh <span><?php echo htmlspecialchars($d['penulis']); ?></span></div>
        <?php endif; ?>

        <?php
          $stok = (int)$d['stok'];
          $avail = $stok > 0;
        ?>
        <span class="stock-badge <?php echo $avail ? 'available' : 'unavailable'; ?>">
          <?php echo $avail ? '✓ Tersedia · ' . $stok . ' stok' : '✗ Stok Habis'; ?>
        </span>
      </div>

      <div class="action-btns">
        <?php if(!empty($d['isi'])): ?>
          <a href="?id=<?php echo $id; ?>&mode=baca"
             class="btn btn-read <?php echo $mode=='baca' ? 'btn-active' : ''; ?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Baca
          </a>
        <?php endif; ?>

        <?php if($avail): ?>
          <a href="?id=<?php echo $id; ?>&mode=pinjam"
             class="btn btn-borrow <?php echo $mode=='pinjam' ? 'btn-active' : ''; ?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            Pinjam
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- MODE: BACA -->
  <?php if($mode == 'baca' && !empty($d['isi'])): ?>
  <div class="content-card" style="animation-delay:.05s">
    <div class="content-card-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      Isi Buku
    </div>
    <div class="reader">
      <?php echo $d['isi']; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- MODE: PINJAM -->
  <?php if($mode == 'pinjam'): ?>
  <div class="content-card" style="animation-delay:.05s">
    <div class="content-card-title">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      Form Peminjaman
    </div>

    <form action="pinjam.php" method="POST">
      <input type="hidden" name="nama"     value="<?php echo htmlspecialchars($_SESSION['user']); ?>">
      <input type="hidden" name="judul"    value="<?php echo htmlspecialchars($d['judul']); ?>">
      <input type="hidden" name="id_buku"  value="<?php echo $id; ?>">

      <div class="form-grid">
        <div class="form-group">
          <label for="tgl_pinjam">Tanggal Pinjam</label>
          <input type="date" id="tgl_pinjam" name="tgl_pinjam"
                 min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
          <label for="tgl_kembali">Tanggal Kembali</label>
          <input type="date" id="tgl_kembali" name="tgl_kembali"
                 min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
        </div>

        <div class="form-group full">
          <label for="jumlah">Jumlah Buku</label>
          <input type="number" id="jumlah" name="jumlah"
                 min="1" max="<?php echo $stok; ?>" value="1" required>
          <span class="stock-hint">Maksimal <?php echo $stok; ?> buku tersedia</span>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        Konfirmasi Peminjaman
      </button>
    </form>
  </div>
  <?php endif; ?>

</div>

<script>
// auto-set min tanggal kembali setelah tanggal pinjam dipilih
const tglPinjam  = document.getElementById('tgl_pinjam');
const tglKembali = document.getElementById('tgl_kembali');

if(tglPinjam && tglKembali){
  tglPinjam.addEventListener('change', function(){
    const next = new Date(this.value);
    next.setDate(next.getDate() + 1);
    tglKembali.min = next.toISOString().split('T')[0];
    if(tglKembali.value && tglKembali.value <= this.value){
      tglKembali.value = next.toISOString().split('T')[0];
    }
  });
}
</script>

</body>
</html>