<?php
/**
 * The page of one project. construieste.php runs it once for each project
 * and language, with the project's data (includes/proiecte-date.php) in $proiect.
 */
$pagina = 'proiecte';
$titlu = tr($proiect['titlu']);
$descriere = tr($proiect['scurt']);
$temaCyber = true;
require __DIR__ . '/includes/antet.php';
?>

    <main id="continut" tabindex="-1">
        <p><a class="link" href="<?= e(adresa('proiecte')) ?>"><?= e($t['inapoi_proiecte']) ?></a></p>

        <article class="card proiect-detaliu <?= e($proiect['tip']) ?>">
            <div class="proiect-cap">
                <span class="icon"><?= e($proiect['icon']) ?></span>
                <span class="eticheta"><?= e(tr($proiect['eticheta'])) ?></span>
            </div>

            <h1><?= e(tr($proiect['titlu'])) ?></h1>
            <p class="proiect-scurt"><?= e(tr($proiect['scurt'])) ?></p>

            <?php if ($proiect['rol'] !== null): ?>
                <p class="rol"><span><?= e($t['rolul_meu']) ?></span> <?= e(tr($proiect['rol'])) ?></p>
            <?php endif; ?>

            <h2>// <?= e($t['ce_face']) ?></h2>
            <ul class="functii">
                <?php foreach (tr($proiect['functii']) as $functie): ?>
                    <li><?= e($functie) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>// <?= e($t['tehnologii']) ?></h2>
            <ul class="taguri">
                <?php foreach ($proiect['tehnologii'] as $tehnologie): ?>
                    <li><?= e($tehnologie) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>// <?= e($t['cod_sursa']) ?></h2>
            <?php if ($proiect['repo'] === null): ?>
                <p class="nota"><?= e($t['cod_nepublicat']) ?></p>
            <?php elseif ($proiect['privat']): ?>
                <p class="nota"><?= e($t['cod_privat']) ?></p>
            <?php else: ?>
                <a class="btn-github" href="https://github.com/<?= e($proiect['repo']) ?>" target="_blank" rel="noopener noreferrer"><?= e($t['deschide_github']) ?></a>
            <?php endif; ?>
        </article>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
