<?php

require_once 'config/koneksi.php';
require_once 'classes/Authentication.php';

$auth = new Authentication($conn);

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($auth->login($username, $password)) {

        header("Location: dashboard.php");
        exit;

    } else {

        $pesan = "Username atau password salah!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Wina Wear</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

    <h2>WINA WEAR</h2>
    <p>Silakan login terlebih dahulu</p>

    <form method="POST">

        <input type="text"
        name="username"
        placeholder="Username"
        required>

        <input type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>

    <a href="index.php">Kembali ke Home</a>

</div>

</body>
</html>