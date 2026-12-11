<?php
/**
 * The logged-in user's own profile photo (includes/poze.php stores it outside www/).
 * Only the owner gets it: the file name comes from the database, never from the address.
 * poza.php?v=… only changes when the photo does, so the browser may keep it for a while.
 */
require_once __DIR__ . '/includes/sesiune.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/poze.php';

$utilizator = utilizatorConectat();
$id = (int) ($_SESSION['id_utilizator'] ?? 0);
$cont = $utilizator !== null ? gasesteUtilizator($utilizator) : null;
// Same check as auth.php: the session must still belong to this account
$cale = ($cont !== null && (int) $cont['ID'] === $id) ? caleaPozei(profilUtilizator($id)['poza']) : null;

if ($cale === null || !is_file($cale)) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/jpeg');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=86400');
header('Content-Length: ' . filesize($cale));
readfile($cale);
