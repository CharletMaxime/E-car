<?php
$this->layout('template', ['title' => $homeSetName]);
$locale = 'fr_FR';
setlocale(LC_TIME, 'fr_FR.UTF-8');
$week = isset($_GET['week']) ? (int)$_GET['week'] : 0;

$date = new DateTime("monday this week $week week");
$startDate = date('d', strtotime("monday this week $week week"));
$endDate = date('d', strtotime("sunday this week $week week"));
$year = date('Y', strtotime("monday this week $week week"));

$formatter = new IntlDateFormatter($locale, IntlDateFormatter::FULL, IntlDateFormatter::NONE, null, null, 'MMMM');
$startMonth = ucfirst($formatter->format(new DateTime("monday this week $week week")));
$endMonth = ucfirst($formatter->format(new DateTime("sunday this week $week week")));

if ($startMonth === $endMonth) {
    $month = $startMonth;
} else {
    $month = $startMonth . ' - ' . $endMonth;
}
?>
<link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/homeStyleSheet.css">

<div class="container-fluid p-3">
    <div class="row m-2 justify-content-around" id="row1">
        <!-- Carte Informations -->
        <div class="col-12 col-xxl-3 m-2 rounded p-0 ChangeThemeToDark">
            <div class="card shadow h-100 ChangeThemeToGrey">
                <h5 class="card-header ChangeThemeToGrey"><?= $this->translate('information') ?></h5>
                <div class="card-body">
                    <p class="card-title bold fs-2"><?= $this->translate('welcome') ?> <?= $prenom ?> <?= $nom ?></p>
                </div>
            </div>
        </div>


        <!-- Carte Calendrier -->
        <div class="col-12 col-xxl-8 p-0 rounded shadow m-2 p-0 ChangeThemeToGrey">
            <div class="card shadow h-100 ChangeThemeToGrey">
                <h5 class="card-header bold ChangeThemeToGrey"><?= $this->translate(
                        'schedule from') ?><?= $startDate ?>
                    <?= $this->translate('to') ?>
                    <?= $endDate ?> | <?= $month ?> <?= $year
                    ?></h5>
                <div class="card-body p-0 ChangeThemeToDark">
                    <?= $calendar ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row m-2 d-flex align-items-stretch justify-content-around" id="row2">
        <!-- Carte leçons -->
        <div class="col-12 col-xxl-5 align-self-stretch px-0 m-2">
            <div class="card shadow h-100 ChangeThemeToGrey">
                <h5 class="card-header bold mb-3"><?= $this->translate('your last lessons') ?></h5>
                <div class="card-body p-1" id="lessonCard">
                    <select id="lessonSelect" class="form-select p-2 ChangeThemeToDark" multiple
                            aria-label="Sélection multiple">
                        <?= $listLessonsComponent ?>
                    </select>
                    <div class="row my-3 text-center justify-content-evenly">
                        <a class="btn btn-primary fw-bold col-3" id="detailsButton"><?= $this->translate(
                                'see in details') ?></a>
                        <?php if (in_array($_SESSION["userData"]["grade"], ["MONITOR", "ADMIN"])) : ?>
                            <a type="button" class="btn btn-warning text-white fw-bold col-3" id="updateButton"
                               href="/S3_B1_Papers-Please/index.php?action=lesson-window"><?= $this->translate(
                                    'modify')
                                ?></a>
                            <a type="button" class="btn fw-bold btn-danger col-3" id="deleteButton"
                               data-bs-toggle="modal"
                               data-bs-target="#myModal"><?= $this->translate('delete') ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte Statistiques -->
        <div class="col-12 col-xxl-6 m-2 p-0 ChangeThemeToGrey" id="linkStats"
             href="/S3_B1_Papers-Please/index.php?action=stats">
            <div class="card shadow ChangeThemeToGrey">
                <div class="card-header pb-0 ChangeThemeToGrey">
                    <div class="row m-0 p-0 ChangeThemeToGrey">
                        <div class="col-10 ChangeThemeToGrey">
                            <h5><?= $this->translate('skills radar') ?></h5>
                        </div>
                        <div class="col-2 d-flex align-items-center justify-content-end ChangeThemeToGrey">

                            <button class="btn fs-4 material-symbols-outlined ChangeThemeToGrey"
                                    id="helpPopover"
                                    data-bs-toggle="popover"
                                    data-bs-placement="right"
                                    data-bs-trigger="hover focus"
                                    title=<?= $this->translate('Skills') ?>>
                                help
                            </button>
                            <div id="popoverContent" class="d-none ChangeThemeToGrey">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>C1</strong> : <?= $this->translate('c1') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C2</strong> : <?= $this->translate('c2') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C3</strong> : <?= $this->translate('c3') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C4</strong> : <?= $this->translate('c4') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C5</strong> : <?= $this->translate('c5') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C6</strong> : <?= $this->translate('c6') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C7</strong> : <?= $this->translate('c7') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C8</strong> : <?= $this->translate('c8') ?>
                                    </li>
                                    <li class="list-group-item"><strong>C9</strong> : <?= $this->translate('c9') ?>
                                    </li>
                                </ul>
                            </div>

                            <a class="btn fs-4 material-symbols-outlined" id="linkStats"
                               href="/S3_B1_Papers-Please/index.php?action=stats">query_stats</a>
                        </div>
                    </div>
                    <?php if ($_SESSION["userData"]["grade"] == "MONITOR") : ?>
                        <?= $navTabs ?>
                    <?php endif; ?>
                </div>
                <?php if ($_SESSION["userData"]["grade"] == "APPRENTICE") : ?>
                    <div class="card-body ChangeThemeToDark">
                        <div id="chartHome"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade " id="myModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content ChangeThemeToDark">
                <div class="modal-header ChangeThemeToGrey">
                    <h4 class="modal-title" id="modalLabel"><?= $this->translate('confirm deletion') ?></h4>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ChangeThemeToDark">
                    <?= $this->translate('are you sure') ?>
                </div>
                <div class="modal-footer ChangeThemeToDark">
                    <a type="button" id="delete-button-modal" class="btn btn-danger"
                       href="/S3_B1_Papers-Please/index.php?action=delete-lesson&lessonId="><?= $this->translate(
                            'delete') ?></a></div>
            </div>
        </div>
    </div>

    <!-- Modal d'action sur la reservation -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header ChangeThemeToGrey">
                    <h4 class="modal-title" id="modalLabel"><?= $this->translate('action on reservation') ?></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ChangeThemeToDark">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                            <div class=" p-2 rounded fs-5"><?= $this->translate('date') ?></div>
                            <div id="dateModal" class=" p-2 rounded fs-5"></div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                            <div class=" p-2 rounded fs-5"><?= $this->translate('monitor') ?> :</div>
                            <div id="monitorModal" class=" p-2 rounded fs-5"></div>
                        </li>
                        <?php if ($_SESSION["userData"]["grade"] != "APPRENTICE") : ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                                <div class=" p-2 rounded fs-5"><?= $this->translate('apprentice') ?> :</div>
                                <div id="apprenticeModal" class=" p-2 rounded fs-5"></div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php if (in_array($_SESSION["userData"]["grade"], ["MONITOR", "ADMIN"])) : ?>
                    <div class="modal-footer d-flex justify-content-evenly ChangeThemeToGrey">
                        <a type="button" class="btn btn-danger fw-bold fs-5"
                           href="/S3_B1_Papers-Please/index.php?action=delete-reservation&week=<?= $_GET["week"] ?>"
                           id="deleteReservation"><?= $this->translate('delete') ?></a>
                        <a type="button" class="btn btn-warning text-white fw-bold fs-5"
                           href="/S3_B1_Papers-Please/index.php?action=update-reservation"
                           id="updateReservation"><?= $this->translate('modify') ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($_SESSION["userData"]["grade"] == "MONITOR") : ?>
        <!-- Modal de création de reservation -->
        <div class="modal fade" id="createReservationModal" tabindex="-1" aria-labelledby="modalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content ChangeThemeToDark">
                    <div class="modal-header ChangeThemeToGrey">
                        <h4 class="modal-title changing-name ChangeThemeToGrey" id="modalLabel"><?= $this->translate(
                                'Create a reservation') ?></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3 ChangeThemeToDark">
                        <form action="/S3_B1_Papers-Please/index.php?action=add-reservation&week=<?= $_GET["week"] ?>"
                              method="post">

                            <input type="hidden" name="hiddenMonitorId" id="hiddenMonitorId"
                                   value="<?= $_SESSION["userData"]["IDUser"] ?>">

                            <div class="form-group my-3 ChangeThemeToDark">
                                <label for="datetime"><?= $this->translate('time slot') ?></label>
                                <input type="datetime-local" class="form-control ChangeThemeToGrey" id="datetime"
                                       name="datetime"
                                       value="2024-11-01T08:00" readonly>
                            </div>
                            <div class="form-group my-3 ChangeThemeToDark">
                                <label for="apprentice"><?= $this->translate('apprentice') ?></label>
                                <select class="form-select ChangeThemeToGrey" aria-label="Size 3 select example"
                                        name="apprentice"
                                        id="apprentice" required>
                                    <?= $listUsers ?>
                                </select>
                            </div>
                            <div class="form-group my-3 ChangeThemeToDark">
                                <label for="comment"><?= $this->translate('commentary') ?> </label>
                                <textarea class="form-control ChangeThemeToGrey" id="comment" name="comment"
                                          rows="3"></textarea>
                            </div>
                            <div class="form-group d-flex justify-content-evenly ChangeThemeToDark">
                                <button type="submit" class="btn btn-primary col-4 fw-bold"><?= $this->translate(
                                        'save') ?></button>
                                <button type="button" class="btn btn-danger col-4 fw-bold" data-bs-dismiss="modal"
                                        aria-label="Close"><?= $this->translate('cancel') ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Modal de détails de leçon -->
    <div class="modal fade" id="actionLessonModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content ChangeThemeToGrey">
                <div class="modal-header ChangeThemeToGrey">
                    <h4 class="modal-title" id="modalLabel"><?= $this->translate('action on lesson') ?></h4>
                    <button type="button" class="btn-close ChangeThemeToGrey" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body ChangeThemeToDark">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                            <div class=" p-2 rounded fs-5"><?= $this->translate('date') ?> :</div>
                            <div id="dateModalLesson" class=" p-2 rounded fs-5">test</div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                            <div class=" p-2 rounded fs-5"><?= $this->translate('monitor') ?> :</div>
                            <div id="MonitorModalLesson" class=" p-2 rounded fs-5">test</div>
                        </li>
                        <?php if ($_SESSION["userData"]["grade"] != "APPRENTICE") : ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start ChangeThemeToDark">
                                <div class=" p-2 rounded fs-5"><?= $this->translate('apprentice') ?> :</div>
                                <div id="apprenticeModalLesson" class=" p-2 rounded fs-5">test</div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class=" modal-footer d-flex justify-content-evenly">
                    <a type="button" class="btn btn-primary fw-bold" id="detailsLesson"
                       href="/S3_B1_Papers-Please/index.php?action=apprentice-window"><?= $this->translate('see in details') ?></a>
                    <?php if (in_array($_SESSION["userData"]["grade"], ["MONITOR", "ADMIN"])) : ?>
                        <a type="button" class="btn btn-warning text-white fw-bold" id="updateLesson"
                           href="/S3_B1_Papers-Please/index.php?action=lesson-window"><?= $this->translate('modify') ?></a>
                        <a type="button" class="btn btn-danger fw-bold" id="deleteLesson"
                           href="/S3_B1_Papers-Please/index.php?action=delete-lesson&week=<?= $_GET["week"] ?>"><?= $this->translate('delete') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        /**
         *
         * @returns {array} The lessons array
         */
        function getLessons() {
            return <?= json_encode($lessons) ?>;
        }

        /**
         *
         * @returns {string[]} The students array
         */
        function getStudents() {
            return <?= json_encode($users) ?>;
        }

        function getSession() {
            return <?= json_encode($_SESSION) ?>;
        }

    </script>

    <script type="module" src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script type="module" src="/S3_B1_Papers-Please/public/js/CalendarButtons.js"></script>
    <script type="module" src="/S3_B1_Papers-Please/public/js/CalendarCreateButton.js"></script>
    <script type="module" src="/S3_B1_Papers-Please/public/js/LessonButtons.js"></script>
    <script type="module" src="/S3_B1_Papers-Please/public/js/charts/PolarChartApprentice.js" ></script>
    <script type="module" src="/S3_B1_Papers-Please/Public/js//PopoverHandler.js"></script>





