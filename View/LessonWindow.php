<?php
    $this -> layout('template', ['title' => 'E-CAR']);
?>

<div class="container my-5 w-75">
    <div class="card rounded shadow">
        <div class="card-header ChangeThemeToGrey">
            <h3><?=$this->translate('Modify a lesson')?></h3>
        </div>
        <div class="card-body ChangeThemeToGrey">

            <!-- Choix de la leçon -->
            <div class="mb-4">
                <label for="lessonSelect" class="form-label"><?=$this->translate('Choose a lesson')?></label>
                <select class="form-select ChangeThemeToDark" name="lessonSelect" id="lessonSelect">
                    <option selected value="0"><?=$this->translate('Choose a lesson')?></option>
                    <?= $listLessons ?>
                </select>
            </div>

            <form action="/S3_B1_Papers-Please/index.php?action=lesson-window&lessonId=<?= $_GET["lessonId"] ?>"
                  method="post">
                <!-- ID de leçon caché -->
                <input type="hidden" name="hiddenLessonId" id="hiddenLessonId" value="<?= $_GET['lessonId'] ?? '' ?>">

                <!-- Bloc principal contenant tous les éléments -->
                <div class="row row-cols-1 row-cols-lg-3 g-4">

                    <!-- Bloc 1: Connaître et maîtriser son véhicule -->
                    <div class="col ">
                        <div class="bg-light rounded p-3 shadow h-100 ChangeThemeToDark">
                            <h5 class="mb-3 fs-3 "><?=$this->translate('Know and master your vehicle:')?></h5>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Know how to sit and ensure safety on board:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[1]" id="skill-1" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Perform vehicle checks:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[2]" id="skill-2" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Know and use the controls:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[3]" id="skill-3" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                        </div>
                    </div>

                    <!-- Bloc 2: Appréhender la route -->
                    <div class="col ">
                        <div class="bg-light rounded p-3 shadow h-100 ChangeThemeToDark">
                            <h5 class="mb-3 fs-3"><?=$this->translate('Understand the road:')?></h5>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Gather information:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[4]" id="skill-4" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Adapt your speed to circumstances:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[5]" id="skill-5" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Apply regulations:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[6]" id="skill-6" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                        </div>
                    </div>

                    <!-- Bloc 3: Partager la route avec les autres utilisateurs -->
                    <div class="col ">
                        <div class="bg-light rounded p-3 shadow h-100 ChangeThemeToDark">
                            <h5 class="mb-3 fs-3"><?=$this->translate('Share the road with other users:')?></h5>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Communicate with other users:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[7]" id="skill-7" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Share the road:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[8]" id="skill-8" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                            <div class="mb-3">
                                <p class="mb-0 fw-bold"><?=$this->translate('Maintain safety distances:')?></p>
                                <span class="rangeValue"><?=$this->translate('Not evaluated')?></span>
                                <input type="range" name="skills[9]" id="skill-9" class="form-range progress-slider"
                                       min="0" max="100" step="20" value="0">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Boutons de sauvegarde et détails -->
                <div class="row mt-4">
                    <div class="col-md-6 my-2 d-grid">
                        <button id="save-button" type="submit" class="btn btn-primary fw-bold p-3 shadow"><?=$this->translate('Save')?>
                        </button>
                    </div>
                    <div class="col-md-6 my-2 d-grid">
                        <a id="detailsButton" class="btn btn-success fw-bold p-3 shadow"
                           href="/S3_B1_Papers-Please/index.php?action=apprentice-window&lessonId=<?= $_GET['lessonId']
                           ?>"><?=$this->translate('View details')?></a>
                    </div>
                </div>
            </form>

            <!-- Formulaire de feedback séparé -->
            <div class="col-12 mt-4">
                <div class="bg-light rounded p-3 shadow ChangeThemeToDark">
                    <h5 class="mb-3"><?=$this->translate('Comments and recommendations:')?></h5>
                    <div class="form-group">
                        <div>
                            <?= ($listFeedBack) ?>
                        </div>
                        <form action="/S3_B1_Papers-Please/index.php?action=add-feedback&lessonId=<?= $_GET['lessonId'] ?>"
                              method="POST" class="w-100 align-items-center">

                            <div class="row">
                                <div class="col-md-8 col-12">
                                    <input type="text" name="content" class="form-control ChangeThemeToDark"
                                           placeholder="Ajouter un commentaire..." required>
                                    <input type="hidden" name="idLesson" id="hiddenLessonId"
                                           value="<?= $_GET['lessonId'] ?? '' ?>">
                                    <input type="hidden" name="typePage" value="window">
                                </div>
                                <div class="col-md-4 col-12 mt-2 mt-md-0">
                                    <button class="btn btn-primary w-100" type="submit">Publier</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<script>
    const list = <?= json_encode($list) ?>;
</script>

<script type="module" src="/S3_B1_Papers-Please/Public/js/DetailsButtonInLessonWindow.js"></script>
<script type="module" src="/S3_B1_Papers-Please/Public/js/UpdateRangeText.js"></script>
<script type="module" src="/S3_B1_Papers-Please/Public/js/LessonSelectionInLessonWindow.js"></script>