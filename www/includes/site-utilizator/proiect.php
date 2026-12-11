<?php
/** The page of one of the user's projects (proiect.php?id=…); proiect.php found it with the owner check. */
?>

    <main>
        <p><a class="link" href="proiecte.php"><?= e($t['inapoi_proiecte']) ?></a></p>

        <article class="card proiect-detaliu solo">
            <h1><?= e($proiectUtilizator['titlu']) ?></h1>
            <?php if ($proiectUtilizator['scurt'] !== ''): ?>
                <p class="proiect-scurt"><?= e($proiectUtilizator['scurt']) ?></p>
            <?php endif; ?>

            <?php if ($functii = listaDinRanduri($proiectUtilizator['descriere'])): ?>
                <h2>// <?= e($t['ce_face']) ?></h2>
                <ul class="functii">
                    <?php foreach ($functii as $functie): ?>
                        <li><?= e($functie) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($tehnologii = listaDinVirgule($proiectUtilizator['tehnologii'])): ?>
                <h2>// <?= e($t['tehnologii']) ?></h2>
                <ul class="taguri">
                    <?php foreach ($tehnologii as $tehnologie): ?>
                        <li><?= e($tehnologie) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($proiectUtilizator['link'] !== '' && preg_match('#^https?://#i', $proiectUtilizator['link'])): ?>
                <a class="btn-github" href="<?= e($proiectUtilizator['link']) ?>" target="_blank" rel="noopener noreferrer"><?= e($t['utilizator_deschide_link']) ?></a>
            <?php endif; ?>
        </article>
    </main>
