<?php
$this->layout('template', ['title' => $this->translate('Register a user')]);
?>

<div class="form-container">
    <p class="titleLogin"><?=$this->translate('Login')?></p>

    <!-- Affichage du message d'erreur -->
    <?php if (isset($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form class="formLogin" method="post" action="?action=register">
        <div class="input-groupLogin">
            <label for="username"><?=$this->translate('Username')?></label>
            <input type="text" name="username" id="username" placeholder=""
                   value="<?= htmlspecialchars($data['username'] ?? '') ?>"
                   required>
        </div>

        <div class="input-groupLogin">
            <label for="password"><?=$this->translate('Password')?></label>
            <input type="password" name="password" id="password" placeholder="" minlength="6" required>
        </div>

        <div class="input-groupEmail">
            <label for="email"><?=$this->translate('Email')?></label>
            <input type="email" name="email" id="email" placeholder="" required>
        </div>
        <div class="input-groupInformations">
            <label for="firstName"><?=$this->translate('First name')?></label>
            <input type="text" name="firstName" id="firstName" placeholder="" required>
        </div>
        <div class="input-groupInformations">
            <label for="lastName"><?=$this->translate('Last name')?></label>
            <input type="text" name="lastName" id="lastName" placeholder="" required>
        </div>
        <div class="typeGrade">
            <label for="grade"><?=$this->translate('Assign a role (Be careful with the assigned role!)')?></label>
            <select name="grade" id="grade" required>
                <option><?=$this->translate('Admin')?></option>
                <option><?=$this->translate('Instructor')?></option>
                <option><?=$this->translate('Apprentice')?></option>
            </select>
        </div>
        <input type="submit" class="sign" value="<?=$this->translate('Register the user')?>">
    </form>
</div>
