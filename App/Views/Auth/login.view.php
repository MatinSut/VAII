<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h1 class="card-title text-center h4">Prihlásenie</h1>
                    <div class="text-center text-danger mb-3">
                        <?= e($message ?? null) ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url("auth.login") ?>">
                        <div class="form-label-group mb-3">
                            <label for="username" class="form-label">Prihlasovacie meno</label>
                            <input name="username" type="text" id="username" class="form-control" placeholder="Prihlasovacie meno"
                                   required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   placeholder="Heslo" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit" name="submit">Prihlásiť
                            </button>
                        </div>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        <a href="<?= $link->url('auth.register') ?>">Vytvoriť nový účet</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
