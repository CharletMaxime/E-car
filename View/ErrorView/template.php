<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/error.css"/>
    <link rel="stylesheet" href="../../Public/css/error.css">

    <title><?= $this->e($title) ?></title>

</head>

<body>
<header>
    <nav class="navBar">
        <a class="navLinks" href="/S3_B1_Papers-Please/index.php?action=home">
            <img src="/S3_B1_Papers-Please/public/img/Logo_Papers_Please.png" alt="Logo" class="logoHome">
        </a>
    </nav>
</header>

<main id="content">
    <?= $this->section('content') ?>
</main>

<footer class="footerError">
    <div class="container">
            <a href="/S3_B1_Papers-Please/index.php?action=cgu" class="footerLinks">CGU</a>
            <a href="/S3_B1_Papers-Please/index.php?action=#" class="footerLinks">Contact de l'entreprise</a>
    </div>
</footer>