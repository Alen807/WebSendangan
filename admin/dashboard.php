<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php'; // koneksi DB
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Kelurahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/admin.css">

</head>

<body>

    <?php include 'includes/sidebar.php'; ?>

    <main class="p-4" style="margin-left: 260px;">
        <div class="container-fluid">
            <h1 class="mb-4">Dashboard Admin</h1>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Berita</h5>
                            <?php
                            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM berita");
                            $data = mysqli_fetch_assoc($result);
                            ?>
                            <p class="fs-3 fw-bold text-primary"><?= $data['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Perangkat</h5>
                            <?php
                            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM perangkat");
                            $data = mysqli_fetch_assoc($result);
                            ?>
                            <p class="fs-3 fw-bold text-success"><?= $data['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">User Aktif</h5>
                            <?php
                            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
                            $data = mysqli_fetch_assoc($result);
                            ?>
                            <p class="fs-3 fw-bold text-info"><?= $data['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h4>Selamat datang, <strong><?= $_SESSION['admin'] ?></strong>!</h4>
                <p>Gunakan menu di samping untuk mengelola data kelurahan.</p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="assets/js/sidebar.js"></script>

</body>

</html>