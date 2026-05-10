<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MTS DARUL IHYA</title>
  <link rel="stylesheet" href="wellcome.css">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <span>Perpustakaan Digital</span>
</div>

<div class="social-mini">
  <a href="https://www.instagram.com/mtsdarulihyaciomas"
     target="_blank" rel="noopener">
    <img src="img.jpg/foto ig.jpeg" alt="Instagram">
  </a>

  <a href="https://www.facebook.com/nama_akun_fb"
     target="_blank" rel="noopener">
    <img src="img.jpg/foto fb.jpeg" alt="Facebook">
  </a>

  <a href="mailto:mtsdarulihyaciomas@gmail.com">
    <img src="img.jpg/foto gmail.jpeg" alt="Email">
  </a>
</div>


<!-- NAVBAR -->
<header class="navbar">
  <div class="logo">
    <img src="img.jpg/logo sekola.jpeg" alt="Logo Sekolah">
    <div>
      <h3>MTS DARUL IHYA</h3>
      <p>مَنْ جَدَّ وَجَدَ</p>
    </div>
  </div>

 <div class="menu-toggle" id="menu-toggle">☰</div>

  <nav id="nav-menu">
    <a href="index.php" class="active">Home</a>
    <a href="kontak.php">Alamat</a>
    <a href="perpustakaan/dbuser.php" >Perpustakaan</a>
    <a href="perpustakaan/admin/loginadmin.php" class="login-btn">Login Admin</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1>PERPUSTAKAAN DIGITAL  DARUL IHYA</h1>
    <p>Excellent with Integral Character</p>
  </div>

  <div class="hero-image">
    <img src="img.jpg/bapak kepala sekolah.jpeg" alt="Siswa Berprestasi">
  </div>
</section>

<script>
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("nav-menu");

  toggle.addEventListener("click", () => {
    nav.classList.toggle("show");
  });
</script>

</body>
</html>