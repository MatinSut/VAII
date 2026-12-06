<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<main class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h1 class="card-title text-center h4">Registrácia</h1>
                    <?php if ($message !== null) : ?>
                        <div class="text-center text-danger mb-3"><?= e($message) ?></div>
                    <?php endif; ?>
                    <form method="post" action="<?= $link->url('auth.register') ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Meno</label>
                            <input name="name" type="text" id="name" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Prihlasovacie meno</label>
                            <input name="username" type="text" id="username" class="form-control"
                                   pattern="[A-Za-z0-9_.-]{3,50}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input name="email" type="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   minlength="8" required>
                        </div>
                        <div class="mb-3">
                            <label for="passwordConfirm" class="form-label">Heslo znova</label>
                            <input name="passwordConfirm" type="password" id="passwordConfirm" class="form-control"
                                   required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">Zaregistrovať sa</button>
                        </div>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        <a href="<?= $link->url('auth.login') ?>">Už mám účet</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
