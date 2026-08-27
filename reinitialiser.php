<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'dbconnexion.php';
$token = $_GET['token'] ?? '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newToken = $_POST['token'];
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE utilisateurs SET password = ?, token_recuperation = NULL WHERE token_recuperation = ?");
    $stmt->execute([$newPassword, $newToken]);
    
    if ($stmt->rowCount() > 0) {
        header('Location: login.php');
        exit();
    } else {
        $message = "الرمز غير صالح أو تم استخدامه مسبقاً!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser Mot de Passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2>كلمة سر جديدة</h2>

        <?php if($message): ?>
            <div class="alert-danger"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="password" name="password" data-i18n="lbl_pass" placeholder="كلمة السر الجديدة" required>
            <button type="submit" data-i18n="btn_submit">تأكيد</button>
        </form>
    </div>

</body>
</html>