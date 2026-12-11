<?php
/** A user's own Contact page (contact.php): their links and location, from profil.php. */
$linkuri = contacteUtilizator($profil);
?>

    <main>
        <section class="card contact-intro">
            <h1><?= e($t['titluri']['contact']) ?></h1>
            <p><?= e($linkuri || $profil['locatie'] !== '' ? $t['utilizator_contact_text'] : $t['utilizator_contact_gol']) ?></p>
            <?php if (!$linkuri && $profil['locatie'] === ''): ?>
                <a class="btn" href="profil.php"><?= e($t['utilizator_editeaza']) ?></a>
            <?php endif; ?>
        </section>

        <section class="grid-hobby">
            <?php foreach ($linkuri as $link): ?>
                <a class="card contact-card" href="<?= e($link['href']) ?>"<?= $link['extern'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <span class="icon-cerc"><?= iconita($link['cheie']) ?></span>
                    <h2><?= e($link['nume']) ?></h2>
                    <p><?= e($link['text']) ?></p>
                </a>
            <?php endforeach; ?>
            <?php if ($profil['locatie'] !== ''): ?>
                <div class="card contact-card">
                    <span class="icon-cerc"><?= iconita('locatie') ?></span>
                    <h2><?= e($t['contact_locatie']) ?></h2>
                    <p><?= e($profil['locatie']) ?></p>
                </div>
            <?php endif; ?>
        </section>
    </main>
