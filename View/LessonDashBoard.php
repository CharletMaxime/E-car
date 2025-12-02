<?php

    $this -> layout('template', ['title' => 'E-CAR']);
?>
<div class="container my-4 w-75 ChangeThemeToDark">
    <h1 class="mb-4 text-center"><?=$this->translate('details of the lesson')?></h1>

    <!-- Informations sur le moniteur et la date -->
    <div class="row card mb-4 shadow">
        <div class="card-header bg-light ChangeThemeToGrey">
            <h4><?=$this->translate('information of the lesson')?></h4>
        </div>
        <div class="card-body ChangeThemeToGrey pb-0">
            <h5 class="card-title ">
                <?=$this->translate('monitor')?> : <span class="fw-bold"><?= $this -> e($monitorName) ?></span>
                <br>
                <br>
                <?=$this->translate('apprentice')?> : <span class="fw-bold"><?= $apprenticeName ?></span>
            </h5>

            <h6 class="card-subtitle mb-2 text-muted"><?=$this->translate('date of the lesson')?> : <span
                        class="fw-bold"><?= $this -> e($date) ?></span></h6>
        </div>
    </div>
    <div class="row justify-content-around ChangeThemeToDark">
        <!-- Compétences et notes associées -->
        <div class="col-12 col-lg-5  card shadow ps-0 pe-0 ChangeThemeToGrey">
            <div class="card-header bg-light ChangeThemeToGrey">
                <h4><?=$this->translate('skills evaluated')?></h4>
            </div>
            <div class="card-body">
                <?= $skillsList ?>
            </div>
        </div>


        <!-- Informations sur le moniteur et la date -->
        <div class="col-12 col-lg-5  card shadow ps-0 pe-0">
            <div class="card-header bg-light ChangeThemeToGrey">
                <h4><?=$this->translate('feedbacks and recommendations')?></h4>
            </div>
            <!-- Pas bien responsive devrait être géré relativement a la taille de l'écran -->
            <div class="card-body ChangeThemeToDark" style="height: 400px; overflow-y: auto;">
                <?= $feedback ?>
            </div>
            <div class="card-footer bg-light ChangeThemeToGrey">
                <form action="/S3_B1_Papers-Please/index.php?action=add-feedback&lessonId=<?= $_GET['lessonId'] ?>"
                      method="post" class="d-flex align-items-center">
                    <input type="text" name="content" class="form-control me-2 ChangeThemeToDark"
                           placeholder="<?=$this->translate('add a commentary...')?>"
                           required>
                    <input type="hidden" name="idLesson" id="hiddenLessonId"
                           value="<?= $_GET['lessonId'] ?? '' ?>">
                    <input type="hidden" name="typePage" value="dashboard">
                    <button class="btn btn-primary" type="submit"><?= $this -> translate('publish') ?></button>
                </form>
            </div>
        </div>
    </div>


    <?php if ($_SESSION['userData']['grade'] == 'MONITOR') : ?>
        <div class="row d-flex justify-content-evenly mt-4">
            <a id="detailsButton" class="btn btn-warning text-white fw-bold col-3 py-3"
               href="/S3_B1_Papers-Please/index.php?action=lesson-window&lessonId=<?= $_GET['lessonId']
               ?>"><?= $this -> translate('modify') ?></a>
            <a type="button" class="btn fw-bold btn-danger col-3 py-3"
               href="/S3_B1_Papers-Please/index.php?action=delete-lesson&lessonId=<?= $_GET['lessonId']
               ?>"><?= $this -> translate('delete') ?></a>
        </div>
    <?php endif; ?>
</div>