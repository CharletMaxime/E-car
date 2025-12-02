<?php
$this -> layout('template', ['title' => $title]);
?>
<h1><?= $h1 ?></h1>
<div class="accueil">
    <a href="?action=home">
    <input type="button" name="accueil" id="accueil" value="Accueil">
    </a>
</div>
<video autoplay muted loop id="myVideo">
    <source src="/S3_B1_Papers-Please/public/video/error.mp4" type="video/mp4">
</video>