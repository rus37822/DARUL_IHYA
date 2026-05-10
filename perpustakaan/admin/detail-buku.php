<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Buku</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
  --ok:#2aaa6e;
  --radius:18px;
  --shadow:0 10px 30px rgba(10,107,102,.10);
  --shadow-lg:0 18px 45px rgba(10,107,102,.18);
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:'DM Sans',sans-serif;
  background:
  linear-gradient(rgba(4,24,24,.82), rgba(4,24,24,.82)),
  url('../img/bg-perpus.jpg') center/cover no-repeat fixed;

  min-height:100vh;

  display:flex;
  justify-content:center;
  align-items:center;

  padding:30px;

  color:var(--ink);
  overflow-x:hidden;
}

/* CARD */
.detail-card{
  width:100%;
  max-width:1100px;

  background:rgba(255,255,255,.92);
  backdrop-filter:blur(14px);

  border:1px solid rgba(255,255,255,.3);

  border-radius:28px;

  overflow:hidden;

  display:grid;
  grid-template-columns:380px 1fr;

  box-shadow:var(--shadow-lg);

  animation:fadeUp .5s ease;
}

/* COVER */
.cover-area{
  background:
  linear-gradient(180deg,var(--teal-dark),var(--teal));

  padding:40px 30px;

  display:flex;
  justify-content:center;
  align-items:center;

  position:relative;
}

.cover-area::before{
  content:'';
  position:absolute;
  width:250px;
  height:250px;
  background:rgba(255,255,255,.08);
  border-radius:50%;
  top:-60px;
  right:-60px;
}

.cover-area::after{
  content:'';
  position:absolute;
  width:180px;
  height:180px;
  background:rgba(255,255,255,.05);
  border-radius:50%;
  bottom:-50px;
  left:-50px;
}

.cover-box{
  position:relative;
  z-index:2;
  text-align:center;
}

.cover-box img{
  width:100%;
  max-width:250px;
  height:360px;

  object-fit:cover;

  border-radius:18px;

  border:4px solid rgba(255,255,255,.18);

  box-shadow:
  0 18px 35px rgba(0,0,0,.28);

  transition:.35s ease;
}

.cover-box img:hover{
  transform:translateY(-5px) scale(1.02);
}

.cover-label{
  margin-top:18px;
  color:rgba(255,255,255,.85);
  font-size:14px;
  font-weight:500;
}

/* CONTENT */
.content{
  padding:45px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

/* BADGE */
.badge{
  width:max-content;

  padding:8px 16px;

  border-radius:999px;

  background:var(--teal-lt);
  color:var(--teal);

  font-size:13px;
  font-weight:700;

  margin-bottom:20px;
}

/* TITLE */
.content h1{
  font-family:'Playfair Display',serif;
  font-size:40px;
  line-height:1.3;
  margin-bottom:12px;
  color:var(--ink);
}

.desc{
  color:var(--muted);
  font-size:14px;
  line-height:1.7;
  margin-bottom:30px;
  max-width:650px;
}

/* INFO GRID */
.info-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:18px;
  margin-bottom:35px;
}

.info-card{
  background:#fff;

  border:1px solid var(--border);

  border-radius:18px;

  padding:22px;

  box-shadow:var(--shadow);

  transition:.25s;
}

.info-card:hover{
  transform:translateY(-3px);
}

.info-top{
  display:flex;
  align-items:center;
  gap:10px;

  margin-bottom:15px;
}

.icon{
  width:42px;
  height:42px;

  border-radius:12px;

  background:var(--teal-lt);
  color:var(--teal);

  display:grid;
  place-items:center;

  font-size:18px;
}

.info-title{
  font-size:13px;
  color:var(--muted);
}

.info-value{
  font-size:26px;
  font-weight:700;
  color:var(--ink);
}

/* STATUS */
.status{
  display:inline-flex;
  align-items:center;
  gap:8px;

  padding:8px 14px;

  border-radius:999px;

  font-size:13px;
  font-weight:700;
}

.available{
  background:#edfaf4;
  color:var(--ok);
}

.empty{
  background:#fdf0f0;
  color:var(--danger);
}

/* BUTTONS */
.actions{
  display:flex;
  gap:14px;
  flex-wrap:wrap;
}

.btn{
  padding:13px 22px;

  border-radius:14px;

  text-decoration:none;

  font-size:14px;
  font-weight:600;

  transition:.25s;

  display:inline-flex;
  align-items:center;
  gap:10px;
}

.btn-back{
  background:var(--teal);
  color:white;

  box-shadow:0 10px 20px rgba(10,107,102,.20);
}

.btn-back:hover{
  background:var(--teal-dark);
  transform:translateY(-2px);
}

.btn-edit{
  background:white;
  border:1px solid var(--border);
  color:var(--ink);
}

.btn-edit:hover{
  background:#f8fafc;
  transform:translateY(-2px);
}

/* ANIMATION */
@keyframes fadeUp{
  from{
    opacity:0;
    transform:translateY(25px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

/* TABLET */
@media(max-width:900px){

  .detail-card{
    grid-template-columns:1fr;
  }

  .cover-area{
    padding:35px 25px;
  }

  .content{
    padding:35px 28px;
  }

  .content h1{
    font-size:34px;
  }

}

/* MOBILE */
@media(max-width:600px){

  body{
    padding:15px;
  }

  .detail-card{
    border-radius:22px;
  }

  .cover-box img{
    max-width:200px;
    height:290px;
  }

  .content{
    padding:25px 20px;
    text-align:center;
    align-items:center;
  }

  .badge{
    margin-inline:auto;
  }

  .content h1{
    font-size:28px;
  }

  .desc{
    font-size:13px;
  }

  .info-grid{
    width:100%;
    grid-template-columns:1fr;
  }

  .actions{
    width:100%;
    flex-direction:column;
  }

  .btn{
    width:100%;
    justify-content:center;
  }

}

</style>
</head>

<body>

<div class="detail-card">

  <!-- COVER -->
  <div class="cover-area">

    <div class="cover-box">

      <img src="../cover/<?php echo $d['cover']; ?>" alt="Cover Buku">

      <div class="cover-label">
        Cover Buku Perpustakaan
      </div>

    </div>

  </div>

  <!-- CONTENT -->
  <div class="content">

    <div class="badge">
      <i class="fa-solid fa-book"></i>
      Detail Buku
    </div>

    <h1>
      <?php echo $d['judul']; ?>
    </h1>

    <div class="desc">
      Informasi lengkap mengenai buku perpustakaan yang tersedia di sistem digital perpustakaan.
    </div>

    <div class="info-grid">

      <!-- STOK -->
      <div class="info-card">

        <div class="info-top">

          <div class="icon">
            <i class="fa-solid fa-layer-group"></i>
          </div>

          <div class="info-title">
            Jumlah Stok
          </div>

        </div>

        <div class="info-value">
          <?php echo $d['stok']; ?>
        </div>

      </div>

      <!-- STATUS -->
      <div class="info-card">

        <div class="info-top">

          <div class="icon">
            <i class="fa-solid fa-circle-check"></i>
          </div>

          <div class="info-title">
            Status Buku
          </div>

        </div>

        <div>
          <?php if($d['stok'] > 0){ ?>

            <span class="status available">
              <i class="fa-solid fa-check"></i>
              Tersedia
            </span>

          <?php } else { ?>

            <span class="status empty">
              <i class="fa-solid fa-xmark"></i>
              Kosong
            </span>

          <?php } ?>
        </div>

      </div>

    </div>

    <!-- BUTTON -->
    <div class="actions">

      <a href="dashboard.php" class="btn btn-back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
      </a>

    </div>

  </div>

</div>

</body>
</html>