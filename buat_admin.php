<?php
require_once 'config/koneksi.php';

$username = "admin";
$password = password_hash("password", PASSWORD_DEFAULT);
$role = "admin";

$stmt = $conn->prepare(
    "UPDATE users SET password = ?, role = ? WHERE username = ?"
);

$stmt->bind_param("sss", $password, $role, $username);

if ($stmt->execute()) {
    echo "Password admin berhasil diperbarui!";
} else {
    echo "Gagal: " . $stmt->error;
}
?>