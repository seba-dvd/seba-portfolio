<?php
/**
 * Checks the public site before publishing:  php teste/verificare.php
 * Needs only PHP: no Apache, no database. Exit code 1 if anything fails.
 */
require __DIR__ . '/../construieste.php';

$radacina = dirname(__DIR__);
$trecute = 0;
$picate = [];
function verifica(bool $ok, string $mesaj): void
{
    global $trecute, $picate;
    if ($ok) { $trecute++; } else { $picate[] = $mesaj; }
}

// A PHP warning in a template would end up in the page: stop on the first one
set_error_handler(fn($n, $mesaj, $f, $l) => throw new ErrorException($mesaj, 0, $n, $f, $l));

$site = construiesteSite();

// 1. public/ is the result of the current templates
$public = "$radacina/public";
$peDisc = fisiereDin($public);
verifica(!array_diff($peDisc, array_keys($site)), 'public/ has extra files: ' . implode(', ', array_diff($peDisc, array_keys($site))));
foreach ($site as $nume => $continut) {
    verifica(is_file("$public/$nume") && file_get_contents("$public/$nume") === $continut,
        "public/$nume is out of date: run php construieste.php");
}

// 2. Both dictionaries have the same keys, all the way down
function chei(array $a, string $prefix = ''): array
{
    $chei = [];
    foreach ($a as $k => $v) {
        $chei[] = "$prefix$k";
        if (is_array($v)) { array_push($chei, ...chei($v, "$prefix$k.")); }
    }
    return $chei;
}
$ro = chei(require SURSA . '/includes/lang/ro.php');
$en = chei(require SURSA . '/includes/lang/en.php');
verifica($ro === $en, 'ro.php and en.php have different keys: ' . implode(', ', [...array_diff($ro, $en), ...array_diff($en, $ro)]));

// 3. Nothing private and nothing from the old app reaches the public files
foreach ($site as $nume => $continut) {
    if (preg_match('/\.jpe?g$/', $nume)) { continue; }
    verifica(!preg_match('/db_pass|AIza[0-9A-Za-z_-]{20}|<\?(php|=)|\.php["?#]/', $continut), "$nume: secret, PHP code or .php link");
    verifica(!preg_match('/leaflet[@.]|harta-|googleapis|unpkg|href="[^"]*(login|harta|admin)/i', $continut), "$nume: leftover of the map or the accounts");
}

// 4. Every page
$existaAdresa = fn(string $a): bool => isset($site[ltrim($a, '/')]) || isset($site[ltrim("$a/index.html", '/')]);
$titluri = [];
foreach ($site as $nume => $html) {
    if (!str_ends_with($nume, '.html')) { continue; }
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    $x = new DOMXPath($dom);
    $limba = str_starts_with($nume, 'en/') ? 'en' : 'ro';

    verifica($x->evaluate('string(/html/@lang)') === $limba, "$nume: wrong lang");
    verifica($x->query('//h1')->length === 1, "$nume: needs exactly one <h1>");
    verifica($x->query('//img[not(@alt)]')->length === 0, "$nume: image without alt");
    $descriere = mb_strlen($x->evaluate('string(//meta[@name="description"]/@content)'));
    verifica($descriere >= 50, "$nume: description too short");
    $titluri[] = $x->evaluate('string(//title)');

    // The CSP allows no inline scripts, styles or handlers
    verifica($x->query('//script[not(@src) and not(@type="application/json")] | //style | //@style | //@*[starts-with(name(), "on")]')->length === 0,
        "$nume: inline script or style");
    verifica($x->query('//script[@src and not(starts-with(@src, "/"))] | //link[@rel="stylesheet" and not(starts-with(@href, "/"))]')->length === 0,
        "$nume: script or stylesheet from another site");
    verifica($x->query('//a[@target="_blank" and not(contains(@rel, "noopener"))]')->length === 0, "$nume: external link without noopener");

    $iduri = array_map(fn($n) => $n->nodeValue, iterator_to_array($x->query('//@id')));
    verifica(count($iduri) === count(array_unique($iduri)), "$nume: duplicate id");

    foreach ($x->query('//a/@href | //link/@href | //script/@src | //img/@src | //meta[@property="og:image"]/@content') as $n) {
        $adresa = str_starts_with($n->nodeValue, SITE_URL) ? (substr($n->nodeValue, strlen(SITE_URL)) ?: '/') : $n->nodeValue;
        if (str_starts_with($adresa, '#')) {
            verifica(in_array(substr($adresa, 1), $iduri, true), "$nume: $adresa has no target on the page");
        } elseif (str_starts_with($adresa, '/')) {
            verifica($existaAdresa($adresa), "$nume: broken link $adresa");
        } else {
            verifica((bool) preg_match('#^(https://|mailto:)#', $adresa), "$nume: strange address $adresa");
        }
    }

    // Each language version points to the other one, and back
    if ($nume !== '404.html') {
        $alt = $x->evaluate('string(//link[@rel="alternate" and @hreflang="' . ($limba === 'ro' ? 'en' : 'ro') . '"]/@href)');
        $pereche = $site[ltrim(substr($alt, strlen(SITE_URL)) . '/index.html', '/')] ?? '';
        verifica(str_contains($pereche, 'hreflang="' . $limba . '" href="' . $x->evaluate('string(//link[@rel="canonical"]/@href)') . '"'),
            "$nume: hreflang is not mutual");
    }
}
verifica(count($titluri) === count(array_unique($titluri)) || !array_filter(array_count_values($titluri), fn($n) => $n > 2), 'the same title on more than two pages');

// 5. vercel.json: valid, publishes public/, strict CSP
$vercel = json_decode(file_get_contents("$radacina/vercel.json"), true);
$anteturi = array_column($vercel['headers'][0]['headers'] ?? [], 'value', 'key');
$csp = $anteturi['Content-Security-Policy'] ?? '';
verifica(($vercel['outputDirectory'] ?? '') === 'public', 'vercel.json: outputDirectory');
verifica(str_contains($csp, "script-src 'self';") && !str_contains($csp, 'unsafe'), 'vercel.json: CSP');
verifica(str_contains($csp, "default-src 'none'") && str_contains($csp, "frame-ancestors 'none'"), 'vercel.json: CSP default-src, frame-ancestors');
verifica(($anteturi['X-Content-Type-Options'] ?? '') === 'nosniff', 'vercel.json: X-Content-Type-Options');
verifica(($anteturi['X-Frame-Options'] ?? '') === 'DENY', 'vercel.json: X-Frame-Options');
verifica(($anteturi['Referrer-Policy'] ?? '') === 'strict-origin-when-cross-origin', 'vercel.json: Referrer-Policy');
verifica(str_contains($anteturi['Permissions-Policy'] ?? '', 'camera=()'), 'vercel.json: Permissions-Policy');

// 6. Every page has the "skip to content" link and its target
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$radacina/public", FilesystemIterator::SKIP_DOTS)) as $fisier) {
    if ($fisier->getExtension() !== 'html') continue;
    $html = file_get_contents($fisier->getPathname());
    verifica(str_contains($html, 'href="#continut"') && substr_count($html, 'id="continut"') === 1, 'skip link: ' . $fisier->getPathname());
}

foreach ($picate as $mesaj) { echo "FAIL  $mesaj\n"; }
echo "$trecute passed, ", count($picate), " failed\n";
exit($picate ? 1 : 0);
