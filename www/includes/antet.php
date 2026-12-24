<?php
/**
 * Shared top of every page: <head>, the menu and the opening <body>.
 *
 * From construieste.php:
 *   $t        the texts in the page's language
 *   $adrese   this page's address in each language: ['ro' => '/cv', 'en' => '/en/cv'];
 *             null for the 404 page, which has no address of its own
 *
 * Before including it, a page sets:
 *   $pagina      which menu item is active: 'acasa', 'despre', 'proiecte', 'cv', 'contact' ('' for none)
 *   $titlu       the page name in the browser tab (optional: by default the menu title of $pagina)
 *   $descriere   the text shown by search engines (optional: by default the page's or the site's)
 *   $temaCyber   true for pages in the cyber theme (optional, default false)
 */
$temaCyber = $temaCyber ?? false;
$titlu = $titlu ?? $t['titluri'][$pagina];
$descriere = $descriere ?? $t['descrieri'][$pagina] ?? $t['descriere_site'];
$titluComplet = $pagina === 'acasa' ? NUME . ' – ' . $t['titlu_site'] : $titlu . ' – ' . NUME;

// Texts for JavaScript, embedded as JSON. The JSON_HEX_* flags turn < > & ' "
// into \u003C-style escapes, so no text can close the <script> tag early.
$texteJs = json_encode($t['js'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="<?= e(limba()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titluComplet) ?></title>
    <meta name="description" content="<?= e($descriere) ?>">
<?php if ($adrese === null): ?>
    <meta name="robots" content="noindex">
<?php else: ?>
    <link rel="canonical" href="<?= e(SITE_URL . $adrese[limba()]) ?>">
<?php foreach ($adrese as $cod => $adresa): ?>
    <link rel="alternate" hreflang="<?= e($cod) ?>" href="<?= e(SITE_URL . $adresa) ?>">
<?php endforeach; ?>
    <!-- The preview card shown when the link is shared (LinkedIn, WhatsApp...) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(NUME) ?>">
    <meta property="og:title" content="<?= e($titluComplet) ?>">
    <meta property="og:description" content="<?= e($descriere) ?>">
    <meta property="og:url" content="<?= e(SITE_URL . $adrese[limba()]) ?>">
    <meta property="og:image" content="<?= e(SITE_URL) ?>/img/profil-rotund.jpg">
    <meta property="og:locale" content="<?= limba() === 'ro' ? 'ro_RO' : 'en_GB' ?>">
    <meta name="twitter:card" content="summary">
<?php endif; ?>
    <link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/style.css">
    <script id="texte-js" type="application/json"><?= $texteJs ?></script>
    <script src="/js/tranzitii.js"></script>
</head>

<body<?= $temaCyber ? ' class="tema-cyber"' : '' ?>>
    <a class="sari" href="#continut"><?= e($t['sari']) ?></a>
    <header>
        <nav aria-label="<?= e($t['meniu_eticheta']) ?>">
            <a class="logo" href="<?= e(adresa('acasa')) ?>"><img class="avatar" src="/img/avatar.jpg" alt="" width="40" height="40">Seba<span>.</span></a>
            <div class="meniu">
                <?php foreach (array_keys(ADRESE) as $cheie): ?>
                    <a href="<?= e(adresa($cheie)) ?>"<?= $cheie === $pagina ? ' class="activ" aria-current="page"' : '' ?>><?= e($t['meniu'][$cheie]) ?></a>
                <?php endforeach; ?>

                <span class="limbi" role="group" aria-label="<?= e($t['limba_eticheta']) ?>">
                    <?php foreach ($adrese ?? ADRESE['acasa'] as $cod => $adresa): ?>
                        <a href="<?= e($adresa) ?>" hreflang="<?= e($cod) ?>" lang="<?= e($cod) ?>"<?= $cod === limba() ? ' class="activ" aria-current="true"' : '' ?>><?= e(strtoupper($cod)) ?></a>
                    <?php endforeach; ?>
                </span>

                <button class="comuta-tema" type="button" aria-label="<?= e($t['schimba_tema']) ?>"><span class="tema-ic-cyber">&gt;_</span><span class="tema-ic-mint">🌿</span></button>
            </div>
        </nav>
    </header>
