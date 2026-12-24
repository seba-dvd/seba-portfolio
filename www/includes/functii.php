<?php
/**
 * Small helpers used by every page.
 */

/** The languages of the site; the first one is the default (its addresses have no prefix). */
const LIMBI = ['ro', 'en'];

/**
 * The address of every page, in each language. The menu, the RO | EN switch, the
 * sitemap and the build script (construieste.php) all read them from here.
 */
const ADRESE = [
    'acasa'    => ['ro' => '/',         'en' => '/en'],
    'despre'   => ['ro' => '/despre',   'en' => '/en/about'],
    'proiecte' => ['ro' => '/proiecte', 'en' => '/en/projects'],
    'cv'       => ['ro' => '/cv',       'en' => '/en/cv'],
    'contact'  => ['ro' => '/contact',  'en' => '/en/contact'],
];

/**
 * Escapes text for safe output inside HTML (protects against XSS).
 * Every value printed into a page goes through e(), even our own texts:
 * one habit everywhere is safer than deciding case by case.
 */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * The language of the page being built. construieste.php sets it before each page.
 */
function limba(?string $noua = null): string
{
    static $limba = LIMBI[0];
    if ($noua !== null) {
        $limba = $noua;
    }
    return $limba;
}

/**
 * Picks the current language from a text that exists in both languages:
 * tr(['ro' => 'Salut', 'en' => 'Hi']). Falls back to Romanian.
 */
function tr(?array $texte)
{
    return $texte === null ? null : ($texte[limba()] ?? $texte[LIMBI[0]]);
}

/**
 * The address of a page in the current language: adresa('despre') → /despre or /en/about.
 */
function adresa(string $pagina): string
{
    return tr(ADRESE[$pagina]);
}

/**
 * The address of one project: /proiecte/straja or /en/projects/straja.
 */
function adresaProiect(array $proiect): string
{
    return adresa('proiecte') . '/' . $proiect['slug'];
}
