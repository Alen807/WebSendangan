<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../../config/koneksi.php';

$action = $_GET['action'] ?? 'list';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Berita - Admin</title>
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
                        <h2 class="fw-bold text-primary">Manajemen Berita</h2>
                        <a href="?action=tambah" class="btn btn-primary">+ Tambah Berita</a>
                    </div>

                    <?php
                    // === TAMBAH BERITA ===
                    if ($action === 'tambah') {
                    ?>
                        <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Berita</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Isi Berita</label>
                                <textarea name="isi" rows="5" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar Thumbnail</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="berita.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                        <?php
                        if (isset($_POST['simpan'])) {
                            $judul = mysqli_real_escape_string($conn, $_POST['judul']);
                            $isi = mysqli_real_escape_string($conn, $_POST['isi']);
                            $tanggal = date('Y-m-d H:i:s');
                            $gambar = '';

                            if (!empty($_FILES['gambar']['name'])) {
                                $dir = '../../uploads/berita/';
                                if (!is_dir($dir)) mkdir($dir, 0777, true);
                                $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
                                move_uploaded_file($_FILES['gambar']['tmp_name'], $dir . $namaFile);
                                $gambar = $namaFile;
                            }

                            $query = "INSERT INTO berita (judul, isi, gambar, tanggal) VALUES ('$judul', '$isi', '$gambar', '$tanggal')";
                            if (mysqli_query($conn, $query)) {
                                echo "<script>alert('Berita berhasil ditambahkan!'); window.location='berita.php';</script>";
                            } else {
                                echo "<div class='alert alert-danger mt-3'>Gagal menyimpan berita.</div>";
                            }
                        }
                    }

                    // === EDIT BERITA ===
                    elseif ($action === 'edit' && isset($_GET['id'])) {
                        $id = intval($_GET['id']);
                        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita WHERE id=$id"));

                        if (!$data) {
                            echo "<div class='alert alert-warning'>Berita tidak ditemukan.</div>";
                        } else {
                        ?>
                            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Judul Berita</label>
                                    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Isi Berita</label>
                                    <textarea name="isi" rows="5" class="form-control" required><?= htmlspecialchars($data['isi']) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Ganti Gambar (opsional)</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                    <?php if ($data['gambar']): ?>
                                        <div class="mt-2">
                                            <img src="../../uploads/berita/<?= htmlspecialchars($data['gambar']) ?>" width="150" class="rounded shadow-sm">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="berita.php" class="btn btn-secondary">Batal</a>
                                    <button type="submit" name="update" class="btn btn-success">Perbarui</button>
                                </div>
                            </form>
                        <?php
                            if (isset($_POST['update'])) {
                                $judul = mysqli_real_escape_string($conn, $_POST['judul']);
                                $isi = mysqli_real_escape_string($conn, $_POST['isi']);
                                $gambar = $data['gambar'];

                                if (!empty($_FILES['gambar']['name'])) {
                                    $dir = '../../uploads/berita/';
                                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                                    $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
                                    move_uploaded_file($_FILES['gambar']['tmp_name'], $dir . $namaFile);
                                    if ($gambar && file_exists($dir . $gambar)) unlink($dir . $gambar);
                                    $gambar = $namaFile;
                                }

                                $query = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambar' WHERE id=$id";
                                if (mysqli_query($conn, $query)) {
                                    echo "<script>alert('Berita diperbarui!'); window.location='berita.php';</script>";
                                } else {
                                    echo "<div class='alert alert-danger mt-3'>Gagal memperbarui berita.</div>";
                                }
                            }
                        }
                    }

                    // === HAPUS BERITA ===
                    elseif ($action === 'hapus' && isset($_GET['id'])) {
                        $id = intval($_GET['id']);
                        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM berita WHERE id=$id"));
                        if ($row && $row['gambar']) {
                            $path = '../../uploads/berita/' . $row['gambar'];
                            if (file_exists($path)) unlink($path);
                        }
                        mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
                        echo "<script>alert('Berita dihapus!'); window.location='berita.php';</script>";
                    }

                    // === LIST BERITA ===
                    else {
                        $res = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");
                        ?>
                        <div class="card shadow-sm p-3">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Judul</th>
                                        <th>Gambar</th>
                                        <th>Tanggal</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>
                                            <td>$no</td>
                                            <td>{$row['judul']}</td>
                                            <td>";
                                        if (!empty($row['gambar'])) {
                                            echo "<img src='../../uploads/berita/{$row['gambar']}' width='80' class='rounded'>";
                                        } else {
                                            echo "-";
                                        }
                                        echo "</td>
                                            <td>{$row['tanggal']}</td>
                                            <td>
                                                <a href='?action=edit&id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                                <a href='?action=hapus&id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus berita ini?\")'>Hapus</a>
                                            </td>
                                        </tr>";
                                        $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </main>

            <?php include("../includes/footer.php"); ?>
        </div>
    </div>
    <script defer src="assets/js/sidebar.js"></script>

</body>

</html>