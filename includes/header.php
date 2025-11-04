<?php

$isInsidePages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$basePath = $isInsidePages ? '../' : '';


$current_page = basename($_SERVER['PHP_SELF']);
?>

<header class="site-header">
    <div class="header-container">

        <div class="brand">
            <img src="<?= $basePath ?>assets/logo.png" alt="Logo Kelurahan" />
            <div class="brand-text">
                <h1>Kelurahan Sendangan Tengah</h1>
                <p>Kecamatan Kawangkoan</p>
            </div>
        </div>

        <!-- NAVBAR (DESKTOP) -->
        <nav class="navbar">
            <ul>
                <li><a href="<?= $basePath ?>index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="<?= $basePath ?>pages/profil.php" class="<?= ($current_page == 'profil.php') ? 'active' : '' ?>">Profil</a></li>
                <li><a href="<?= $basePath ?>pages/pemerintahan.php" class="<?= ($current_page == 'pemerintahan.php') ? 'active' : '' ?>">Pemerintahan</a></li>
                <li><a href="<?= $basePath ?>pages/informasi.php" class="<?= ($current_page == 'informasi.php') ? 'active' : '' ?>">Informasi Publik</a></li>
                <li><a href="<?= $basePath ?>pages/kontak.php" class="<?= ($current_page == 'kontak.php') ? 'active' : '' ?>">Kontak</a></li>
            </ul>
        </nav>

        <!-- BURGER ICON (MOBILE) -->
        <div class="burger" id="burger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- SIDEBAR MENU (MOBILE) -->
    <div class="sidebar-menu" id="sidebar">
        <ul>
            <li><a href="<?= $basePath ?>index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">Beranda</a></li>
            <li><a href="<?= $basePath ?>pages/profil.php" class="<?= ($current_page == 'profil.php') ? 'active' : '' ?>">Profil</a></li>
            <li><a href="<?= $basePath ?>pages/pemerintahan.php" class="<?= ($current_page == 'pemerintahan.php') ? 'active' : '' ?>">Pemerintahan</a></li>
            <li><a href="<?= $basePath ?>pages/informasi.php" class="<?= ($current_page == 'informasi.php') ? 'active' : '' ?>">Informasi Publik</a></li>
            <li><a href="<?= $basePath ?>pages/kontak.php" class="<?= ($current_page == 'kontak.php') ? 'active' : '' ?>">Kontak</a></li>
        </ul>
    </div>

    <!-- OVERLAY -->
    <div class="overlay" id="overlay"></div>
</header>