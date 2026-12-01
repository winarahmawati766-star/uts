<?php

require_once 'config/koneksi.php';
require_once 'classes/Authentication.php';
require_once 'classes/Authorization.php';

$auth = new Authentication($conn);

Authorization::checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Wina Wear</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>WINA WEAR</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="katalog.php">Katalog</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="dashboard">

    <h1>Dashboard</h1>

    <h3>
        Selamat datang,
        <?= htmlspecialchars($_SESSION['username']) ?>!
    </h3>

    <p>
        Role:
        <?= htmlspecialchars($_SESSION['role']) ?>
    </p>

    <?php if (Authorization::isAdmin()): ?>

        <h3>Menu Admin</h3>

        <p>
            Kamu memiliki akses untuk mengelola produk.
        </p>

        <a href="tambah.php" class="btn">
            Tambah Produk
        </a>

        <a href="katalog.php" class="btn">
            Kelola Produk
        </a>

    <?php else: ?>

        <h3>Menu Pengunjung</h3>

        <p>
            Kamu hanya dapat melihat katalog produk.
        </p>

        <a href="katalog.php" class="btn">
            Lihat Katalog
        </a>

    <?php endif; ?>

    <br><br>

    <a href="logout.php" class="logout">
        Logout
    </a>

</div>

</body>
</html>