<?php
    $this -> layout('template', ['title' => $this -> translate('E-CAR')]);
?>

<div class="container">
    <?php if ($_SESSION['userData']['grade'] == 'MONITOR') : ?>
        <div class="row my-5 p-2 ChangeThemeToGrey">
            <div class="card shadow rounded px-0">
                <h2 class="card-header ChangeThemeToGrey"><?= $this -> translate(
                        'Overview of your students\' progress') ?></h2>
                <div class="card-body ChangeThemeToDark" id="barChart"></div>
            </div>
        </div>
        <div class="row my-2 p-2">
            <div class="card shadow rounded px-0">
                <div class="card-header ChangeThemeToGrey">
                    <h2><?= $this -> translate('Most frequently used words') ?></h2>
                </div>
                <div class="card-body ChangeThemeToGrey" id="cloudChart"></div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($_SESSION['userData']['grade'] == 'APPRENTICE') : ?>
        <div class="row my-5 p-2">
            <div class="card shadow rounded px-0">
                <div class="card-header pb-0 ChangeThemeToGrey">
                    <h2><?= $this -> translate('Your progress') ?></h2>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active ChangeThemeToGrey" id="home-tab" data-bs-toggle="tab"
                                    data-bs-target="#line-chart-1"
                                    type="button" role="tab" aria-controls="line-chart-1" aria-selected="true">
                                <?= $this -> translate('Know and master your vehicle') ?>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link ChangeThemeToGrey" id="profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#line-chart-2"
                                    type="button" role="tab" aria-controls="line-chart-2" aria-selected="false">
                                <?= $this -> translate('Understand the road') ?>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link ChangeThemeToGrey" id="contact-tab" data-bs-toggle="tab"
                                    data-bs-target="#line-chart-3"
                                    type="button" role="tab" aria-controls="line-chart-3" aria-selected="false">
                                <?= $this -> translate('Share the road with others') ?>
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content card-body ChangeThemeToGrey" id="myTabContent">
                    <div class="tab-pane fade show active" id="line-chart-1" role="tabpanel" aria-labelledby="home-tab">
                        <div id="lineChart1"></div>
                    </div>
                    <div class="tab-pane fade" id="line-chart-2" role="tabpanel" aria-labelledby="profile-tab">
                        <div id="lineChart2"></div>
                    </div>
                    <div class="tab-pane fade" id="line-chart-3" role="tabpanel" aria-labelledby="contact-tab">
                        <div id="lineChart3"></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row my-5 p-2 justify-content-evenly">
        <div class="card shadow rounded px-0 col-xxl-5 col-12">
            <div class="card-header pb-0 ChangeThemeToGrey">
                <div class="row m-0 p-0">
                    <div class="col-10">
                        <h2><?= $this -> translate('Skill radar') ?></h2>
                    </div>
                    <div class="col-2 d-flex align-items-center ChangeThemeToGrey">
                        <!-- Bouton pour afficher le popover -->
                        <button class="btn fs-1 material-symbols-outlined ChangeThemeToGrey"
                                id="helpPopover"
                                data-bs-toggle="popover"
                                data-bs-placement="left"
                                data-bs-trigger="hover focus"
                                title="<?= $this -> translate('Skills') ?>">
                            help
                        </button>

                        <!-- Contenu HTML du popover -->
                        <div id="popoverContent" class="d-none">
                            <ul class="list-group list-group-flush ChangeThemeToGrey">
                                <li class="list-group-item"><strong>C1</strong> : <?= $this -> translate(
                                        'Know how to install and ensure safety onboard') ?></li>
                                <li class="list-group-item"><strong>C2</strong> : <?= $this -> translate(
                                        'Perform vehicle checks') ?></li>
                                <li class="list-group-item"><strong>C3</strong> : <?= $this -> translate(
                                        'Know and use commands') ?></li>
                                <li class="list-group-item"><strong>C4</strong> : <?= $this -> translate(
                                        'Gather information') ?></li>
                                <li class="list-group-item"><strong>C5</strong> : <?= $this -> translate(
                                        'Adapt speed to circumstances') ?></li>
                                <li class="list-group-item"><strong>C6</strong>
                                    : <?= $this -> translate('Apply regulations') ?></li>
                                <li class="list-group-item"><strong>C7</strong> : <?= $this -> translate(
                                        'Communicate with other road users') ?></li>
                                <li class="list-group-item"><strong>C8</strong> : <?= $this -> translate(
                                        'Share the road') ?></li>
                                <li class="list-group-item"><strong>C9</strong> : <?= $this -> translate(
                                        'Maintain safety distances') ?></li>
                            </ul>
                        </div>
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
        <div class="card shadow ChangeThemeToGrey rounded px-0 col-xxl-5 col-12">
            <div class="card-header pb-0 ChangeThemeToGrey">
                <h2><?= $this -> translate('Some other statistics') ?></h2>
                <?php if ($_SESSION["userData"]["grade"] == "MONITOR") : ?>
                    <?= $navTabs2 ?>
                <?php endif; ?>
                <?php if ($_SESSION["userData"]["grade"] == "APPRENTICE") : ?>
                <?= $navTabs2 ?>
            </div>
            <?php endif; ?>
        </div>

    </div>
    <script type="module" src="/S3_B1_Papers-Please/Public/js//PopoverHandler.js"></script>
    <script src="/S3_B1_Papers-Please/Public/js/charts/OtherInformations.js" type="module"></script>
    <script>console.log('Coucou 3');</script>
    <script src="/S3_B1_Papers-Please/Public/js/charts/PolarChartApprentice.js" type="module"></script>
    <script>console.log('Coucou 4');</script>


    <?php if ($_SESSION['userData']['grade'] == 'MONITOR') : ?>
        <script src="/S3_B1_Papers-Please/Public/js/charts/CloudChartMonitor.js" type="module"></script>
        <script src="/S3_B1_Papers-Please/Public/js/charts/BarChartMonitor.js" type="module"></script>
    <?php endif; ?>

    <?php if ($_SESSION['userData']['grade'] == 'APPRENTICE') : ?>
        <script src="/S3_B1_Papers-Please/Public/js/charts/LineChartApprentice.js" type="module"></script>
    <?php endif; ?>

    <script type="module" src="/S3_B1_Papers-Please/Public/js//PopoverHandler.js"></script>
    <script src="/S3_B1_Papers-Please/Public/js/charts/OtherInformations.js" type="module"></script>
    <script src="/S3_B1_Papers-Please/Public/js/charts/PolarChartApprentice.js" type="module"></script>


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

    </script>
