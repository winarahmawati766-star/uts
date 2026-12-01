<?php

session_start();

require_once 'config/koneksi.php';
require_once 'classes/Product.php';
require_once 'classes/Authorization.php';

Authorization::checkRole('admin');

$product = new Product($conn);

$id = $_GET['id'];
$data = $product->ambilProduk($id);

if (!$data) {
    die("Produk tidak ditemukan!");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <h2>Edit Produk</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id"
        value="<?= $data['id'] ?>">

        <label>Nama Baju</label>
        <input type="text" name="nama_baju"
        value="<?= htmlspecialchars($data['nama_baju']) ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($data['kategori']) ?>" required>

        <label>Harga</label>
        <input type="number" name="harga"
        value="<?= $data['harga'] ?>" required>

        <label>Stok</label>
        <input type="number" name="stok"
        value="<?= $data['stok'] ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>

        <button type="submit">Update Produk</button>

    </form>

    <a href="katalog.php">Kembali</a>

</div>

</body>
</html>