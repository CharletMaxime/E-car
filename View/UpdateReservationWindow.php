<?php
$this->layout('template', ['title' => $this->translate('E-CAR')]);
?>

<div class="container my-5 w-50">
    <div class="card rounded shadow ChangeThemeToGrey">
        <div class="card-header ChangeThemeToGrey">
            <h3><?= $this->translate('Modify a reservation') ?></h3>
        </div>
        <div class="card-body ChangeThemeToGrey">
            <form action="/S3_B1_Papers-Please/index.php?action=update-reservation" method="post">
                <input type="hidden" name="hiddenMonitorId" id="hiddenMonitorId"
                       value="<?= htmlspecialchars($_GET['IDMonitor']) ?>">
                <input type="hidden" name="oldApprenticeId" id="oldApprenticeId"
                       value="<?= htmlspecialchars($_GET['IDApprentice']) ?>">

                <div class="form-group m-3 ChangeThemeToGrey">
                    <label for="datetime"><?= $this->translate('Date and time') ?></label>
                    <input type="datetime-local" class="form-controlChangeThemeToDark" id="datetime" name="datetime"
                           value="<?= htmlspecialchars($_GET['date'] . ' ' . $_GET['time']) ?>" readonly>
                </div>
                <div class="form-group m-3 ChangeThemeToGrey">
                    <label for="apprentice"><?= $this->translate('Apprentice') ?></label>
                    <select class="form-select ChangeThemeToDark" aria-label="Size 3 select example" name="eleve" id="eleve">
                        <?= $listUsers ?>
                    </select>
                </div>
                <div class="form-group m-3 ChangeThemeToGrey">
                    <label for="commentaire"><?= $this->translate('Comment') ?></label>
                    <textarea class="form-control ChangeThemeToDark" id="commentaire" name="commentaire" rows="3"><?= htmlspecialchars(
                            $_GET['commentaire']) ?></textarea>
                </div>
                <div class="d-flex justify-content-evenly">
                    <button type="submit" class="btn btn-primary m-2 fw-bold fs-5 p-2"><?= $this->translate('Save') ?></button>
                    <a href="/S3_B1_Papers-Please/index.php?action=home" class="btn btn-danger m-2 fw-bold fs-5 p-2"><?= $this->translate('Cancel') ?></a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="/S3_B1_Papers-Please/public/js/ManageApprenticeSelect.js"></script>
