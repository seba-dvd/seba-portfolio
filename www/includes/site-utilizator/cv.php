<?php
/** A user's own CV (cv.php): the same printable sheet as the admin's, from their profile and entries. */
$s = $t['cv_sectiuni'];
$experienta = sectiuniUtilizator($idUtilizator, 'experienta');
$educatie = sectiuniUtilizator($idUtilizator, 'educatie');
$competente = sectiuniUtilizator($idUtilizator, 'competenta');
$proiecte = proiecteUtilizator($idUtilizator);
?>

    <main>
        <div class="cv-actiuni">
            <button class="btn" type="button" id="descarca-pdf"><?= e($t['cv_pdf']) ?></button>
            <p><?= e($t['cv_pdf_nota']) ?></p>
        </div>

        <article class="cv">
            <header class="cv-antet">
                <h1><?= e($numeSite) ?></h1>
                <?php if ($profil['titlu'] !== ''): ?><p class="cv-rol"><?= e($profil['titlu']) ?></p><?php endif; ?>
                <p class="cv-contact">
                    <?= e($profil['locatie']) ?><?php foreach (contacteUtilizator($profil) as $i => $link): ?><?= $i > 0 || $profil['locatie'] !== '' ? ' ·' : '' ?>
                    <a href="<?= e($link['href']) ?>"><?= e($link['text']) ?></a><?php endforeach; ?>
                </p>
            </header>

            <?php if ($profil['descriere'] !== ''): ?>
                <section class="cv-sectiune">
                    <h2><?= e($s['profil']) ?></h2>
                    <p><?= nl2br(e($profil['descriere'])) ?></p>
                </section>
            <?php endif; ?>

            <?php foreach (['experienta' => $experienta, 'educatie' => $educatie] as $cheie => $lista): ?>
                <?php if ($lista): ?>
                    <section class="cv-sectiune">
                        <h2><?= e($s[$cheie]) ?></h2>
                        <?php foreach ($lista as $intrare): ?>
                            <div class="cv-intrare">
                                <div class="cv-rand">
                                    <h3><?= e($intrare['titlu']) ?></h3>
                                    <span class="cv-perioada"><?= e($intrare['perioada']) ?></span>
                                </div>
                                <?php if ($intrare['subtitlu'] !== ''): ?><p class="cv-sub"><?= e($intrare['subtitlu']) ?></p><?php endif; ?>
                                <?php if ($puncte = listaDinRanduri($intrare['text'])): ?>
                                    <ul>
                                        <?php foreach ($puncte as $punct): ?>
                                            <li><?= e($punct) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if ($proiecte): ?>
                <section class="cv-sectiune">
                    <h2><?= e($s['proiecte']) ?></h2>
                    <ul>
                        <?php foreach ($proiecte as $p): ?>
                            <li><strong><?= e($p['titlu']) ?></strong> <?= e($p['scurt']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>

            <?php if ($competente): ?>
                <section class="cv-sectiune">
                    <h2><?= e($s['competente']) ?></h2>
                    <dl class="cv-competente">
                        <?php foreach ($competente as $c): ?>
                            <dt><?= e($c['titlu']) ?></dt>
                            <dd><?= e(implode(', ', listaDinVirgule($c['text']))) ?></dd>
                        <?php endforeach; ?>
                    </dl>
                </section>
            <?php endif; ?>

            <?php if ($profil['informatii'] !== ''): ?>
                <section class="cv-sectiune">
                    <h2><?= e($s['interese']) ?></h2>
                    <p><?= nl2br(e($profil['informatii'])) ?></p>
                </section>
            <?php endif; ?>
        </article>
    </main>
