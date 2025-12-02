<?php

    use Injector\Injector;

?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/footer.css">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/main.css">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/navbar.css">
    <title><?= $this -> e($title) ?></title>


    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
    <script>console.log('Coucou 1');</script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>console.log('Coucou 2');</script>
    <script src="/S3_B1_Papers-Please/public/js/Internationalisation.js"></script>
    <script type="module" src="/S3_B1_Papers-Please/public/js/Theme.js"></script>


    <script>
        function getSession() {
            return <?= json_encode($_SESSION) ?>;
        }


    </script>

</head>

<body class="ChangeThemeToDark">
<header>
    <nav class="main-nav">
        <div class="nav-logo-container">
            <a class="nav-logo" href="/S3_B1_Papers-Please/index.php?action=home">
                <img src="/S3_B1_Papers-Please/public/img/logo_ecar.png" alt="Logo" class="nav-logo-img">
            </a>
        </div>
        <div class="nav-links">
            <a class="nav-item" href="#" type="button" data-bs-toggle="modal" data-bs-target="#notificationsModal">
                <img src="/S3_B1_Papers-Please/public/img/notification.png" alt="Notification" class="nav-icon">
            </a>
            <a class="nav-item" href="/S3_B1_Papers-Please/index.php?action=login">
                <img src="/S3_B1_Papers-Please/public/img/connexion.png" alt="Déconnexion" class="nav-icon">
            </a>
            <a class="nav-item" href="#" type="button" data-bs-toggle="modal" data-bs-target="#languageModal">
                <img src="/S3_B1_Papers-Please/public/img/parametres.png" alt="Paramètre" class="nav-icon">
            </a>
        </div>
    </nav>
</header>

<main id="content" class="ChangeThemeToDark">
    <?= $this -> section('content') ?>
</main>


<?php if ($_SESSION["adminData"]["grade"] == "ADMIN"): ?>
    <a href="/S3_B1_Papers-Please/index.php?action=handle-accounts"
       class="btn btn-secondary home-button fixed-buttons shadow material-symbols-outlined m-1 fs-1 p-3
       ChangeThemeToDark">manage_accounts</a>

    <?php if (isset($_SESSION['userData'])) : ?>
        <div id="loggedAs" class="border rounded-0 border-2 border-danger shadow fw-bold card text-black
        bg-white
        mb-3">
            <div class="card-body ChangeThemeToDark">Connecté en tant que
                : <?= $_SESSION['userData']['firstName'] .
                ' ' .
                $_SESSION['userData']['lastName'] ?>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <a href="/S3_B1_Papers-Please/index.php?action=stats" class="btn btn-secondary stats-button shadow
material-symbols-outlined m-1 fs-1 p-3 ChangeThemeToDark">query_stats</a>

    <a href="/S3_B1_Papers-Please/index.php?action=home" class="btn btn-secondary home-button shadow
material-symbols-outlined m-1 fs-1 p-3 ChangeThemeToDark">home</a>

<?php endif; ?>

<footer class="footer">
    <div class="footerContainer">
        <div class="legal">
            <a href="?action=cgu">Conditions générales d'utilisation</a>
            <a href="?action=legal-mentions">Mentions légales</a>
            <p>© 2025 E-CAR. Tous droits réservés.</p>
        </div>
        <div class="social-media">
            <a href="/S3_B1_Papers-Please/index.php?action=home" class="btn-social-media">
                <img src="/S3_B1_Papers-Please/public/img/facebook.png" alt="Facebook"/>
            </a>
            <a href="/S3_B1_Papers-Please/index.php?action=home" class="btn-social-media">
                <img src="/S3_B1_Papers-Please/public/img/instagram.png" alt="Instagram"/>
            </a>
            <a href="/S3_B1_Papers-Please/index.php?action=home" class="btn-social-media">
                <img src="/S3_B1_Papers-Please/public/img/x.png" alt="X / Twitter"/>
            </a>
        </div>
    </div>
</footer>

<!-- Modal -->
<div class="modal fade " id="languageModal" tabindex="-1" aria-labelledby="languageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header ChangeThemeToGrey">
                <h5 class="modal-title" id="languageModalLabel"><?= $this -> translate('settings') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ChangeThemeToDark">

                <h6>Change Theme</h6>
                <button type="button" class="btn btn-dark" onclick="setTheme('dark')"><?= $this -> translate(
                        'Dark Theme') ?></button>
                <button type="button" class="btn btn-light" onclick="setTheme('light')"><?= $this -> translate(
                        'Light Theme') ?></button>
                <h6><?= $this -> translate('change language') ?></h6>
                <button type="button" class="btn btn-primary" onclick="changeLanguage('en')">English</button>
                <button type="button" class="btn btn-secondary" onclick="changeLanguage('fr')">Français</button>
                <hr>
            </div>
        </div>
    </div>
</div>


<?php
    if (isset($_SESSION["userData"])) {
        echo Injector ::getInstance() -> getGenerateTemplateService() -> checkNotifications();
    }
?>

</body>
</html>