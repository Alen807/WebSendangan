<?php
include("../config/koneksi.php");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Informasi & Berita | Kelurahan Sendangan Tengah</title>

  <!-- ✅ Urutan CSS: header.css dulu, baru style.css -->
  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/style.css">

  <!-- ✅ Tambahkan script burger menu agar bisa di semua halaman -->
  <script src="../js/script.js" defer></script>
</head>

<body>
  <?php include("../includes/header.php"); ?>

  <section class="info-section">
    <h2>Informasi & Berita Terkini</h2>

    <div class="berita-grid">
      <?php
      $query = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");
      if (mysqli_num_rows($query) > 0):
        while ($row = mysqli_fetch_assoc($query)):
          $isi_pendek = strip_tags(substr($row['isi'], 0, 150)) . "...";
          $gambarPath = "../uploads/berita/" . htmlspecialchars($row['gambar']);
      ?>
          <div class="card-berita">
            <?php if (!empty($row['gambar']) && file_exists($gambarPath)): ?>
              <img src="<?= $gambarPath ?>" alt="<?= htmlspecialchars($row['judul']) ?>" />
            <?php else: ?>
              <img src="../assets/default-news.jpg" alt="Gambar Tidak Tersedia" />
            <?php endif; ?>

            <div class="content">
              <div class="tanggal"><?= date("d M Y", strtotime($row['tanggal'])) ?></div>
              <h3><?= htmlspecialchars($row['judul']) ?></h3>
              <p><?= $isi_pendek ?></p>
              <a href="berita_detail.php?id=<?= $row['id'] ?>" class="read-more">Baca Selengkapnya</a>
            </div>
          </div>
      <?php
        endwhile;
      else:
        echo "<p style='text-align:center; color:#555;'>Belum ada berita yang dipublikasikan.</p>";
      endif;
      ?>
    </div>
  </section>

  <?php include("../includes/footer.php"); ?>
</body>

</html>