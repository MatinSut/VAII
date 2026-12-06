<?php

/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
$homeUrl = $link->url('home.index');
$currentAction = $_GET['a'] ?? '';
$currentController = $_GET['c'] ?? '';
$isHomePage = $currentAction === '' || $currentAction === 'index';
$description = $currentAction === 'adoption'
    ? 'Zoznámte sa s mačkami z Mačkafé, ktoré hľadajú nový domov.'
    : 'Mačkafé – vychutnajte si kávu v milej mačacej spoločnosti.';
$stylePath = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
    . 'css' . DIRECTORY_SEPARATOR . 'styl.css';
$scriptPath = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
    . 'js' . DIRECTORY_SEPARATOR . 'script.js';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $description ?>">
    <title>Mačkafé</title>
    <link rel="stylesheet" href="<?= $link->asset('css/styl.css') ?>?v=<?= filemtime($stylePath) ?>">
    <script src="<?= $link->asset('js/script.js') ?>?v=<?= filemtime($scriptPath) ?>" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="<?= $homeUrl ?>">Mačkafé</a>
        <nav aria-label="Hlavná navigácia">
            <ul>
                <li><a href="<?= $homeUrl ?>"
                    <?= $isHomePage ? 'aria-current="page"' : '' ?>>Domov</a></li>
                <li><a href="<?= $homeUrl ?>#about">O kaviarni</a></li>
                <li><a href="<?= $homeUrl ?>#gallery">Galéria</a></li>
                <li><a href="<?= $link->url('home.adoption') ?>"
                    <?= $currentAction === 'adoption' ? 'aria-current="page"' : '' ?>>Adopcie</a></li>
                <?php if ($user->hasRole('admin')) : ?>
                    <li><a href="<?= $link->url('cat.index') ?>"
                        <?= $currentController === 'cat' ? 'aria-current="page"' : '' ?>>Správa mačiek</a></li>
                <?php endif; ?>
                <li><a href="<?= $homeUrl ?>#contact">Kontakt</a></li>
                <?php if ($user->isLoggedIn()) : ?>
                    <li><span><?= e($user->getName() ?? '') ?></span></li>
                    <li><a class="nav-button" href="<?= $link->url('auth.logout') ?>">Odhlásiť</a></li>
                <?php else : ?>
                    <li><a href="<?= $link->url('auth.login') ?>">Prihlásiť</a></li>
                    <li><a class="nav-button" href="<?= $link->url('auth.register') ?>">Registrácia</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<?= $contentHTML ?>
<footer class="site-footer" id="contact">
    <div class="container footer-content">
        <a class="footer-brand" href="<?= $homeUrl ?>">Mačkafé</a>
        <div class="opening-hours">
            <strong>Otváracie hodiny:</strong>
            <p>Pon – Pia: 8:00 – 20:00</p>
            <p>So – Ne: 9:00 – 19:00</p>
        </div>
    </div>
</footer>
</body>
</html>
