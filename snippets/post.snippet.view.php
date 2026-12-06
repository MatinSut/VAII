<?php

/** @var \App\Models\Cat $cat */
/** @var \Framework\Support\LinkGenerator $link */
/** @var bool $catCardReverse */
/** @var bool $showCatImage */
/** @var bool $showManagementActions */
/** @var bool $showAdoptionLink */
/** @var bool $showCatExperiences */
/** @var array<int, \App\Models\Experience[]> $experiencesByCat */
/** @var \Framework\Auth\AppUser $user */
?>
<article class="cat-card<?= $showAdoptionLink ? ' adoption-card' : '' ?><?= $catCardReverse ? ' cat-card-reverse' : '' ?><?= !$showCatImage || $cat->image === null || $cat->image === '' ? ' cat-card-no-image' : '' ?>"
    <?= $showAdoptionLink ? 'data-cat-id="' . e($cat->id) . '" data-age-months="' . e((string)((int)$cat->age * ($cat->ageUnit === 'roky' ? 12 : 1))) . '" data-adoption-status="' . e($cat->adoptionStatus) . '"' : '' ?>>
    <div class="cat-profile">
        <?php if ($showCatImage && $cat->image !== null && $cat->image !== ''): ?>
            <img class="cat-image" src="<?= $link->asset($cat->image) ?>" alt="Fotografia mačky <?= e($cat->name) ?>">
        <?php endif; ?>
        <div class="cat-info">
            <h2><?= e($cat->name) ?></h2>
            <?php if ($showAdoptionLink): ?>
                <button class="cat-favorite-button" type="button" id="cat-favorite-<?= e($cat->id) ?>"
                        data-cat-id="<?= e($cat->id) ?>">Pridať medzi obľúbené</button>
            <?php endif; ?>
            <?php if ($showManagementActions): ?>
                <div class="cat-actions">
                    <a class="cat-edit-link" href="<?= $link->url('cat.edit', ['id' => $cat->id]) ?>">Upraviť</a>
                    <form method="post" action="<?= $link->url('cat.delete') ?>">
                        <input type="hidden" name="id" value="<?= e($cat->id) ?>">
                        <button class="cat-delete-button" type="submit">Odstrániť</button>
                    </form>
                </div>
            <?php endif; ?>
            <p><strong>Vek:</strong> <?= e($cat->age) ?> <?= e($cat->ageUnit) ?></p>
            <p><strong>Povaha:</strong> <?= e($cat->personality) ?></p>
            <p><?= nl2br(e($cat->description)) ?></p>
            <?php if ($showManagementActions || !$showAdoptionLink || $cat->adoptionStatus !== 'Dostupná'): ?>
                <p><strong>Stav adopcie:</strong> <?= e($cat->adoptionStatus) ?></p>
            <?php endif; ?>
            <?php if ($showAdoptionLink && $cat->adoptionStatus === 'Dostupná'): ?>
                <a class="adopt-link" href="<?= $link->url('home.index') ?>#contact">Adoptuj si ma</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($showCatExperiences): ?>
        <section class="cat-experiences" aria-label="Komentáre k mačke <?= e($cat->name) ?>">
            <h3>Komentáre</h3>
            <div class="cat-comments">
                <div class="cat-comment-list">
                    <?php foreach ($experiencesByCat[$cat->id] as $experience): ?>
                        <article class="experience-entry">
                            <p><?= nl2br(e($experience->comment)) ?></p>
                            <?php if ($user->hasRole('admin')): ?>
                                <form class="experience-actions" method="post" action="<?= $link->url('experience.delete') ?>">
                                    <input type="hidden" name="id" value="<?= e($experience->id) ?>">
                                    <button class="experience-delete-button" type="submit">Odstrániť</button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($user->hasRole('user', 'admin')): ?>
                    <form method="post" action="<?= $link->url('experience.create') ?>">
                        <h4>Pridať komentár</h4>
                        <input type="hidden" name="catId" value="<?= e($cat->id) ?>">
                        <p><label for="comment-<?= e($cat->id) ?>">Komentár</label><br>
                            <textarea id="comment-<?= e($cat->id) ?>" name="comment" rows="3" required></textarea></p>
                        <button class="experience-add-button" type="submit">Pridať komentár</button>
                    </form>
                <?php else: ?>
                    <p><a href="<?= $link->url('auth.login') ?>">Na pridanie komentára sa prihláste.</a></p>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</article>
