<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include("../../config/koneksi.php");

//  data profil kelurahan
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));

//  data statistik penduduk
$penduduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_penduduk ORDER BY tahun DESC LIMIT 1"));

//  data profesi penduduk
$profesi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_profesi ORDER BY tahun DESC LIMIT 1"));

//  peta kelurahan
$peta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_peta ORDER BY id DESC LIMIT 1"));

//  daftar video potensi desa
$videos = mysqli_query($conn, "SELECT * FROM video_potensi ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kelurahan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="admin-wrapper">
        <?php include("../includes/sidebar.php"); ?>

        <div class="admin-main">
            <?php include("../includes/header.php"); ?>

            <main class="admin-content">
                <div class="container-fluid">
                    <h1 class="mb-4 fw-bold text-primary">Profil Kelurahan</h1>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">Profil berhasil diperbarui.</div>
                    <?php endif; ?>

                    <div class="card shadow-sm p-4">
                        <!-- PROFIL SINGKAT -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Profil Singkat</h4>
                            <p><?= nl2br(htmlspecialchars($profil['profil_singkat'] ?? 'Belum ada data.')) ?></p>
                        </div>

                        <!-- PROFIL UMUM -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Profil Umum</h4>
                            <p><?= nl2br(htmlspecialchars($profil['profil_umum'] ?? 'Belum ada data.')) ?></p>
                        </div>

                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Visi</h4>
                            <p><?= nl2br(htmlspecialchars($profil['visi'] ?? 'Belum ada data.')) ?></p>
                        </div>

                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Misi</h4>
                            <p><?= nl2br(htmlspecialchars($profil['misi'] ?? 'Belum ada data.')) ?></p>
                        </div>

                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Sejarah</h4>
                            <p><?= nl2br(htmlspecialchars($profil['sejarah'] ?? 'Belum ada data.')) ?></p>
                        </div>

                        <!-- FOTO PIMPINAN -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Foto Pimpinan</h4>
                            <div class="row text-center">
                                <div class="col-md-6 mb-3">
                                    <strong>Lurah</strong><br>
                                    <?php if (!empty($profil['foto_lurah'])): ?>
                                        <img src="../../uploads/profil/<?= htmlspecialchars($profil['foto_lurah']) ?>" class="img-fluid rounded shadow-sm mt-2" style="max-width:180px;">
                                    <?php else: ?>
                                        <p>Belum ada foto lurah.</p>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <strong>Sekretaris Lurah</strong><br>
                                    <?php if (!empty($profil['foto_seklur'])): ?>
                                        <img src="../../uploads/profil/<?= htmlspecialchars($profil['foto_seklur']) ?>" class="img-fluid rounded shadow-sm mt-2" style="max-width:180px;">
                                    <?php else: ?>
                                        <p>Belum ada foto sekretaris lurah.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- PETA KELURAHAN -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Peta Kelurahan</h4>
                            <?php if (!empty($peta['file_peta']) && file_exists("../../uploads/peta/" . $peta['file_peta'])): ?>
                                <img src="../../uploads/peta/<?= htmlspecialchars($peta['file_peta']) ?>"
                                    class="img-fluid rounded shadow-sm peta-kelurahan">
                            <?php else: ?>
                                <p>Peta kelurahan belum diunggah.</p>
                            <?php endif; ?>
                        </div>


                        <!-- DATA PENDUDUK -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Data Statistik Penduduk</h4>
                            <?php if ($penduduk): ?>
                                <table class="table table-bordered mt-3">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tahun</th>
                                            <th>Total Penduduk</th>
                                            <th>Laki-laki</th>
                                            <th>Perempuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= htmlspecialchars($penduduk['tahun']) ?></td>
                                            <td><?= number_format($penduduk['total_penduduk']) ?> Jiwa</td>
                                            <td><?= number_format($penduduk['laki_laki']) ?> Jiwa</td>
                                            <td><?= number_format($penduduk['perempuan']) ?> Jiwa</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <canvas id="genderChart" height="120"></canvas>
                            <?php else: ?>
                                <p>Belum ada data penduduk.</p>
                            <?php endif; ?>
                        </div>

                        <!-- DATA PROFESI -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Data Profesi Penduduk</h4>
                            <?php if ($profesi): ?>
                                <table class="table table-bordered mt-3">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tahun</th>
                                            <th>Petani</th>
                                            <th>Pedagang</th>
                                            <th>PNS</th>
                                            <th>Pelajar</th>
                                            <th>Lainnya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?= htmlspecialchars($profesi['tahun']) ?></td>
                                            <td><?= number_format($profesi['petani']) ?></td>
                                            <td><?= number_format($profesi['pedagang']) ?></td>
                                            <td><?= number_format($profesi['pns']) ?></td>
                                            <td><?= number_format($profesi['pelajar']) ?></td>
                                            <td><?= number_format($profesi['lainnya']) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <canvas id="jobChart" height="120"></canvas>
                            <?php else: ?>
                                <p>Belum ada data profesi.</p>
                            <?php endif; ?>
                        </div>

                        <!-- VIDEO POTENSI DESA -->
                        <div class="mb-4">
                            <h4 class="fw-bold text-secondary">Video Potensi Desa</h4>
                            <?php if (mysqli_num_rows($videos) > 0): ?>
                                <div class="row">
                                    <?php while ($v = mysqli_fetch_assoc($videos)): ?>
                                        <div class="col-md-4 mb-4">
                                            <div class="card shadow-sm">
                                                <video controls class="w-100 rounded-top" height="220">
                                                    <source src="../../uploads/video/<?= htmlspecialchars($v['file_video']) ?>" type="video/mp4">
                                                    Browser Anda tidak mendukung video.
                                                </video>
                                                <div class="card-body">
                                                    <h6 class="card-title"><?= htmlspecialchars($v['judul']) ?></h6>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: ?>
                                <p>Belum ada video potensi desa yang diunggah.</p>
                            <?php endif; ?>
                        </div>

                        <div class="text-end mt-4">
                            <a href="profil_form.php" class="btn btn-primary">Edit Profil</a>
                        </div>
                    </div>
                </div>
            </main>

            <?php include("../includes/footer.php"); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        <?php if ($penduduk): ?>
            const genderCtx = document.getElementById("genderChart");
            new Chart(genderCtx, {
                type: "pie",
                data: {
                    labels: ["Laki-laki", "Perempuan"],
                    datasets: [{
                        data: [<?= $penduduk['laki_laki'] ?>, <?= $penduduk['perempuan'] ?>],
                        backgroundColor: ["#3366cc", "#ff6699"],
                    }]
                },
                options: {
                    responsive: true
                }
            });
        <?php endif; ?>

        <?php if ($profesi): ?>
            const jobCtx = document.getElementById("jobChart");
            new Chart(jobCtx, {
                type: "bar",
                data: {
                    labels: ["Petani", "Pedagang", "PNS", "Pelajar", "Lainnya"],
                    datasets: [{
                        data: [
                            <?= $profesi['petani'] ?>,
                            <?= $profesi['pedagang'] ?>,
                            <?= $profesi['pns'] ?>,
                            <?= $profesi['pelajar'] ?>,
                            <?= $profesi['lainnya'] ?>
                        ],
                        backgroundColor: "#4e73df"
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>

    <script defer src="assets/js/sidebar.js"></script>
</body>

</html>