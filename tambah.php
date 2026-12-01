<?php

session_start();

require_once 'classes/Authorization.php';

Authorization::checkRole('admin');

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <h2>Tambah Produk Baru</h2>

    <form action="simpan.php" method="POST">

        <label>Nama Baju</label>
        <input type="text" name="nama_baju" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">Pilih Kategori</option>
            <option value="Kaos">Kaos</option>
            <option value="Kemeja">Kemeja</option>
            <option value="Hoodie">Hoodie</option>
            <option value="Celana">Celana</option>
        </select>

        <label>Harga</label>
        <input type="number" name="harga" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required></textarea>

        <button type="submit">Simpan Produk</button>

    </form>

    <a href="katalog.php">Kembali ke Katalog</a>

</div>

</body>
</html>