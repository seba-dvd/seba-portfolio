<?php
/**
 * The gate in front of every page. includes/antet.php requires it before any output,
 * so a new page is behind the login by default (fail closed). A page that needs the
 * result earlier (harta.php, profil.php) requires it itself; require_once runs it once.
 *
 * A page may set, before it runs:
 *   $paginaDeschisa = true    login, 403, 404: anyone may see them, even on a private site
 *   $paginaUtilizator = true  a page of a user's own site (home, map, profile)
 *
 * After it:
 *   $utilizator        the logged-in name, or null (visitor)
 *   $idUtilizator      the account ID from the session (checked by auth.php), or null
 *   $siteUtilizator    true for a logged-in account that is not an admin: it sees its own site
 *   $profil            that account's profile (includes/db.php), or null
 *
 * Rules:
 *   - private site ('site_privat' => true): a visitor is sent to login.php from every page
 *     except the open ones; an ordinary account trying the admin's portfolio pages
 *     (About, CV, Projects...) is sent to its own home page;
 *   - course site (default): the portfolio stays public, as the brief asks.
 */
require_once __DIR__ . '/db.php';

// harta.php decides this itself (the public-map switch); every other page asks the gate
if (!isset($accesFaraCont)) {
    $accesFaraCont = !empty($paginaDeschisa) || !sitePrivat();
}

// A visitor without a session cookie, on a page open to visitors: nobody is logged in,
// and no session is started, so casual visitors of the course site get no cookie.
if ($accesFaraCont && !isset($_COOKIE['pai_sesiune']) && session_status() !== PHP_SESSION_ACTIVE) {
    $utilizator = null;
    $idUtilizator = null;
    $siteUtilizator = false;
    $profil = null;
    return;
}

require_once __DIR__ . '/sesiune.php';
require_once __DIR__ . '/auth.php';               // sets $utilizator, or sends a visitor to login.php

$idUtilizator = $utilizator !== null ? (int) $_SESSION['id_utilizator'] : null;
$siteUtilizator = $utilizator !== null && !esteAdmin($utilizator);
$profil = $siteUtilizator ? profilUtilizator($idUtilizator) : null;

if ($siteUtilizator && sitePrivat() && empty($paginaUtilizator) && empty($paginaDeschisa)) {
    header('Location: index.php', true, 303);
    exit;
}
