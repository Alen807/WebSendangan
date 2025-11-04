<?php
include("../config/koneksi.php");

//  semua perangkat kelurahan berdasarkan urutan 
$result = mysqli_query($conn, "SELECT * FROM perangkat_kelurahan ORDER BY urutan ASC, id ASC");
$perangkat = mysqli_fetch_all($result, MYSQLI_ASSOC);

//  struktur pemerintahan dari tabel struktur_pemerintahan
$struktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM struktur_pemerintahan ORDER BY id DESC LIMIT 1"));
$strukturPath = ($struktur && file_exists("../uploads/struktur/" . $struktur['gambar']))
  ? "../uploads/struktur/" . $struktur['gambar']
  : null;
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pemerintahan Kelurahan Sendangan Tengah</title>

  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/style.css">
  <script src="../js/script.js" defer></script>
</head>

<body>
  <?php include("../includes/header.php"); ?>

  <!-- ===================== Bagian Pimpinan & Perangkat ===================== -->
  <section class="pemerintahan-section">
    <h2>Pimpinan dan Perangkat Kelurahan</h2>

    <div class="perangkat-container">
      <?php if (!empty($perangkat)): ?>
        <?php foreach ($perangkat as $p): ?>
          <?php
          $fotoPath = "../uploads/perangkat/" . $p['foto'];
          $foto = (!empty($p['foto']) && file_exists($fotoPath)) ? $fotoPath : "../assets/default.png";
          ?>
          <div class="card-perangkat">
            <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" />
            <h3><?= htmlspecialchars($p['nama']) ?></h3>
            <p><?= htmlspecialchars($p['jabatan']) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">Belum ada data perangkat kelurahan.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ===================== Struktur Pemerintahan ===================== -->
  <section class="struktur-container">
    <h2>Struktur Pemerintahan Kelurahan</h2>
    <?php if ($strukturPath): ?>
      <img src="<?= htmlspecialchars($strukturPath) ?>" alt="Struktur Organisasi Kelurahan" class="struktur-img" />
      <p>Struktur organisasi Kelurahan Sendangan Tengah sesuai ketentuan yang berlaku.</p>
    <?php else: ?>
      <p class="text-center text-muted">Belum ada struktur pemerintahan yang diunggah.</p>
    <?php endif; ?>
  </section>

  <!-- ===================== Daftar Perangkat (Tabel) ===================== -->
  <section class="pemerintahan-section">
    <h2>Daftar Perangkat Kelurahan</h2>
    <table class="tabel-perangkat">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Jabatan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($perangkat)): $no = 1; ?>
          <?php foreach ($perangkat as $p): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($p['nama']) ?></td>
              <td><?= htmlspecialchars($p['jabatan']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" class="text-center text-muted">Belum ada data perangkat kelurahan.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

  <?php include("../includes/footer.php"); ?>
</body>

</html>