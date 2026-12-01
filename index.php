<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wina Wear</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>WINA WEAR</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="katalog.php">Katalog</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <h1>Welcome to Wina Wear</h1>
    <p>Temukan gaya fashion terbaik untuk penampilanmu.</p>

    <a href="katalog.php" class="btn">Lihat Katalog</a>
</section>

</body>
</html>