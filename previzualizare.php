<?php
/**
 * Shows public/ on this computer the way Vercel does: the same headers (vercel.json)
 * and the same 404 page.
 *
 *   php construieste.php
 *   php -S localhost:8000 previzualizare.php      → http://localhost:8000
 */
$public = realpath(__DIR__ . '/public');
$adresa = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

foreach (json_decode(file_get_contents(__DIR__ . '/vercel.json'), true)['headers'][0]['headers'] as $antet) {
    header($antet['key'] . ': ' . $antet['value']);
}

$fisier = realpath($public . $adresa);
if ($fisier !== false && is_dir($fisier)) {
    $fisier = realpath("$fisier/index.html");
}
// realpath() resolves "..", so nothing outside public/ can be opened
if ($fisier === false || !str_starts_with($fisier, $public . DIRECTORY_SEPARATOR)) {
    http_response_code(404);
    $fisier = "$public/404.html";
}
$tipuri = ['html' => 'text/html; charset=utf-8', 'css' => 'text/css; charset=utf-8', 'js' => 'text/javascript; charset=utf-8',
    'svg' => 'image/svg+xml', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'xml' => 'application/xml', 'txt' => 'text/plain'];
header('Content-Type: ' . ($tipuri[pathinfo($fisier, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
readfile($fisier);
