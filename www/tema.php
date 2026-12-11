<?php
/**
 * The logged-in user's two colours, as a stylesheet: includes/antet.php links it
 * for an ordinary account (tema.php?v=… changes when the profile changes).
 *
 * A separate file instead of a <style> in the page, so the CSP needs nothing new.
 * The colour is checked again here (#rrggbb only): nothing else can reach the CSS.
 * A visitor or an admin gets an empty stylesheet.
 */
require_once __DIR__ . '/includes/sesiune.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: text/css; charset=utf-8');
header('Cache-Control: private, no-store');

$utilizator = utilizatorConectat();
$id = (int) ($_SESSION['id_utilizator'] ?? 0);
if ($utilizator === null || $id === 0 || esteAdmin($utilizator)) {
    exit;
}
// Same check as auth.php: the session must still belong to this account
$cont = gasesteUtilizator($utilizator);
if ($cont === null || (int) $cont['ID'] !== $id) {
    exit;
}

/** Relative luminance of #rrggbb (WCAG 2), 0 = black, 1 = white. */
function luminanta(string $hex): float
{
    $canale = array_map(function (string $c): float {
        $v = hexdec($c) / 255;
        return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }, str_split(substr($hex, 1), 2));
    return 0.2126 * $canale[0] + 0.7152 * $canale[1] + 0.0722 * $canale[2];
}

/** WCAG contrast ratio of two colours, 1 to 21. */
function contrast(string $a, string $b): float
{
    [$mare, $mic] = [max(luminanta($a), luminanta($b)), min(luminanta($a), luminanta($b))];
    return ($mare + 0.05) / ($mic + 0.05);
}

$profil = profilUtilizator($id);
$culoare = $profil['culoare'];
$culoare2 = $profil['culoare2'];
if (!preg_match('/^#[0-9a-f]{6}$/', $culoare) || !preg_match('/^#[0-9a-f]{6}$/', $culoare2)) {
    exit;
}
[$r, $g, $b] = array_map('hexdec', str_split(substr($culoare, 1), 2));

// body.accent-propriu (0,1,1) is more specific than .tema-cyber (0,1,0): the colour wins in both themes
echo "body.accent-propriu {\n";
echo "    --accent: $culoare;\n";
echo "    --accent-2: $culoare2;\n";
echo "    --stralucire: rgba($r, $g, $b, 0.09);\n";
echo "}\n";

// The user's own page and box colours. The text is dark or light, whichever reads better
// on BOTH (the bigger of the two smaller contrasts), so no choice makes the site unreadable.
// More specific than the themes (0,2,1); ":not(.tema-cyber)": the theme button still works.
$fundal = $profil['culoare_fundal'];
$card = $profil['culoare_card'];
if ($fundal !== null && $card !== null && preg_match('/^#[0-9a-f]{6}$/', $fundal) && preg_match('/^#[0-9a-f]{6}$/', $card)) {
    $text = min(contrast('#1c1d1f', $fundal), contrast('#1c1d1f', $card))
         >= min(contrast('#f3f4f6', $fundal), contrast('#f3f4f6', $card)) ? '#1c1d1f' : '#f3f4f6';
    echo "body.accent-propriu.culori-proprii:not(.tema-cyber) {\n";
    echo "    --fundal: $fundal;\n";
    echo "    --card: $card;\n";
    echo "    --text: $text;\n";
    echo "    --text-slab: color-mix(in srgb, $text 68%, $card);\n";
    echo "    --linie: color-mix(in srgb, $text 6%, transparent);\n";
    echo "    --bordura: color-mix(in srgb, $text 12%, transparent);\n";
    echo "    --chip: color-mix(in srgb, $card 88%, $text);\n";
    echo "}\n";
}
