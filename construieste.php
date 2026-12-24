<?php
/**
 * Builds the public site: runs the templates in www/ and writes plain HTML in public/.
 *
 *   php construieste.php
 *
 * Vercel publishes public/ exactly as it is (vercel.json), so the live site needs no PHP
 * and no database. After any change in www/, run this again and commit public/ too.
 */

const NUME = 'David Sebastian Pilat';

/** The site's own address, for search engines and link previews. Change it with the domain. */
const SITE_URL = 'https://seba-pilat.vercel.app';

const SURSA = __DIR__ . '/www';

require_once SURSA . '/includes/functii.php';
require_once SURSA . '/includes/contacte.php';

/**
 * Runs one template and returns its HTML.
 * $adrese = the page's address in each language, or null (404).
 */
function randeaza(string $sablon, string $limba, ?array $adrese, array $proiecte, ?array $proiect = null): string
{
    limba($limba);
    $t = require SURSA . "/includes/lang/$limba.php";
    ob_start();
    require SURSA . "/$sablon";
    return ob_get_clean();
}

/**
 * The whole site: ['index.html' => '<!DOCTYPE...', ...]. Writes nothing, so
 * teste/verificare.php can compare it with public/.
 */
function construiesteSite(): array
{
    $proiecte = require SURSA . '/includes/proiecte-date.php';

    // What to build: [template, addresses, project]
    $pagini = [];
    foreach (ADRESE as $cheie => $adrese) {
        $pagini[] = [$cheie === 'acasa' ? 'index.php' : "$cheie.php", $adrese, null];
    }
    foreach ($proiecte as $proiect) {
        $adrese = array_map(fn($a) => $a . '/' . $proiect['slug'], ADRESE['proiecte']);
        $pagini[] = ['proiect.php', $adrese, $proiect];
    }

    $fisiere = [];
    $sitemap = '';
    foreach ($pagini as [$sablon, $adrese, $proiect]) {
        foreach ($adrese as $limba => $adresa) {
            $fisiere[ltrim("$adresa/index.html", '/')] = randeaza($sablon, $limba, $adrese, $proiecte, $proiect);
            $sitemap .= '  <url><loc>' . e(SITE_URL . $adresa) . "</loc></url>\n";
        }
    }
    $fisiere['404.html'] = randeaza('404.php', LIMBI[0], null, $proiecte);
    $fisiere['sitemap.xml'] = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
        . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n$sitemap</urlset>\n";
    $fisiere['robots.txt'] = "User-agent: *\nAllow: /\n\nSitemap: " . SITE_URL . "/sitemap.xml\n";

    // Only these folders are copied: nothing from includes/ can reach the public site
    foreach (['css', 'js', 'img'] as $folder) {
        foreach (glob(SURSA . "/$folder/*") as $cale) {
            if (basename($cale) === 'profil.jpeg') {
                continue;                        // the full-size original: no page uses it
            }
            $fisiere["$folder/" . basename($cale)] = file_get_contents($cale);
        }
    }
    // The same line endings on every computer, so a rebuild changes only what really changed
    foreach ($fisiere as $nume => $continut) {
        if (!str_ends_with($nume, '.jpg') && !str_ends_with($nume, '.jpeg')) {
            $fisiere[$nume] = str_replace("\r\n", "\n", $continut);
        }
    }
    return $fisiere;
}

/** Every file under a folder, as paths relative to it. */
function fisiereDin(string $folder): array
{
    if (!is_dir($folder)) {
        return [];
    }
    $lista = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS)) as $f) {
        $lista[] = str_replace('\\', '/', substr($f->getPathname(), strlen($folder) + 1));
    }
    return $lista;
}

// Run directly (not included by the tests): write public/
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    $public = __DIR__ . '/public';
    $fisiere = construiesteSite();
    foreach (array_diff(fisiereDin($public), array_keys($fisiere)) as $vechi) {
        unlink("$public/$vechi");                // a page that no longer exists in www/
    }
    foreach ($fisiere as $nume => $continut) {
        if (!is_dir(dirname("$public/$nume"))) {
            mkdir(dirname("$public/$nume"), 0777, true);
        }
        file_put_contents("$public/$nume", $continut);
    }
    echo count($fisiere), " files written to public/\n";
}
