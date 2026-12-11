<?php
/**
 * A user's own About page (despre.php): photo and intro, quick facts, their About
 * sections, skill groups, the timeline from their CV, interests and the way on.
 */
$sectiuni = sectiuniUtilizator($idUtilizator, 'despre');
$competente = sectiuniUtilizator($idUtilizator, 'competenta');
// The timeline: experience and education together, as entered
$parcurs = array_merge(sectiuniUtilizator($idUtilizator, 'experienta'), sectiuniUtilizator($idUtilizator, 'educatie'));
$fapte = [];
if ($profil['locatie'] !== '') {
    $fapte[] = ['icon' => 'locatie', 'eticheta' => $t['profil_locatie'], 'valoare' => $profil['locatie']];
}
foreach (contacteUtilizator($profil) as $link) {
    $fapte[] = ['icon' => $link['cheie'], 'eticheta' => $link['nume'], 'valoare' => $link['text']];
}
?>

    <main class="despre-pagina">
        <h1 class="titlu-pagina"><?= e($t['titlu_despre']) ?></h1>

        <section class="card profil">
            <?= htmlPoza($profil, $numeSite, 'profil-poza', 160, sprintf($t['utilizator_poza_alt'], $numeSite)) ?>
            <div>
                <h2><?= e(sprintf($t['utilizator_salut_scurt'], $numeSite)) ?></h2>
                <?php if ($profil['titlu'] !== ''): ?><p><strong><?= e($profil['titlu']) ?></strong></p><?php endif; ?>
                <?php if ($profil['descriere'] !== ''): ?><p><?= nl2br(e($profil['descriere'])) ?></p><?php endif; ?>
            </div>
        </section>

        <?php if ($fapte): ?>
            <ul class="info-tiles">
                <?php foreach ($fapte as $fapt): ?>
                    <li class="card info-tile">
                        <?= iconita($fapt['icon']) ?>
                        <span class="info-eticheta"><?= e($fapt['eticheta']) ?></span>
                        <strong><?= e($fapt['valoare']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (!$sectiuni && !$competente && !$parcurs && $profil['informatii'] === ''): ?>
            <section class="card">
                <p><?= e($t['utilizator_despre_gol']) ?></p>
                <a class="btn" href="continut.php#despre"><?= e($t['utilizator_adauga_continut']) ?></a>
            </section>
        <?php endif; ?>

        <?php if ($sectiuni): ?>
            <h2 class="titlu-sectiune"><?= e($t['titlu_poveste']) ?></h2>
            <section class="grid-hobby">
                <?php foreach ($sectiuni as $s): ?>
                    <article class="card">
                        <h3><?= e($s['titlu']) ?></h3>
                        <p><?= nl2br(e($s['text'])) ?></p>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <?php if ($competente): ?>
            <h2 class="titlu-sectiune"><?= e($t['titlu_competente']) ?></h2>
            <section class="grid-hobby">
                <?php foreach ($competente as $c): ?>
                    <article class="card">
                        <h3><?= e($c['titlu']) ?></h3>
                        <ul class="taguri">
                            <?php foreach (listaDinVirgule($c['text']) as $tag): ?>
                                <li><?= e($tag) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <?php if ($parcurs): ?>
            <h2 class="titlu-sectiune"><?= e($t['titlu_parcurs']) ?></h2>
            <ol class="timeline-carduri">
                <?php foreach ($parcurs as $pas): ?>
                    <li class="card">
                        <?php if ($pas['perioada'] !== ''): ?><span class="an"><?= e($pas['perioada']) ?></span><?php endif; ?>
                        <p><strong><?= e($pas['titlu']) ?></strong><?= $pas['subtitlu'] !== '' ? ' – ' . e($pas['subtitlu']) : '' ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>

        <?php if ($profil['informatii'] !== ''): ?>
            <h2 class="titlu-sectiune"><?= e($t['titlu_hobby']) ?></h2>
            <section class="card">
                <p><?= nl2br(e($profil['informatii'])) ?></p>
            </section>
        <?php endif; ?>

        <h2 class="titlu-sectiune"><?= e($t['titlu_mai_departe']) ?></h2>
        <section class="mai-departe">
            <a class="card card-link" href="proiecte.php">
                <h3><?= e($t['titluri']['proiecte']) ?></h3>
                <p><?= e($t['utilizator_proiecte_intro']) ?></p>
                <span class="link"><?= e($t['utilizator_vezi_proiecte']) ?></span>
            </a>
            <a class="card card-link" href="harta.php">
                <h3><?= e($t['titluri']['harta']) ?></h3>
                <p><?= e($t['utilizator_harta_card']) ?></p>
                <span class="link"><?= e($t['harta_link']) ?></span>
            </a>
        </section>
    </main>
