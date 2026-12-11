<?php
/**
 * Shared top of every page: <head>, the menu and the opening <body>.
 *
 * Before including it, a page sets:
 *   $pagina      which menu item is active: 'acasa', 'despre', 'proiecte', 'cv', 'contact', 'harta' ('' for none)
 *   $titlu       the page name in the browser tab (optional: by default the menu title of $pagina)
 *   $cheieTitlu  a key of $t['titluri'] to use instead (optional, e.g. '404')
 *   $temaCyber   true for pages in the cyber theme (optional, default false)
 *   $stiluri     extra stylesheets from a CDN (optional): [['href' => ..., 'integrity' => ...]]
 *   $paginaDeschisa / $paginaUtilizator   for the gate (includes/poarta.php)
 *
 * An ordinary account (not an admin) sees its own site: its own menu, name,
 * colour, theme, font and corners, from its profile (profil.php).
 */
require_once __DIR__ . '/functii.php';
require_once __DIR__ . '/limba.php';
require_once __DIR__ . '/contacte.php';
require_once __DIR__ . '/poarta.php';             // login first on a private site; sets $utilizator, $profil
require_once __DIR__ . '/poze.php';               // htmlPoza(): the user's photo in the logo

$temaCyber = $temaCyber ?? false;
$titlu = $titlu ?? ($t['titluri'][$cheieTitlu ?? $pagina] ?? '');

// Whose site this is: the admin's portfolio, or the logged-in user's own site
$numeSite = $siteUtilizator ? ($profil['nume_afisat'] !== '' ? $profil['nume_afisat'] : $utilizator) : 'David Sebastian Pilat';

// Menu items: key => file. The labels come from the dictionary.
if ($siteUtilizator) {
    // The same pages as the admin's portfolio, with the user's own content, plus the two editors
    $meniu = [
        'acasa'    => 'index.php',
        'despre'   => 'despre.php',
        'proiecte' => 'proiecte.php',
        'cv'       => 'cv.php',
        'contact'  => 'contact.php',
        'harta'    => 'harta.php',
        'continut' => 'continut.php',
        'profil'   => 'profil.php',
    ];
} else {
    $meniu = [
        'acasa'    => 'index.php',
        'despre'   => 'despre.php',
        'proiecte' => 'proiecte.php',
        'cv'       => 'cv.php',
        'contact'  => 'contact.php',
        'harta'    => 'harta.php',      // logged-out visitors are sent to login.php
    ];
    if (esteAdmin($utilizator)) {
        $meniu['admin'] = 'admin.php';
    }
}

// The body classes: the page's theme, or the user's own design
$claseBody = [];
$claseHtml = [];
if ($siteUtilizator) {
    // mint is the default look (no class); cyber keeps its old class, the theme button toggles it
    if ($profil['tema'] !== 'mint') { $claseBody[] = 'tema-' . $profil['tema']; }
    // Always both classes: they also override what the cyber theme would set (mono font, sharp corners)
    $claseBody[] = 'font-' . $profil['font'];
    $claseBody[] = 'colturi-' . $profil['colturi'];
    if ($profil['fundal'] !== 'grila') { $claseBody[] = 'fundal-' . $profil['fundal']; }
    if ($profil['culoare_fundal'] !== null) { $claseBody[] = 'culori-proprii'; }   // page and box colours from tema.php
    // On <html>: the rem sizes follow it too, so the whole page grows
    if ($profil['text'] !== 'normal') { $claseHtml[] = 'text-' . $profil['text']; }
    $claseBody[] = 'accent-propriu';                // the colour comes from tema.php
} elseif ($temaCyber) {
    $claseBody[] = 'tema-cyber';
}

// Texts for JavaScript, embedded as JSON. The JSON_HEX_* flags turn < > & ' "
// into <-style escapes, so no text can close the <script> tag early.
$texteJs = json_encode($t['js'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="<?= e(LIMBA) ?>"<?= $claseHtml ? ' class="' . e(implode(' ', $claseHtml)) . '"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($t['descriere_site']) ?>">
    <title><?= e($titlu) ?> – <?= e($numeSite) ?></title>
<?php foreach ($stiluri ?? [] as $stil): ?>
    <link rel="stylesheet" href="<?= e($stil['href']) ?>" integrity="<?= e($stil['integrity']) ?>" crossorigin="anonymous">
<?php endforeach; ?>
    <link rel="icon" href="img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/style.css">
<?php if ($siteUtilizator): ?>
    <link rel="stylesheet" href="tema.php?v=<?= e(substr(md5(implode('|', [$profil['culoare'], $profil['culoare2'], $profil['culoare_fundal'], $profil['culoare_card'], $profil['actualizat']])), 0, 8)) ?>">
<?php endif; ?>
    <script id="texte-js" type="application/json"><?= $texteJs ?></script>
    <script src="js/tranzitii.js"></script>
</head>

<body<?= $claseBody ? ' class="' . e(implode(' ', $claseBody)) . '"' : '' ?>>
    <header>
        <nav aria-label="<?= e($t['meniu_eticheta']) ?>">
            <?php if ($siteUtilizator): ?>
                <a class="logo" href="index.php"><?= htmlPoza($profil, $numeSite, 'avatar', 40) ?><?= e($numeSite) ?><span>.</span></a>
            <?php else: ?>
                <a class="logo" href="index.php"><img class="avatar" src="img/avatar.jpg" alt="" width="40" height="40">Seba<span>.</span></a>
            <?php endif; ?>
            <div class="meniu">
                <?php foreach ($meniu as $cheie => $fisier): ?>
                    <a href="<?= e($fisier) ?>"<?= $cheie === $pagina ? ' class="activ" aria-current="page"' : '' ?>><?= e($t['meniu'][$cheie]) ?></a>
                <?php endforeach; ?>
                <?php if ($utilizator !== null): ?>
                    <a class="iesire" href="logout.php?token=<?= e(tokenCsrf()) ?>"><?= e($t['iesire']) ?></a>
                <?php endif; ?>

                <span class="limbi" role="group" aria-label="<?= e($t['limba_eticheta']) ?>">
                    <?php foreach (LIMBI as $cod): ?>
                        <a href="<?= e(adresaInLimba($cod)) ?>" hreflang="<?= e($cod) ?>" lang="<?= e($cod) ?>"<?= $cod === LIMBA ? ' class="activ" aria-current="true"' : '' ?>><?= e(strtoupper($cod)) ?></a>
                    <?php endforeach; ?>
                </span>

                <button class="comuta-tema" type="button" aria-label="<?= e($t['schimba_tema']) ?>"><span class="tema-ic-cyber">&gt;_</span><span class="tema-ic-mint">🌿</span></button>
            </div>
        </nav>
    </header>
