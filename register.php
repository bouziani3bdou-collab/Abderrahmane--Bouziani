<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'dbconnexion.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'USER';

    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $message = "البريد الإلكتروني مستخدم بالفعل!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, ?)");
        if ($insert->execute([$nom, $prenom, $email, $hashedPassword, $role])) {
            header('Location: login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            let pass = document.getElementById('password').value;
            let confirmPass = document.getElementById('confirm_password').value;
            if (pass !== confirmPass) {
                alert("كلمات السر غير متطابقة!");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2 data-i18n="title_register">إنشاء حساب جديد</h2>
        
        <?php if($message): ?>
            <div class="alert-danger"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" onsubmit="return validateForm()">
            <input type="text" name="nom" data-i18n="lbl_nom" placeholder="اللقب" required>
            <input type="text" name="prenom" data-i18n="lbl_prenom" placeholder="الاسم" required>
            <input type="email" name="email" data-i18n="lbl_email" placeholder="البريد الإلكتروني" required>
            <input type="password" id="password" name="password" data-i18n="lbl_pass" placeholder="كلمة السر" required>
            <input type="password" id="confirm_password" data-i18n="lbl_confirm" placeholder="تأكيد كلمة السر" required>
            <select name="role">
                <option value="USER">USER</option>
                <option value="ADMIN">ADMIN</option>
            </select>
            <button type="submit" data-i18n="btn_register">تسجيل</button>
        </form>

        <div class="links">
            <a href="login.php" data-i18n="title_login">لديك حساب بالفعل؟ تسجيل الدخول</a>
        </div>
    </div>

</body>
</html>