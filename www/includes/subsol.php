<?php
/**
 * Shared bottom of every page: the footer, the page's own scripts, </body> and </html>.
 * A page may set $scripturi before including it: a list of local files ('/js/....js').
 */
?>
    <footer class="subsol">
        <div class="subsol-sus">
            <div class="subsol-nume">
                <a class="logo" href="<?= e(adresa('acasa')) ?>">Seba<span>.</span></a>
                <p><?= e($t['subsol_tagline']) ?></p>
            </div>

            <nav class="subsol-meniu" aria-label="<?= e($t['subsol_meniu']) ?>">
                <?php foreach (array_keys(ADRESE) as $cheie): ?>
                    <a href="<?= e(adresa($cheie)) ?>"><?= e($t['meniu'][$cheie]) ?></a>
                <?php endforeach; ?>
            </nav>

            <?= htmlSociale($t['social_eticheta'], 'social social-mic') ?>
        </div>

        <div class="subsol-jos">
            <p>&copy; <?= date('Y') ?> <?= e(NUME) ?></p>
            <p><?= e($t['locatie']) ?></p>
        </div>
    </footer>
<?php foreach ($scripturi ?? [] as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
