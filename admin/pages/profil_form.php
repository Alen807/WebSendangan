<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include("../../config/koneksi.php");

// === DATA PROFIL KELURAHAN ===
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));
if (!$profil) {
    mysqli_query($conn, "INSERT INTO profil_kelurahan (id, profil_umum, profil_singkat, visi, misi, sejarah, foto_lurah, foto_seklur, alamat, email, telepon)
                         VALUES (1, '', '', '', '', '', '', '', '', '', '')");
    $profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));
}

// === DATA PENDUDUK ===
$penduduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_penduduk ORDER BY tahun DESC LIMIT 1"));
if (!$penduduk) {
    mysqli_query($conn, "INSERT INTO data_penduduk (tahun, total_penduduk, laki_laki, perempuan) VALUES (YEAR(CURDATE()), 0, 0, 0)");
    $penduduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_penduduk ORDER BY tahun DESC LIMIT 1"));
}

// === DATA PROFESI ===
$profesi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_profesi ORDER BY tahun DESC LIMIT 1"));
if (!$profesi) {
    mysqli_query($conn, "INSERT INTO data_profesi (tahun, petani, pedagang, pns, pelajar, lainnya) VALUES (YEAR(CURDATE()), 0, 0, 0, 0, 0)");
    $profesi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM data_profesi ORDER BY tahun DESC LIMIT 1"));
}

// === DATA PETA ===
$peta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_peta ORDER BY id DESC LIMIT 1"));

// === HAPUS PETA ===
if (isset($_GET['hapus_peta'])) {
    if (!empty($peta['file_peta']) && file_exists("../../uploads/peta/" . $peta['file_peta'])) {
        unlink("../../uploads/peta/" . $peta['file_peta']);
    }
    mysqli_query($conn, "UPDATE profil_peta SET file_peta='' WHERE id=" . $peta['id']);
    header("Location: profil_form.php");
    exit;
}

// === SIMPAN PERUBAHAN PROFIL ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['upload_video'])) {
    $profil_umum = $_POST['profil_umum'];
    $profil_singkat = $_POST['profil_singkat'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $sejarah = $_POST['sejarah'];

    $alamat = $_POST['alamat'] ?? '';
    $email = $_POST['email'] ?? '';
    $telepon = $_POST['telepon'] ?? '';

    $total = $_POST['total_penduduk'];
    $laki = $_POST['laki_laki'];
    $perempuan = $_POST['perempuan'];

    $petani = $_POST['petani'];
    $pedagang = $_POST['pedagang'];
    $pns = $_POST['pns'];
    $pelajar = $_POST['pelajar'];
    $lainnya = $_POST['lainnya'];

    $foto_lurah = $profil['foto_lurah'];
    $foto_seklur = $profil['foto_seklur'];
    $uploadDir = "../../uploads/profil/";

    if (!empty($_FILES['foto_lurah']['name'])) {
        $fileName = time() . "_lurah_" . basename($_FILES['foto_lurah']['name']);
        move_uploaded_file($_FILES['foto_lurah']['tmp_name'], $uploadDir . $fileName);
        $foto_lurah = $fileName;
    }

    if (!empty($_FILES['foto_seklur']['name'])) {
        $fileName = time() . "_seklur_" . basename($_FILES['foto_seklur']['name']);
        move_uploaded_file($_FILES['foto_seklur']['tmp_name'], $uploadDir . $fileName);
        $foto_seklur = $fileName;
    }

    // === SIMPAN PROFIL ===
    $stmt = $conn->prepare("UPDATE profil_kelurahan SET profil_umum=?, profil_singkat=?, visi=?, misi=?, sejarah=?, foto_lurah=?, foto_seklur=?, alamat=?, email=?, telepon=? WHERE id=1");
    $stmt->bind_param("ssssssssss", $profil_umum, $profil_singkat, $visi, $misi, $sejarah, $foto_lurah, $foto_seklur, $alamat, $email, $telepon);
    $stmt->execute();

    // === SIMPAN DATA PENDUDUK ===
    $stmt = $conn->prepare("UPDATE data_penduduk SET total_penduduk=?, laki_laki=?, perempuan=? WHERE id=?");
    $stmt->bind_param("iiii", $total, $laki, $perempuan, $penduduk['id']);
    $stmt->execute();

    // === SIMPAN DATA PROFESI ===
    $stmt = $conn->prepare("UPDATE data_profesi SET petani=?, pedagang=?, pns=?, pelajar=?, lainnya=? WHERE id=?");
    $stmt->bind_param("iiiiii", $petani, $pedagang, $pns, $pelajar, $lainnya, $profesi['id']);
    $stmt->execute();

    // === SIMPAN PETA ===
    $nama_kelurahan = $_POST['nama_kelurahan'] ?? '';
    $filePeta = $peta['file_peta'] ?? '';
    $uploadPetaDir = "../../uploads/peta/";

    if (!is_dir($uploadPetaDir)) mkdir($uploadPetaDir, 0777, true);

    if (!empty($_FILES['file_peta']['name'])) {
        $fileName = time() . "_" . basename($_FILES['file_peta']['name']);
        move_uploaded_file($_FILES['file_peta']['tmp_name'], $uploadPetaDir . $fileName);
        if (!empty($filePeta) && file_exists($uploadPetaDir . $filePeta)) unlink($uploadPetaDir . $filePeta);
        $filePeta = $fileName;
    }

    $cekPeta = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM profil_peta LIMIT 1"));
    if ($cekPeta) {
        $stmt = $conn->prepare("UPDATE profil_peta SET nama_kelurahan=?, file_peta=? WHERE id=?");
        $stmt->bind_param("ssi", $nama_kelurahan, $filePeta, $cekPeta['id']);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO profil_peta (nama_kelurahan, file_peta) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_kelurahan, $filePeta);
        $stmt->execute();
    }

    header("Location: profil_form.php?success=1");
    exit;
}

// === UPLOAD VIDEO POTENSI DESA ===
if (isset($_POST['upload_video'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul_video']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi_video']);
    $fileName = null;

    if (!is_dir("../../uploads/video")) mkdir("../../uploads/video", 0777, true);

    if (isset($_FILES['file_video']) && $_FILES['file_video']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['video/mp4', 'video/webm'];
        if (in_array($_FILES['file_video']['type'], $allowed) && $_FILES['file_video']['size'] <= 50000000) {
            $fileName = time() . "_" . basename($_FILES['file_video']['name']);
            move_uploaded_file($_FILES['file_video']['tmp_name'], "../../uploads/video/" . $fileName);
            mysqli_query($conn, "INSERT INTO video_potensi (judul, deskripsi, file_video) VALUES ('$judul', '$deskripsi', '$fileName')");
        }
    }
    header("Location: profil_form.php");
    exit;
}

// === HAPUS VIDEO ===
if (isset($_GET['hapus_video'])) {
    $id = (int)$_GET['hapus_video'];
    $v = mysqli_fetch_assoc(mysqli_query($conn, "SELECT file_video FROM video_potensi WHERE id=$id"));
    if ($v && file_exists("../../uploads/video/" . $v['file_video'])) unlink("../../uploads/video/" . $v['file_video']);
    mysqli_query($conn, "DELETE FROM video_potensi WHERE id=$id");
    header("Location: profil_form.php");
    exit;
}

$videos = mysqli_query($conn, "SELECT * FROM video_potensi ORDER BY tanggal_upload DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Kelurahan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/sidebar.css">
</head>

<body>
    <div class="admin-wrapper">
        <?php include("../includes/sidebar.php"); ?>
        <div class="admin-main">
            <?php include("../includes/header.php"); ?>

            <main class="admin-content">
                <div class="container-fluid">
                    <h1 class="mb-4 fw-bold text-primary">Edit Profil Kelurahan</h1>

                    <!-- FORM PROFIL UTAMA -->
                    <form method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
                        <h4 class="fw-bold text-secondary mb-3">Profil Kelurahan</h4>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Profil Umum</label>
                            <textarea name="profil_umum" class="form-control" rows="3"><?= htmlspecialchars($profil['profil_umum']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Profil Singkat</label>
                            <textarea name="profil_singkat" class="form-control" rows="2"><?= htmlspecialchars($profil['profil_singkat']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Visi</label>
                            <textarea name="visi" class="form-control" rows="3"><?= htmlspecialchars($profil['visi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Misi</label>
                            <textarea name="misi" class="form-control" rows="3"><?= htmlspecialchars($profil['misi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sejarah</label>
                            <textarea name="sejarah" class="form-control" rows="3"><?= htmlspecialchars($profil['sejarah']) ?></textarea>
                        </div>

                        <!-- INFORMASI KONTAK -->
                        <h4 class="fw-bold text-secondary mt-4 mb-3">Informasi Kontak</h4>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($profil['alamat']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profil['email']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($profil['telepon']) ?>">
                        </div>

                        <!-- FOTO PIMPINAN -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Foto Lurah</label><br>
                                <?php if (!empty($profil['foto_lurah'])): ?>
                                    <img src="../../uploads/profil/<?= htmlspecialchars($profil['foto_lurah']) ?>" class="img-fluid rounded mb-2" style="max-width:150px;">
                                <?php endif; ?>
                                <input type="file" name="foto_lurah" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Foto Sekretaris Lurah</label><br>
                                <?php if (!empty($profil['foto_seklur'])): ?>
                                    <img src="../../uploads/profil/<?= htmlspecialchars($profil['foto_seklur']) ?>" class="img-fluid rounded mb-2" style="max-width:150px;">
                                <?php endif; ?>
                                <input type="file" name="foto_seklur" class="form-control">
                            </div>
                        </div>

                        <!-- FORM PETA -->
                        <h4 class="fw-bold text-secondary mt-4 mb-3">Peta Kelurahan</h4>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Kelurahan</label>
                            <input type="text" name="nama_kelurahan" class="form-control" value="<?= htmlspecialchars($peta['nama_kelurahan'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload File Peta (JPG/PNG)</label><br>
                            <?php if (!empty($peta['file_peta']) && file_exists("../../uploads/peta/" . $peta['file_peta'])): ?>
                                <div class="card mb-2" style="max-width:700px;">
                                    <div class="card-body text-center">
                                        <img src="../../uploads/peta/<?= htmlspecialchars($peta['file_peta']) ?>" class="img-fluid" style="width:100%; height:auto;">
                                    </div>
                                </div>
                                <a href="?hapus_peta=1" class="btn btn-danger mb-2" onclick="return confirm('Hapus file peta ini?')">Hapus Peta</a>
                            <?php endif; ?>
                            <input type="file" name="file_peta" class="form-control" accept="image/*">
                        </div>

                        <!-- DATA PENDUDUK -->
                        <h4 class="fw-bold text-secondary mt-4 mb-3">Data Statistik Penduduk</h4>
                        <div class="row">
                            <div class="col-md-4 mb-3"><label class="form-label fw-bold">Total Penduduk</label><input type="number" name="total_penduduk" class="form-control" value="<?= $penduduk['total_penduduk'] ?>"></div>
                            <div class="col-md-4 mb-3"><label class="form-label fw-bold">Laki-laki</label><input type="number" name="laki_laki" class="form-control" value="<?= $penduduk['laki_laki'] ?>"></div>
                            <div class="col-md-4 mb-3"><label class="form-label fw-bold">Perempuan</label><input type="number" name="perempuan" class="form-control" value="<?= $penduduk['perempuan'] ?>"></div>
                        </div>

                        <!-- DATA PROFESI -->
                        <h4 class="fw-bold text-secondary mt-4 mb-3">Data Profesi Penduduk</h4>
                        <div class="row">
                            <div class="col-md-2 mb-3"><label class="form-label">Petani</label><input type="number" name="petani" class="form-control" value="<?= $profesi['petani'] ?>"></div>
                            <div class="col-md-2 mb-3"><label class="form-label">Pedagang</label><input type="number" name="pedagang" class="form-control" value="<?= $profesi['pedagang'] ?>"></div>
                            <div class="col-md-2 mb-3"><label class="form-label">PNS</label><input type="number" name="pns" class="form-control" value="<?= $profesi['pns'] ?>"></div>
                            <div class="col-md-2 mb-3"><label class="form-label">Pelajar</label><input type="number" name="pelajar" class="form-control" value="<?= $profesi['pelajar'] ?>"></div>
                            <div class="col-md-2 mb-3"><label class="form-label">Lainnya</label><input type="number" name="lainnya" class="form-control" value="<?= $profesi['lainnya'] ?>"></div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="kelurahan.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>

                    <!-- MANAJEMEN VIDEO POTENSI DESA -->
                    <hr class="my-5">
                    <h3 class="fw-bold text-secondary mb-3">🎥 Video Potensi Desa</h3>
                    <form method="POST" enctype="multipart/form-data" class="card p-4 mb-4 shadow-sm" style="max-width:700px;">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Video</label>
                            <input type="text" name="judul_video" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Video</label>
                            <textarea name="deskripsi_video" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">File Video (MP4/WebM, maks 50MB)</label>
                            <input type="file" name="file_video" class="form-control" accept="video/mp4,video/webm" required>
                        </div>
                        <button type="submit" name="upload_video" class="btn btn-success">Upload Video</button>
                    </form>

                    <!-- DAFTAR VIDEO -->
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center bg-white shadow-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Preview</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                while ($v = mysqli_fetch_assoc($videos)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($v['judul']) ?></td>
                                        <td>
                                            <video width="200" controls>
                                                <source src="../../uploads/video/<?= htmlspecialchars($v['file_video']) ?>" type="video/mp4">
                                            </video>
                                        </td>
                                        <td><?= date('d M Y', strtotime($v['tanggal_upload'])) ?></td>
                                        <td><a href="?hapus_video=<?= $v['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus video ini?')">Hapus</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </main>

            <?php include("../includes/footer.php"); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="assets/js/sidebar.js"></script>
</body>

</html>