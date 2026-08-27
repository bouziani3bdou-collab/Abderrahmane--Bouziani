<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'dbconnexion.php';
$link = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $token = bin2hex(random_bytes(16));
        $update = $pdo->prepare("UPDATE utilisateurs SET token_recuperation = ? WHERE email = ?");
        $update->execute([$token, $email]);
        
        $link = "reinitialiser.php?token=" . $token;
    } else {
        $error = "البريد الإلكتروني غير موجود!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2 data-i18n="title_forgot">استرجاع كلمة السر</h2>
        
        <?php if($error): ?>
            <div class="alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" data-i18n="lbl_email" placeholder="البريد الإلكتروني" required>
            <button type="submit" data-i18n="btn_submit">إرسال</button>
        </form>

        <?php if($link): ?>
            <div class="links" style="margin-top:20px;">
                <p style="color:#00ff00;">[Simulation Mail] الرابط:</p>
                <a href="<?= $link ?>"><?= $link ?></a>
            </div>
        <?php endif; ?>

        <div class="links">
            <a href="login.php" data-i18n="title_login">العودة لتسجيل الدخول</a>
        </div>
    </div>

</body>
</html>