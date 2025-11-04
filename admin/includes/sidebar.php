<?php
$prefix = (basename(dirname($_SERVER['PHP_SELF'])) === 'pages') ? '../' : '';
?>
<!-- BURGER MENU -->
<div class="admin-burger" id="adminBurger">
    <span></span>
    <span></span>
    <span></span>
</div>

<!-- SIDEBAR -->
<nav class="sidebar" id="adminSidebar">
    <h4>Kelurahan Admin</h4>
    <ul>
        <li><a href="<?= $prefix ?>dashboard.php">Dashboard</a></li>
        <li><a href="<?= $prefix ?>pages/berita.php">Manajemen Berita</a></li>
        <li><a href="<?= $prefix ?>pages/perangkat.php">Data Perangkat</a></li>
        <li><a href="<?= $prefix ?>pages/kelurahan.php">Profil Kelurahan</a></li>
        <li><a href="<?= $prefix ?>logout.php" class="logout-link">Logout</a></li>
    </ul>
</nav>