<?php
include("../config/koneksi.php");

// Amil data kontak kelurahan
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT alamat, email, telepon FROM profil_kelurahan LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak Kelurahan Sendangan Tengah</title>


  <link rel="stylesheet" href="../css/header.css">
  <link rel="stylesheet" href="../css/style.css">


  <script src="../js/script.js" defer></script>

  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    main {
      flex: 1;
    }
  </style>
</head>

<body>
  <?php include("../includes/header.php"); ?>

  <main>
    <section class="page-header">
      <h2>Kontak Kami</h2>
    </section>

    <section class="content">
      <p>Anda dapat menghubungi kami melalui alamat dan kontak berikut:</p>
      <p><strong>Alamat:</strong> <?= htmlspecialchars($profil['alamat']) ?: '-' ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($profil['email']) ?: '-' ?></p>
      <p><strong>Telepon:</strong> <?= htmlspecialchars($profil['telepon']) ?: '-' ?></p>
    </section>
  </main>

  <?php include("../includes/footer.php"); ?>
</body>

</html>