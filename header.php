<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <a href="login.php" class="logo">SECURE-APP</a>
    <div class="navbar-controls">
        <select id="langSelect" onchange="changeLanguage(this.value)">
            <option value="ar">العربية</option>
            <option value="fr">Français</option>
            <option value="en">English</option>
        </select>
        <button type="button" class="theme-btn" onclick="toggleTheme()">🌙 / ☀️</button>
    </div>
</nav>

<script>
    const translations = {
        ar: {
            title_login: "تسجيل الدخول",
            title_register: "إنشاء حساب جديد",
            title_forgot: "استرجاع كلمة السر",
            btn_login: "دخول",
            btn_register: "تسجيل",
            btn_submit: "إرسال",
            lbl_email: "البريد الإلكتروني",
            lbl_pass: "كلمة السر",
            lbl_confirm: "تأكيد كلمة السر",
            lbl_nom: "اللقب",
            lbl_prenom: "الاسم",
            forgot_link: "نسيت كلمة السر؟"
        },
        fr: {
            title_login: "Connexion",
            title_register: "Créer un compte",
            title_forgot: "Mot de passe oublié",
            btn_login: "Se connecter",
            btn_register: "S'inscrire",
            btn_submit: "Envoyer",
            lbl_email: "Adresse Email",
            lbl_pass: "Mot de passe",
            lbl_confirm: "Confirmer le mot de passe",
            lbl_nom: "Nom",
            lbl_prenom: "Prénom",
            forgot_link: "Mot de passe oublié ?"
        },
        en: {
            title_login: "Sign In",
            title_register: "Create Account",
            title_forgot: "Reset Password",
            btn_login: "Login",
            btn_register: "Register",
            btn_submit: "Submit",
            lbl_email: "Email Address",
            lbl_pass: "Password",
            lbl_confirm: "Confirm Password",
            lbl_nom: "Last Name",
            lbl_prenom: "First Name",
            forgot_link: "Forgot password?"
        }
    };

    function changeLanguage(lang) {
        document.documentElement.dir = (lang === 'ar') ? 'rtl' : 'ltr';
        document.documentElement.lang = lang;
        localStorage.setItem('selectedLang', lang);

        document.querySelectorAll('[data-i18n]').forEach(elem => {
            const key = elem.getAttribute('data-i18n');
            if (translations[lang] && translations[lang][key]) {
                if (elem.tagName === 'INPUT' && elem.type !== 'submit') {
                    elem.placeholder = translations[lang][key];
                } else {
                    elem.innerText = translations[lang][key];
                }
            }
        });
    }

    function toggleTheme() {
        document.body.classList.toggle('light-mode');
        const isLight = document.body.classList.contains('light-mode');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
    }

    window.addEventListener('DOMContentLoaded', () => {
        const savedLang = localStorage.getItem('selectedLang') || 'ar';
        document.getElementById('langSelect').value = savedLang;
        changeLanguage(savedLang);

        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light') {
            document.body.classList.add('light-mode');
        }
    });
</script>