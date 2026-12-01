<?php

session_start();

require_once 'config/koneksi.php';
require_once 'classes/Product.php';

$product = new Product($conn);
$data = $product->tampilkanProduk();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Katalog Wina Wear</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>WINA WEAR</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="katalog.php">Katalog</a>
        <a href="login.php">Login</a>
    </div>
</nav>

<div class="container">

    <h1>Katalog Produk</h1>
    <p>Temukan produk fashion favoritmu.</p>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="tambah.php" class="btn">+ Tambah Produk</a>
    <?php endif; ?>

    <div class="produk-container">

        <?php while ($row = $data->fetch_assoc()): ?>

        <div class="produk-card">

            <h3>
                <?= htmlspecialchars($row['nama_baju']) ?>
            </h3>

            <p>Kategori: <?= htmlspecialchars($row['kategori']) ?></p>

            <p>Harga: Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>

            <p>Stok: <?= (int)$row['stok'] ?></p>

            <p><?= htmlspecialchars($row['deskripsi']) ?></p>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>

                <a href="edit.php?id=<?= $row['id'] ?>" class="btn">Edit</a>

                <a href="hapus.php?id=<?= $row['id'] ?>"
                   class="btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus produk?')">
                   Hapus
                </a>

            <?php endif; ?>

        </div>

        <?php endwhile; ?>

    </div>

</div>

</body>
</html>