<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Espace Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2>Espace Administrateur</h2>
        <p>Bienvenue Admin <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong></p>
        <br>
        <div class="links">
            <a href="deconnexion.php">تسجيل الخروج (Déconnexion)</a>
        </div>
    </div>

</body>
</html>