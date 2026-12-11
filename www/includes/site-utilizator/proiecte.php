<?php
/** A user's own Projects page (proiecte.php): one card per project, each with its own page. */
$proiecte = proiecteUtilizator($idUtilizator);
?>

    <main>
        <section class="card">
            <h1><?= e($t['titluri']['proiecte']) ?></h1>
            <p><?= e($t['utilizator_proiecte_intro']) ?></p>
        </section>

        <?php if (!$proiecte): ?>
            <section class="card">
                <p><?= e($t['utilizator_proiecte_gol']) ?></p>
                <a class="btn" href="continut.php#proiect"><?= e($t['utilizator_adauga_continut']) ?></a>
            </section>
        <?php else: ?>
            <section class="grid-proiecte">
                <?php foreach ($proiecte as $p): ?>
                    <article class="card proiect solo">
                        <h3><?= e($p['titlu']) ?></h3>
                        <?php if ($p['scurt'] !== ''): ?><p><?= e($p['scurt']) ?></p><?php endif; ?>
                        <ul class="taguri">
                            <?php foreach (listaDinVirgule($p['tehnologii']) as $tehnologie): ?>
                                <li><?= e($tehnologie) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="link detalii" href="proiect.php?id=<?= (int) $p['ID'] ?>"><?= e($t['detalii']) ?></a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
