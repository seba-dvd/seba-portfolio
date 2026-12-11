<?php
$pagina = 'contact';
$paginaUtilizator = true;                         // an ordinary account sees its own version
require_once __DIR__ . '/includes/poarta.php';    // login first on a private site; sets $siteUtilizator
if ($siteUtilizator) {
    require __DIR__ . '/includes/antet.php';
    require __DIR__ . '/includes/site-utilizator/contact.php';
    require __DIR__ . '/includes/subsol.php';
    exit;
}
require __DIR__ . '/includes/antet.php';
?>

    <main>
        <section class="card contact-intro">
            <h1><?= e($t['titluri']['contact']) ?></h1>
            <p><?= e($t['contact_text']) ?></p>
        </section>

        <section class="grid-hobby">
            <!-- The links come from includes/contacte.php (an empty one is not shown) -->
            <?php foreach (linkuriContact() as $link): ?>
                <a class="card contact-card" href="<?= e($link['href']) ?>"<?= $link['extern'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <span class="icon-cerc"><?= iconita($link['cheie']) ?></span>
                    <h2><?= e($link['nume']) ?></h2>
                    <p><?= e($link['text']) ?></p>
                </a>
            <?php endforeach; ?>

            <div class="card contact-card">
                <span class="icon-cerc"><?= iconita('locatie') ?></span>
                <h2><?= e($t['contact_locatie']) ?></h2>
                <p><?= e($t['locatie']) ?></p>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
