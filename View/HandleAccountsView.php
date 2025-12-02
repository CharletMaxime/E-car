<?php
    $this->layout('template', ['title' => 'E-CAR']);
?>
<link rel="stylesheet" href="/S3_B1_Papers-Please/public/css/HandleAccountsPage.css">

<div class="container-fluid p-5" style="min-height: 555px" id="container">
    <h1 class="text-center"><?= $this->translate('account management') ?></h1>
    <div class="row d-flex justify-content-evenly">
        <div class="card col-8 shadow m-3 ChangeThemeToGrey">
            <div class="card-header p-1 row fw-bold fs-4">
                <h1 class="col-7" id="title"><?= $this->translate('choose an action') ?></h1>
                <div class="col-5 d-flex justify-content-end">
                    <button type="button" class="material-symbols-outlined btn fs-1" data-bs-toggle="modal"
                            data-bs-target="#selectUserModal" id="editButton">edit
                    </button>
                    <button class="material-symbols-outlined btn fs-1" id="addButton">add</button>
                    <button class="material-symbols-outlined btn fs-1" id="deleteButton" data-bs-toggle="modal"
                            data-bs-target="#selectUserModal">delete
                    </button>
                    <button class="material-symbols-outlined btn fs-1" id="logButton" data-bs-toggle="modal"
                            data-bs-target="#selectUserModal">login
                    </button>
                </div>
            </div>
            <div class="card-body ChangeThemeToGrey" id="form" style="display: none;">
                <form action="/S3_B1_Papers-Please/index.php?action=handle-accounts" id="form" method="post">
                    <input type="hidden" id="actionType" name="actionType" value="">
                    <input type="hidden" id="IDUser" name="IDUser" value="">
                    <div class="mb-3">
                        <label for="firstname" class="form-label"><?= $this->translate('firstname') ?></label>
                        <input type="text" class="form-control ChangeThemeToDark" id="firstname" name="firstname"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="lastname" class="form-label"><?= $this->translate('lastname') ?></label>
                        <input type="text" class="form-control ChangeThemeToDark" id="lastname" name="lastname"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label"><?= $this->translate('username') ?></label>
                        <input type="text" class="form-control ChangeThemeToDark" id="username" name="username"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label"><?= $this->translate('password') ?></label>
                        <input type="password" class="form-control ChangeThemeToDark" id="password" name="password"
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label"><?= $this->translate('grade') ?></label>
                        <select class="form-select ChangeThemeToDark" id="role" name="role" required>
                            <option value="monitor"><?= $this->translate('monitor') ?></option>
                            <option value="apprentice"><?= $this->translate('apprentice') ?></option>
                            <option value="admin"><?= $this->translate('administrator') ?></option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success"><?= $this->translate('validate') ?></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="selectUserModal" tabindex="-1" aria-labelledby="modalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header ChangeThemeToGrey">
                        <h4 class="modal-title changing-name" id="modalLabel"><?= $this->translate(
                                'select a user') ?></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3 ChangeThemeToDark">
                        <form id="selectUserForm">
                            <div class="form-group my-3">
                                <label for="apprentice"><?= $this->translate('users') ?></label>
                                <select class="form-select ChangeThemeToDark" aria-label="Size 3 select example"
                                        name="apprentice"
                                        id="apprentice" required>
                                <?= $userOptions ?>
                            </select>
                            </div>
                            <div class="form-group d-flex justify-content-evenly ChangeThemeToDark">
                                <button type="submit" class="btn btn-primary col-4 fw-bold"><?= $this->translate(
                                        'select') ?></button>
                                <button type="button" class="btn btn-danger col-4 fw-bold" data-bs-dismiss="modal"
                                        aria-label="Close"><?= $this->translate('cancel') ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function getUsers() {
                return <?= json_encode($users) ?>;
            }

            function getLogins() {
                return <?= json_encode($login) ?>;
            }
        </script>
        <script type="module" src="/S3_B1_Papers-Please/public/js/HandleChoiceAccountPage.js"></script>

    </div>
</div>