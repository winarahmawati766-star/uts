<?php

session_start();

require_once 'config/koneksi.php';
require_once 'classes/Product.php';
require_once 'classes/Authorization.php';

Authorization::checkRole('admin');

$product = new Product($conn);

$id = $_POST['id'];
$nama = $_POST['nama_baju'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$deskripsi = $_POST['deskripsi'];

if ($product->updateProduk($id, $nama, $kategori, $harga, $stok, $deskripsi)) {

    header("Location: katalog.php");
    exit;

} else {

    echo "Gagal mengupdate produk!";
}

?>