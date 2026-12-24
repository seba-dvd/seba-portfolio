<?php
$pagina = 'acasa';
$scripturi = ['/js/acasa.js'];       // the typewriter effect on the greeting
require __DIR__ . '/includes/antet.php';
?>

    <main id="continut" tabindex="-1" class="acasa">
        <!-- A short greeting next to my photo, then the ways forward: the CV, the contact page, the story -->
        <section class="salut">
        <div>
        <h1 class="scris">
            <span class="vizual-ascuns"><?= e($t['hero_titlu']) ?></span>
            <span class="scris-text" aria-hidden="true"><?= e($t['hero_titlu']) ?></span><span class="cursor" aria-hidden="true"></span>
        </h1>

        <p><?= e($t['hero_text_inainte']) ?> <strong><?= e($t['hero_accent']) ?></strong>.</p>
        <p><?= e($t['acasa_despre']) ?></p>
        <p><strong><?= e($t['acasa_disponibil']) ?></strong></p>

        <div class="butoane">
            <a class="btn" href="<?= e(adresa('cv')) ?>"><?= e($t['acasa_cv']) ?></a>
            <a class="btn btn-contur" href="<?= e(adresa('contact')) ?>"><?= e($t['acasa_contact']) ?></a>
        </div>

        <a class="link-parcurs" href="<?= e(adresa('despre')) ?>"><?= e($t['acasa_link']) ?> <span aria-hidden="true">→</span></a>

        <?= htmlSociale($t['social_eticheta']) ?>
        </div>
        <img class="salut-poza" src="/img/portret.jpg" alt="<?= e($t['poza_alt']) ?>" width="560" height="560">
        </section>

        <!-- What I'm working on now: the thesis (the same texts as on the About page) -->
        <a class="card card-link acum acum-acasa" href="<?= e(adresa('proiecte')) ?>/rpi-pentest">
            <div>
                <p class="acum-eticheta"><?= e($t['acum_eticheta']) ?></p>
                <h2><?= e($t['acum_titlu']) ?></h2>
                <p><?= e($t['acum_text']) ?></p>
            </div>
            <ul class="taguri">
                <?php foreach ($t['acum_taguri'] as $tag): ?>
                    <li><?= e($tag) ?></li>
                <?php endforeach; ?>
            </ul>
        </a>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
