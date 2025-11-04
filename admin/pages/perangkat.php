<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include("../../config/koneksi.php");

// Aktifkan error reporting sementara (bisa dimatikan nanti)
error_reporting(E_ALL);
ini_set('display_errors', 1);

//
// ============================ TAMBAH PERANGKAT ============================
//
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $urutan = intval($_POST['urutan']);
    $foto = null;

    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../../uploads/perangkat/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $filename);
        $foto = $filename;
    }

    mysqli_query($conn, "INSERT INTO perangkat_kelurahan (nama, jabatan, foto, urutan) 
                         VALUES ('$nama', '$jabatan', '$foto', '$urutan')");
    header("Location: perangkat.php");
    exit;
}

//
// ============================ UPLOAD STRUKTUR PEMERINTAHAN ============================
//
if (isset($_POST['upload_struktur'])) {
    if (!empty($_FILES['struktur']['name'])) {
        $target_dir = "../../uploads/struktur/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES["struktur"]["name"]);
        $filePath = $target_dir . $filename;

        move_uploaded_file($_FILES["struktur"]["tmp_name"], $filePath);

        // Simpan struktur baru
        mysqli_query($conn, "INSERT INTO struktur_pemerintahan (gambar) VALUES ('$filename')");
    }

    header("Location: perangkat.php");
    exit;
}

//
// ============================ HAPUS STRUKTUR PEMERINTAHAN ============================
//
if (isset($_GET['hapus_struktur'])) {
    $id = intval($_GET['hapus_struktur']);
    $target_dir = "../../uploads/struktur/";

    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM struktur_pemerintahan WHERE id = $id"));
    if ($data && !empty($data['gambar']) && file_exists($target_dir . $data['gambar'])) {
        unlink($target_dir . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM struktur_pemerintahan WHERE id = $id");
    header("Location: perangkat.php");
    exit;
}

//
// ============================ UPDATE URUTAN PERANGKAT ============================
//
if (isset($_POST['update_urutan'])) {
    foreach ($_POST['urut'] as $id => $urutan) {
        mysqli_query($conn, "UPDATE perangkat_kelurahan SET urutan = " . intval($urutan) . " WHERE id = " . intval($id));
    }
    header("Location: perangkat.php");
    exit;
}

//
// ============================ HAPUS PERANGKAT ============================
//
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query = mysqli_query($conn, "SELECT foto FROM perangkat_kelurahan WHERE id=$id");
    $data = mysqli_fetch_assoc($query);

    if (!empty($data['foto']) && file_exists("../../uploads/perangkat/" . $data['foto'])) {
        unlink("../../uploads/perangkat/" . $data['foto']);
    }

    mysqli_query($conn, "DELETE FROM perangkat_kelurahan WHERE id=$id");
    header("Location: perangkat.php");
    exit;
}

//
// ============================ AMBIL STRUKTUR TERBARU ============================
//
$struktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM struktur_pemerintahan ORDER BY id DESC LIMIT 1"));
$strukturPath = $struktur && file_exists("../../uploads/struktur/" . $struktur['gambar'])
    ? "../../uploads/struktur/" . $struktur['gambar']
    : null;

//
// ============================ AMBIL DATA PERANGKAT ============================
//
$query = mysqli_query($conn, "SELECT * FROM perangkat_kelurahan ORDER BY urutan ASC, id ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Perangkat Kelurahan - Admin</title>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold text-primary">Data Perangkat Kelurahan</h2>
                        <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#formTambah">+ Tambah Perangkat</button>
                    </div>

                    <!-- ===================== UPLOAD STRUKTUR ===================== -->
                    <div class="card shadow-sm p-4 mb-4">
                        <h4 class="fw-bold mb-3 text-secondary">Struktur Pemerintahan Kelurahan</h4>
                        <?php if ($strukturPath): ?>
                            <div class="mb-3 text-center">
                                <img src="<?= $strukturPath ?>" class="img-fluid rounded border shadow-sm mb-3" style="max-width: 600px;">
                                <div>
                                    <a href="?hapus_struktur=<?= $struktur['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus struktur ini?')">
                                        Hapus Struktur
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Belum ada struktur yang diunggah.</p>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="mt-3">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-6">
                                    <input type="file" name="struktur" class="form-control" accept="image/*" required>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" name="upload_struktur" class="btn btn-primary">Upload Struktur</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- ===================== FORM TAMBAH PERANGKAT ===================== -->
                    <div id="formTambah" class="collapse mb-4">
                        <div class="card shadow-sm p-4">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Nama</label>
                                        <input type="text" name="nama" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Jabatan</label>
                                        <input type="text" name="jabatan" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Foto</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">Urutan</label>
                                        <input type="number" name="urutan" class="form-control" value="0" min="0">
                                    </div>
                                </div>
                                <div class="mt-3 d-flex justify-content-end">
                                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ===================== TABEL PERANGKAT ===================== -->
                    <div class="card shadow-sm p-3 mb-4">
                        <table class="table table-bordered align-middle table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Urutan</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query) > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <?php
                                                $fotoPath = "../../uploads/perangkat/" . $row['foto'];
                                                if (!empty($row['foto']) && file_exists($fotoPath)): ?>
                                                    <img src="<?= $fotoPath ?>" width="70" class="rounded shadow-sm">
                                                <?php else: ?>
                                                    <img src='../../assets/default.png' width="70" class="rounded shadow-sm opacity-50">
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                            <td><?= intval($row['urutan']) ?></td>
                                            <td>
                                                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus data perangkat ini?')">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data perangkat.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- ===================== FORM UPDATE URUTAN CEPAT ===================== -->
                    <div class="card shadow-sm p-4">
                        <form action="" method="post">
                            <h5 class="fw-bold mb-3 text-secondary">Atur Urutan Perangkat</h5>
                            <table class="table table-sm table-bordered align-middle">
                                <thead>
                                    <tr class="table-light">
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Urutan Baru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    mysqli_data_seek($query, 0);
                                    while ($row = mysqli_fetch_assoc($query)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                            <td style="width:120px">
                                                <input type="number" name="urut[<?= $row['id'] ?>]" value="<?= $row['urutan'] ?>" class="form-control">
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <div class="text-end">
                                <button type="submit" name="update_urutan" class="btn btn-primary">Simpan Urutan</button>
                            </div>
                        </form>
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