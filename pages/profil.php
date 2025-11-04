<?php
include("../config/koneksi.php");

// Ambil data profil kelurahan
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));

// Ambil data penduduk terbaru
$penduduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_penduduk ORDER BY tahun DESC LIMIT 1"));

// Ambil data profesi terbaru
$profesi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_profesi ORDER BY tahun DESC LIMIT 1"));

// Ambil struktur pemerintahan
$struktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM struktur_pemerintahan ORDER BY id DESC LIMIT 1"));
$strukturPath = ($struktur && file_exists("../uploads/struktur/" . $struktur['gambar']))
  ? "../uploads/struktur/" . $struktur['gambar']
  : "../assets/struktur-kelurahan.jpg";

// Ambil daftar perangkat teratas (Lurah & Seklur)
$pimpinan = mysqli_query($conn, "SELECT * FROM perangkat_kelurahan ORDER BY urutan ASC LIMIT 2");

// Ambil daftar video potensi desa
$videos = mysqli_query($conn, "SELECT * FROM video_potensi ORDER BY id DESC");

// Ambil data peta kelurahan
$peta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_peta ORDER BY id DESC LIMIT 1"));
$petaPath = ($peta && !empty($peta['file_peta']) && file_exists("../uploads/peta/" . $peta['file_peta']))
  ? "../uploads/peta/" . $peta['file_peta']
  : null;
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil Kelurahan Sendangan Tengah</title>

  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
  <?php include("../includes/header.php"); ?>

  <main>
    <section class="page-header">
      <h2>Profil Kelurahan Sendangan Tengah</h2>
    </section>

    <!-- Profil Umum -->
    <section class="content">
      <h3>Profil Umum</h3>
      <p><?= nl2br(htmlspecialchars($profil['profil_umum'] ?? 'Belum ada data profil kelurahan.')) ?></p>
    </section>

    <!-- Pimpinan Kelurahan -->
    <section class="profil-pimpinan">
      <div class="profil-container foto-atas">
        <?php if (mysqli_num_rows($pimpinan) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($pimpinan)): ?>
            <?php
            $fotoPath = "../uploads/perangkat/" . $p['foto'];
            $foto = (!empty($p['foto']) && file_exists($fotoPath)) ? $fotoPath : "../assets/default.png";
            ?>
            <div class="profil-foto">
              <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" class="foto-pimpinan" />
              <h3><?= htmlspecialchars($p['nama']) ?></h3>
              <p><?= htmlspecialchars($p['jabatan']) ?></p>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-center text-muted">Belum ada data pimpinan kelurahan.</p>
        <?php endif; ?>
      </div>

      <div class="visi-misi bawah">
        <h2>Visi & Misi Kelurahan</h2>
        <h3>Visi</h3>
        <p><em><?= nl2br(htmlspecialchars($profil['visi'] ?? 'Belum ada visi.')) ?></em></p>

        <h3>Misi</h3>
        <p><?= nl2br(htmlspecialchars($profil['misi'] ?? 'Belum ada misi.')) ?></p>
      </div>
    </section>

    <!-- Peta Kelurahan -->
    <section class="peta-kelurahan">
      <div class="peta-container">
        <h2>Peta Kelurahan <?= htmlspecialchars($peta['nama_kelurahan'] ?? 'Sendangan Tengah') ?></h2>
        <?php if ($petaPath): ?>
          <img src="<?= htmlspecialchars($petaPath) ?>" alt="Peta Kelurahan" class="peta-img" style="max-width:100%; height:auto;">
        <?php else: ?>
          <p class="text-center text-muted">Belum ada peta kelurahan yang diunggah.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- Struktur Kelurahan -->
    <section class="struktur-kelurahan">
      <div class="struktur-container">
        <h2>Struktur Pemerintahan Kelurahan</h2>
        <p>Berikut merupakan struktur organisasi resmi Kelurahan Sendangan Tengah.</p>

        <?php if ($struktur && file_exists($strukturPath)): ?>
          <img src="<?= htmlspecialchars($strukturPath) ?>" alt="Struktur Kelurahan" class="struktur-img">
        <?php else: ?>
          <p class="text-center text-muted">Belum ada struktur organisasi yang diunggah.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- Sejarah -->
    <section class="content">
      <h3>Sejarah Kelurahan</h3>
      <p><?= nl2br(htmlspecialchars($profil['sejarah'] ?? 'Belum ada data sejarah kelurahan.')) ?></p>
    </section>

    <!-- Video Potensi Desa -->
    <section class="video-section">
      <h2>Video Potensi Desa</h2>
      <?php if (mysqli_num_rows($videos) > 0): ?>
        <div class="video-grid">
          <?php while ($v = mysqli_fetch_assoc($videos)): ?>
            <div class="video-card">
              <video controls>
                <source src="http://<?= $_SERVER['HTTP_HOST'] ?>/WebSendengan/uploads/video/<?= htmlspecialchars($v['file_video']) ?>" type="video/mp4">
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

    <!-- Data Statistik Penduduk -->
    <section class="data-kelurahan">
      <h2>Data Statistik Kelurahan</h2>
      <?php if ($penduduk):
        $total = (int)$penduduk['total_penduduk'];
        $laki = (int)$penduduk['laki_laki'];
        $perempuan = (int)$penduduk['perempuan'];
        $persenLaki = ($total > 0) ? round(($laki / $total) * 100, 1) : 0;
        $persenPerempuan = ($total > 0) ? round(($perempuan / $total) * 100, 1) : 0;
      ?>
        <div class="data-summary">
          <div class="data-card">
            <h3>Total Penduduk</h3>
            <p><?= number_format($total) ?> Jiwa</p>
          </div>
          <div class="data-card">
            <h3>Laki-laki</h3>
            <p><?= number_format($laki) ?> Jiwa (<?= $persenLaki ?>%)</p>
          </div>
          <div class="data-card">
            <h3>Perempuan</h3>
            <p><?= number_format($perempuan) ?> Jiwa (<?= $persenPerempuan ?>%)</p>
          </div>
        </div>
      <?php else: ?>
        <p>Data penduduk belum tersedia.</p>
      <?php endif; ?>

      <div class="chart-container">
        <?php if ($penduduk && $total > 0): ?>
          <div class="chart-card">
            <h3>Perbandingan Penduduk (Laki-laki vs Perempuan)</h3>
            <canvas id="genderChart"></canvas>
          </div>
        <?php endif; ?>

        <?php if ($profesi): ?>
          <div class="chart-card">
            <h3>Profesi Penduduk Tahun <?= htmlspecialchars($profesi['tahun']) ?></h3>
            <canvas id="jobChart"></canvas>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <?php include("../includes/footer.php"); ?>

  <script src="../js/script.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    <?php if ($penduduk && $total > 0): ?>
      new Chart(document.getElementById("genderChart"), {
        type: "pie",
        data: {
          labels: ["Laki-laki", "Perempuan"],
          datasets: [{
            data: [<?= $laki ?>, <?= $perempuan ?>],
            backgroundColor: ["#3366cc", "#ff6699"],
          }],
        },
        options: {
          responsive: true
        }
      });
    <?php endif; ?>

    <?php if ($profesi): ?>
      new Chart(document.getElementById("jobChart"), {
        type: "pie",
        data: {
          labels: ["Petani", "Pedagang", "PNS", "Pelajar", "Lainnya"],
          datasets: [{
            data: [
              <?= (int)$profesi['petani'] ?>,
              <?= (int)$profesi['pedagang'] ?>,
              <?= (int)$profesi['pns'] ?>,
              <?= (int)$profesi['pelajar'] ?>,
              <?= (int)$profesi['lainnya'] ?>
            ],
            backgroundColor: ["#33cc99", "#ff9933", "#3366cc", "#cc33ff", "#ff6666"],
          }],
        },
        options: {
          responsive: true
        }
      });
    <?php endif; ?>
  </script>
</body>

</html>