<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'dbconnexion.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'ADMIN') {
            header('Location: dashboardadmin.php');
        } else {
            header('Location: dashboarduser.php');
        }
        exit();
    } else {
        $error = "البريد الإلكتروني أو كلمة السر غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2 data-i18n="title_login">تسجيل الدخول</h2>
        
        <?php if($error): ?>
            <div class="alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" data-i18n="lbl_email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" data-i18n="lbl_pass" placeholder="كلمة السر" required>
            <button type="submit" data-i18n="btn_login">دخول</button>
        </form>

        <div class="links">
            <a href="forgot.php" data-i18n="forgot_link">نسيت كلمة السر؟</a><br><br>
            <a href="register.php" data-i18n="title_register">إنشاء حساب جديد</a>
        </div>
    </div>

</body>
</html>