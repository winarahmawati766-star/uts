<?php

class Product {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function tampilkanProduk() {
        return $this->conn->query(
            "SELECT * FROM products ORDER BY id DESC"
        );
    }

    public function tambahProduk($nama, $kategori, $harga, $stok, $deskripsi) {

        $stmt = $this->conn->prepare(
            "INSERT INTO products
            (nama_baju, kategori, harga, stok, deskripsi)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssiis", $nama, $kategori, $harga, $stok, $deskripsi);

        return $stmt->execute();
    }

    public function ambilProduk($id) {

        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProduk($id, $nama, $kategori, $harga, $stok, $deskripsi) {

        $stmt = $this->conn->prepare(
            "UPDATE products SET nama_baju=?, kategori=?, harga=?, stok=?, deskripsi=? WHERE id=?"
        );

        $stmt->bind_param("ssiisi", $nama, $kategori, $harga, $stok, $deskripsi, $id);

        return $stmt->execute();
    }

    public function hapusProduk($id) {

        $stmt = $this->conn->prepare(
            "DELETE FROM products WHERE id=?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}

?>