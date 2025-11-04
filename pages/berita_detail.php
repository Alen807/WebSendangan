<?php
include("../config/koneksi.php");

// Pastikan ada parameter id
if (!isset($_GET['id'])) {
    header("Location: informasi.php");
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
if (mysqli_num_rows($query) == 0) {
    header("Location: informasi.php");
    exit;
}
$berita = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($berita['judul']) ?> | Kelurahan Sendangan Tengah</title>

    <!-- ==== GLOBAL STYLE ==== -->
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/style.css">

    <!-- ==== FONT & ICON ==== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="../js/script.js" defer></script>

</head>

<body>
    <?php include("../includes/header.php"); ?>

    <main>
        <section class="detail-section">
            <h1 class="judul"><?= htmlspecialchars($berita['judul']) ?></h1>
            <div class="tanggal"><?= date("d M Y", strtotime($berita['tanggal'])) ?></div>

            <?php
            $gambarPath = "../uploads/berita/" . htmlspecialchars($berita['gambar']);
            if (!empty($berita['gambar']) && file_exists($gambarPath)): ?>
                <div class="gambar-container">
                    <img src="<?= $gambarPath ?>" alt="<?= htmlspecialchars($berita['judul']) ?>">
                </div>
            <?php else: ?>
                <div class="gambar-container">
                    <img src="../assets/default-news.jpg" alt="Gambar Tidak Tersedia">
                </div>
            <?php endif; ?>

            <div class="isi">
                <?= nl2br($berita['isi']) ?>
            </div>

            <div style="text-align:center;">
                <a href="informasi.php" class="kembali">← Kembali ke Daftar Berita</a>
            </div>
        </section>
    </main>

    <?php include("../includes/footer.php"); ?>
</body>

</html>