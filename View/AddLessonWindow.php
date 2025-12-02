<?php

    $this -> layout('template', ['title' => 'E-CAR']);

?>
<div class="container-fluid">
    <div class="m-5 card rounded shadow">
        <div class="card-header">
            <h1><?=$this->translate('add a lesson')?></h1>
        </div>
        <div class="card-body">
            <form action="/S3_B1_Papers-Please/index.php?action=add-lesson" method="post">
                <div class="m-3 row">
                    <label for="date" class="form-label"><?=$this->translate('pick a date')?></label>
                    <input type="datetime-local" class="form-control" name="date" id="date"
                           value="<?= htmlspecialchars($datetime) ?>">
                </div>
                <div class="m-3 row">
                    <label for="eleve" class="form-label"><?=$this->translate('choose a student')?></label>
                    <select class="form-select" aria-label="Size 3 select example" name="eleve" id="eleve">
                        <?= $listUsers ?>
                    </select>
                </div>
                <div class="m-3 row justify-content-center">
                    <button type="submit" class="btn col-3 btn-primary"><?=$this->translate('add')?></button>
                </div>
            </form>
        </div>
    </div>
</div>