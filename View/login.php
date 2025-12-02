<?php
    session_start();
?>
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
    <title>Connexion E-car</title>
</head>

<div class="form-container">
    <p class="titleLogin"><?= $this -> translate('Login') ?></p>

    <!-- Affichage du message d'erreur -->
    <?php if (isset($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form class="formLogin" method="post" action="?action=login">
        <div class="input-groupLogin">
            <label for="username"><?= $this -> translate('Username') ?></label>
            <input type="text" class="shadow" name="username" id="username" placeholder=""
                   value="<?= htmlspecialchars($data['username'] ?? '') ?>"
                   required>
        </div>

        <div class="input-groupLogin">
            <label for="password"><?= $this -> translate('Password') ?></label>
            <input type="password" class="shadow" name="password" id="password" placeholder=""
                   autocomplete="current-password"
                   required>
        </div>
        <input type="submit" class="sign mt-4 shadow" value="Connect">
    </form>
</div>
