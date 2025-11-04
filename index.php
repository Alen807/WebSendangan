<?php
include("config/koneksi.php");

// Ambil data profil kelurahan
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));

// Ambil dua perangkat pertama (biasanya Lurah dan Seklur)
$pimpinan = mysqli_query($conn, "SELECT * FROM perangkat_kelurahan ORDER BY urutan ASC LIMIT 2");

// Ambil 3 berita utama untuk slider
$beritaUtama = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");

// Ambil struktur pemerintahan
$struktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM struktur_pemerintahan ORDER BY id DESC LIMIT 1"));
$strukturPath = ($struktur && file_exists("uploads/struktur/" . $struktur['gambar']))
  ? "uploads/struktur/" . $struktur['gambar']
  : "assets/struktur-kelurahan.jpg";

// Ambil video potensi desa
$videos = mysqli_query($conn, "SELECT * FROM video_potensi ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kelurahan Sendangan Tengah</title>

  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/style.css">

  <script defer src="js/script.js"></script>
</head>

<body>
  <?php include("includes/header.php"); ?>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-overlay">
      <img src="assets/logo.png" alt="Logo Tengah" class="hero-logo" />
      <h2>SELAMAT DATANG DI WEBSITE RESMI</h2>
      <h1>PEMERINTAH KELURAHAN SENDANGAN TENGAH</h1>
    </div>
  </section>

  <main>
    <!-- PROFIL SINGKAT -->
    <section class="about">
      <h2>Profil Singkat</h2>
      <p><?= nl2br(htmlspecialchars($profil['profil_singkat'] ?? 'Belum ada data profil singkat.')) ?></p>
    </section>

    <!-- PIMPINAN KELURAHAN -->
    <section class="profil-pimpinan">
      <div class="profil-container">
        <?php if (mysqli_num_rows($pimpinan) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($pimpinan)): ?>
            <?php
            $fotoPath = "uploads/perangkat/" . $p['foto'];
            $foto = (!empty($p['foto']) && file_exists($fotoPath)) ? $fotoPath : "assets/default.png";
            ?>
            <div class="profil-foto">
              <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" class="foto-pimpinan">
              <h3><?= htmlspecialchars($p['nama']) ?></h3>
              <p><?= htmlspecialchars($p['jabatan']) ?></p>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-center text-muted">Belum ada data pimpinan kelurahan.</p>
        <?php endif; ?>

        <div class="visi-misi">
          <h2>Visi & Misi Kelurahan</h2>
          <h3>Visi</h3>
          <p><em><?= nl2br(htmlspecialchars($profil['visi'] ?? 'Belum ada visi.')) ?></em></p>
          <h3>Misi</h3>
          <p><?= nl2br(htmlspecialchars($profil['misi'] ?? 'Belum ada misi.')) ?></p>
        </div>
      </div>
    </section>

    <!-- STRUKTUR KELURAHAN -->
    <section class="struktur-kelurahan">
      <div class="struktur-container">
        <h2>Struktur Pemerintahan Kelurahan Sendangan Tengah</h2>
        <p>Berikut adalah struktur organisasi Kelurahan Sendangan Tengah.</p>

        <?php if ($struktur && file_exists($strukturPath)): ?>
          <img src="<?= htmlspecialchars($strukturPath) ?>" alt="Struktur Pemerintahan" class="struktur-img">
        <?php else: ?>
          <p class="text-center text-muted">Belum ada gambar struktur pemerintahan yang diunggah.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- VIDEO POTENSI DESA -->
    <section class="video-section">
      <h2>Video Potensi Desa</h2>
      <?php if (mysqli_num_rows($videos) > 0): ?>
        <div class="video-grid">
          <?php while ($v = mysqli_fetch_assoc($videos)): ?>
            <div class="video-card">
              <video controls>
                <source src="uploads/video/<?= htmlspecialchars($v['file_video']) ?>" type="video/mp4">
                Browser Anda tidak mendukung pemutar video.
              </video>
              <h4><?= htmlspecialchars($v['judul']) ?></h4>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p style="text-align:center; color:#666;">Belum ada video potensi desa yang diunggah.</p>
      <?php endif; ?>
    </section>

    <!-- BERITA UTAMA -->
    <section class="berita-slider">
      <h2>Berita Utama</h2>
      <div class="slider-wrapper">
        <button class="slider-btn prev" id="prevBtn">&#10094;</button>

        <div class="slider-container">
          <div class="slider">
            <?php if (mysqli_num_rows($beritaUtama) > 0): ?>
              <?php while ($b = mysqli_fetch_assoc($beritaUtama)): ?>
                <div class="card" onclick="location.href='pages/berita_detail.php?id=<?= $b['id'] ?>'">
                  <?php if (!empty($b['gambar']) && file_exists("uploads/berita/" . $b['gambar'])): ?>
                    <img src="uploads/berita/<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>" />
                  <?php else: ?>
                    <img src="assets/default-news.jpg" alt="Berita" />
                  <?php endif; ?>
                  <div class="card-content">
                    <h3><?= htmlspecialchars($b['judul']) ?></h3>
                    <p><?= substr(strip_tags($b['isi']), 0, 120) ?>...</p>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p class="text-center text-muted">Belum ada berita utama.</p>
            <?php endif; ?>
          </div>
        </div>

        <button class="slider-btn next" id="nextBtn">&#10095;</button>
      </div>
    </section>
  </main>

  <?php include("includes/footer.php"); ?>
</body>

</html>