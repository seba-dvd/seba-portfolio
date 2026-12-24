<?php
// Vercel shows this page (404.html) for any address that does not exist, in either
// language, so it is in Romanian with one line in English.
$pagina = '';
$titlu = $t['titluri']['404'];
$temaCyber = true;
require __DIR__ . '/includes/antet.php';
?>

    <main id="continut" tabindex="-1">
        <section class="terminal">
            <div class="terminal-bara">
                <span class="buton rosu"></span>
                <span class="buton galben"></span>
                <span class="buton verde"></span>
                <span class="terminal-titlu">seba@portfolio: ~</span>
            </div>
            <div class="terminal-corp">
                <p><span class="prompt">$</span> <?= e($t['e404_comanda']) ?></p>
                <h1><?= e($t['e404_titlu']) ?></h1>
                <p><?= e($t['e404_text']) ?></p>
                <p lang="en">The address is wrong or the page has moved. <a class="link" href="/en">English home page</a></p>
                <p><span class="prompt">$</span> cd <a class="link" href="<?= e(adresa('acasa')) ?>"><?= e($t['e404_acasa']) ?></a></p>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
