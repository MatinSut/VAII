<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Cat[] $cats */
/** @var array<int, \App\Models\Experience[]> $experiencesByCat */
/** @var \Framework\Auth\AppUser $user */
?>
<main class="container adoption-list">
    <h1 class="page-title">Adopcia</h1>
    <p class="adoption-intro">
        Každá mačka si zaslúži bezpečný a láskavý domov.
        Zoznámte sa s našimi mačacími kamarátmi.
    </p>
    <?php if ($cats === []) : ?>
        <p>Zatiaľ tu nie sú zverejnené žiadne mačky.</p>
    <?php else : ?>
        <section class="cat-finder" id="cat-finder" hidden aria-labelledby="cat-finder-title">
            <h2 id="cat-finder-title">Nájdite mačku pre seba</h2>
            <div class="cat-finder-fields">
                <p>
                    <label for="cat-search">Meno</label><br>
                    <input id="cat-search" type="search"
                           placeholder="Meno">
                </p>
                <p>
                    <label for="cat-status-filter">Stav adopcie</label><br>
                    <select id="cat-status-filter">
                        <option value="">Všetky stavy</option>
                        <option value="Dostupná">Dostupná</option>
                        <option value="Rezervovaná">Rezervovaná</option>
                        <option value="Adoptovaná">Adoptovaná</option>
                    </select>
                </p>
                <p>
                    <label for="cat-age-filter">Vek</label><br>
                    <select id="cat-age-filter">
                        <option value="">Všetky vekové kategórie</option>
                        <option value="kitten">Mačiatko (do 12 mesiacov)</option>
                        <option value="adult">Dospelá mačka (13 mesiacov – 7 rokov)</option>
                        <option value="senior">Senior (nad 7 rokov)</option>
                    </select>
                </p>
            </div>
            <div class="cat-finder-actions">
                <button id="cat-favorites-filter" type="button">Zobraziť obľúbené</button>
                <button id="cat-reset-filter" type="button">Vymazať filtre</button>
            </div>
        </section>
        <div class="adoption-results" data-adoption-results>
    <?php endif; ?>

    <?php foreach ($cats as $index => $cat) : ?>
        <?php
        $catCardReverse = $index % 2 === 1;
        $showCatImage = true;
        $showManagementActions = $user->hasRole('admin');
        $showAdoptionLink = true;
        $showCatExperiences = true;
        require dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'snippets' . DIRECTORY_SEPARATOR . 'post.snippet.view.php';
        ?>
    <?php endforeach; ?>
    <?php if ($cats !== []) : ?>
            <p class="cat-finder-empty" id="cat-finder-empty" hidden>
                Nenašli sa žiadne mačky podľa zadaných kritérií.
            </p>
        </div>
    <?php endif; ?>
</main>
