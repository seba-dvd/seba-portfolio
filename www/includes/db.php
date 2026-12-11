<?php
/**
 * Database access with mysqli, in the procedural style from Lab 3.
 *
 * Differences from the lab, and why:
 * - the account is pai_app (rights: SELECT, INSERT), not root;
 * - the password comes from config.php, which is not in git;
 * - every value that comes from a visitor goes through a prepared statement
 *   (? placeholders), never glued into the SQL text, so it can't change the
 *   query (SQL injection);
 * - on a connection error the visitor sees a short message; the details go to
 *   the server's error log, not to the page.
 */

/**
 * The connection, opened once per request and reused.
 * $admin = true uses the pai_admin account (admin panel only); otherwise pai_app.
 */
function conectareBd(bool $admin = false): mysqli
{
    static $conexiuni = [];
    $cont = $admin ? 'admin' : 'app';
    if (isset($conexiuni[$cont])) {
        return $conexiuni[$cont];
    }

    $config = configuratie();
    $utilizator = $admin ? ($config['db_admin_user'] ?? null) : $config['db_user'];
    $parola = $admin ? ($config['db_admin_pass'] ?? null) : $config['db_pass'];
    if ($utilizator === null || $parola === null) {
        eroareBd('db_admin_user / db_admin_pass are missing in config.php (see config.example.php)');
    }

    // Errors become exceptions, so a failed query can't go unnoticed
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conexiune = mysqli_connect($config['db_host'], $utilizator, $parola, $config['db_name']);
        mysqli_set_charset($conexiune, 'utf8mb4');
    } catch (mysqli_sql_exception $e) {
        eroareBd('connection failed (' . $cont . '): ' . $e->getMessage());
    }
    return $conexiuni[$cont] = $conexiune;
}

/**
 * The settings from config.php (database, map provider), read once per request.
 */
function configuratie(): array
{
    static $config = null;
    if ($config === null) {
        $fisierConfig = __DIR__ . '/config.php';
        if (!is_file($fisierConfig)) {
            eroareBd('config.php is missing: copy includes/config.example.php to includes/config.php');
        }
        $config = require $fisierConfig;
    }
    return $config;
}

/**
 * Can visitors see the map without an account? ('harta_publica' in config.php)
 * Off by default: harta.php is the course project's protected page. The public
 * site turns it on, so employers see the map; the login is then only for the admin.
 */
function hartaPublica(): bool
{
    return (configuratie()['harta_publica'] ?? false) === true;
}

/**
 * Is the whole site behind the login? ('site_privat' in config.php)
 * Off by default: the course project has public pages. On: every page sends
 * visitors to login.php; the admin sees the portfolio, every other account
 * sees only its own site (profile, own places on the map).
 */
function sitePrivat(): bool
{
    return (configuratie()['site_privat'] ?? false) === true;
}

/**
 * Can anyone create an account? ('inregistrare_deschisa' in config.php)
 * On by default (the course project needs it); off on the public site.
 */
function inregistrareDeschisa(): bool
{
    return (configuratie()['inregistrare_deschisa'] ?? true) !== false;
}

/**
 * Is this user an admin? The admin usernames are listed in config.php ('admini').
 * Compared without case, like the usernames in the database (Seba = seba).
 */
function esteAdmin(?string $nume): bool
{
    if ($nume === null) {
        return false;
    }
    $admini = array_map('mb_strtolower', configuratie()['admini'] ?? []);
    return in_array(mb_strtolower($nume), $admini, true);
}

/**
 * Stops the page with a general message (HTTP 503) and logs the details.
 */
function eroareBd(string $detalii): never
{
    error_log('[pai] database: ' . $detalii);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Database error: ' . $detalii . PHP_EOL);
        exit(1);
    }
    http_response_code(503);
    exit('Baza de date nu este disponibilă momentan. / The database is not available right now.');
}

/**
 * All the places for the map, in the order they were added.
 * No visitor input here, so a plain query is enough.
 */
function toatePunctele(): array
{
    $rezultat = mysqli_query(conectareBd(), 'SELECT ID, lat, `long`, description FROM points ORDER BY ID');
    return mysqli_fetch_all($rezultat, MYSQLI_ASSOC);
}

/**
 * How many accounts may exist besides the admins ('conturi_noi_max' in config.php, default 3).
 */
function maxConturiNoi(): int
{
    return max(0, (int) (configuratie()['conturi_noi_max'] ?? 3));
}

/**
 * The SQL condition "this row is not an admin", with one ? per admin name.
 * The column compares without case, like esteAdmin().
 */
function conditieFaraAdmini(): array
{
    $admini = array_values(configuratie()['admini'] ?? []);
    if (!$admini) {
        return ['1 = 1', []];
    }
    return ['user NOT IN (' . implode(', ', array_fill(0, count($admini), '?')) . ')', $admini];
}

/**
 * How many new accounts can still be made (0 = the limit is reached).
 */
function locuriConturiLibere(): int
{
    [$conditie, $admini] = conditieFaraAdmini();
    $cerere = mysqli_prepare(conectareBd(), "SELECT COUNT(*) FROM users WHERE $conditie");
    if ($admini) {
        mysqli_stmt_bind_param($cerere, str_repeat('s', count($admini)), ...$admini);
    }
    mysqli_stmt_execute($cerere);
    $folosite = (int) mysqli_fetch_row(mysqli_stmt_get_result($cerere))[0];
    mysqli_stmt_close($cerere);
    return max(0, maxConturiNoi() - $folosite);
}

/**
 * Creates an account and returns its ID, or 0 when the account limit is reached.
 * $hash comes from password_hash().
 * The count and the insert are one statement, so two forms sent at the same
 * moment can't both take the last free place.
 * A name that already exists throws mysqli_sql_exception with code 1062
 * (the UNIQUE key on users.user), which the register form turns into a message.
 */
function adaugaUtilizator(string $nume, string $hash): int
{
    [$conditie, $admini] = conditieFaraAdmini();
    $cerere = mysqli_prepare(conectareBd(),
        "INSERT INTO users (user, password)
         SELECT ?, ? FROM DUAL
         WHERE (SELECT COUNT(*) FROM users WHERE $conditie) < ?");
    // Admins don't count towards the limit, so the limit doesn't stop them either
    $max = esteAdmin($nume) ? PHP_INT_MAX : maxConturiNoi();
    $valori = [$nume, $hash, ...$admini, $max];
    mysqli_stmt_bind_param($cerere, 'ss' . str_repeat('s', count($admini)) . 'i', ...$valori);
    mysqli_stmt_execute($cerere);
    $id = mysqli_stmt_affected_rows($cerere) === 1 ? mysqli_insert_id(conectareBd()) : 0;
    mysqli_stmt_close($cerere);
    return $id;
}

/**
 * One account by its name, or null. Used by the login.
 * The column uses a case-insensitive collation, so "Seba" finds "seba".
 * The name comes from a form, so it is sent separately from the SQL.
 */
function gasesteUtilizator(string $nume): ?array
{
    $cerere = mysqli_prepare(conectareBd(), 'SELECT ID, user, password FROM users WHERE user = ?');
    mysqli_stmt_bind_param($cerere, 's', $nume);     // 's' = one string parameter
    mysqli_stmt_execute($cerere);
    $rand = mysqli_fetch_assoc(mysqli_stmt_get_result($cerere));
    mysqli_stmt_close($cerere);
    return $rand ?: null;
}

// ===== Each user's own site: profile and places (tables profiluri, locuri_utilizatori) =====
// The user ID always comes from the session (auth.php checked it), never from a form.

/** The most places one user can add: enough for a travel map, too few to fill the disk. */
const MAX_LOCURI_PROPRII = 100;

/** What a profile looks like before the user saves anything. */
const PROFIL_IMPLICIT = [
    'nume_afisat' => '', 'titlu' => '', 'descriere' => '', 'informatii' => '',
    'culoare' => '#0f766e', 'culoare2' => '#f59e0b', 'tema' => 'mint', 'font' => 'sans', 'colturi' => 'rotunde',
    'fundal' => 'grila', 'text' => 'normal', 'culoare_fundal' => null, 'culoare_card' => null,
    'email' => '', 'telefon' => '', 'locatie' => '', 'github' => '', 'linkedin' => '', 'site' => '',
    'poza' => null, 'actualizat' => null,
];

/**
 * The profile columns profil.php saves (the photo has its own function).
 * A fixed list in the code, never from a form: safe to put in the SQL text.
 */
const COLOANE_PROFIL = ['nume_afisat', 'titlu', 'descriere', 'informatii', 'culoare', 'culoare2', 'tema', 'font',
    'colturi', 'fundal', 'text', 'culoare_fundal', 'culoare_card', 'email', 'telefon', 'locatie', 'github',
    'linkedin', 'site'];

/** The user's profile, or the defaults when there is none yet. Read once per request. */
function profilUtilizator(int $id): array
{
    static $cache = [];
    if (isset($cache[$id])) {
        return $cache[$id];
    }
    $cerere = mysqli_prepare(conectareBd(),
        'SELECT ' . implode(', ', COLOANE_PROFIL) . ', poza, actualizat FROM profiluri WHERE id_utilizator = ?');
    mysqli_stmt_bind_param($cerere, 'i', $id);
    mysqli_stmt_execute($cerere);
    $rand = mysqli_fetch_assoc(mysqli_stmt_get_result($cerere));
    mysqli_stmt_close($cerere);
    return $cache[$id] = $rand ? array_merge(PROFIL_IMPLICIT, $rand) : PROFIL_IMPLICIT;
}

/**
 * Saves the profile (creates the row the first time). $p is already validated
 * by profil.php; the database CHECK and ENUMs refuse anything else anyway.
 */
function salveazaProfil(int $id, array $p): void
{
    creeazaProfil($id);
    $actualizari = implode(', ', array_map(fn($c) => "$c = ?", COLOANE_PROFIL));
    $valori = array_map(fn($c) => $p[$c], COLOANE_PROFIL);   // null stays NULL (the theme's own colours)
    executaApp("UPDATE profiluri SET $actualizari WHERE id_utilizator = ?",
        str_repeat('s', count($valori)) . 'i', ...[...$valori, $id]);
}

/** Sets or clears the photo's file name (profil.php checks and writes the file itself). */
function seteazaPoza(int $id, ?string $fisier): void
{
    creeazaProfil($id);
    executaApp('UPDATE profiluri SET poza = ? WHERE id_utilizator = ?', 'si', $fisier, $id);
}

/**
 * The empty profile row, if the account has none yet. Two steps (INSERT IGNORE, then UPDATE)
 * instead of INSERT … ON DUPLICATE KEY UPDATE: that one would need the right to change
 * id_utilizator, which pai_app does not have (sql/profiluri.sql), so no row can change owner.
 */
function creeazaProfil(int $id): void
{
    executaApp('INSERT IGNORE INTO profiluri (id_utilizator) VALUES (?)', 'i', $id);
}

/** The user's own places, in the order they were added (same columns as points). */
function locurileUtilizatorului(int $id): array
{
    $cerere = mysqli_prepare(conectareBd(),
        'SELECT ID, lat, `long`, description FROM locuri_utilizatori WHERE id_utilizator = ? ORDER BY ID');
    mysqli_stmt_bind_param($cerere, 'i', $id);
    mysqli_stmt_execute($cerere);
    $randuri = mysqli_fetch_all(mysqli_stmt_get_result($cerere), MYSQLI_ASSOC);
    mysqli_stmt_close($cerere);
    return $randuri;
}

/**
 * Adds a place for the user and returns its ID, or 0 when the user already has
 * MAX_LOCURI_PROPRII. Count and insert are one statement, like adaugaUtilizator().
 */
function adaugaLocPropriu(int $id, float $lat, float $lng, string $descriere): int
{
    $cerere = mysqli_prepare(conectareBd(),
        'INSERT INTO locuri_utilizatori (id_utilizator, lat, `long`, description)
         SELECT ?, ?, ?, ? FROM DUAL
         WHERE (SELECT COUNT(*) FROM locuri_utilizatori WHERE id_utilizator = ?) < ?');
    $max = MAX_LOCURI_PROPRII;
    mysqli_stmt_bind_param($cerere, 'iddsii', $id, $lat, $lng, $descriere, $id, $max);
    mysqli_stmt_execute($cerere);
    $idLoc = mysqli_stmt_affected_rows($cerere) === 1 ? mysqli_insert_id(conectareBd()) : 0;
    mysqli_stmt_close($cerere);
    return $idLoc;
}

/**
 * Deletes one of the user's places. The owner is part of the WHERE, so an ID
 * belonging to someone else deletes nothing (no IDOR). True if a row went.
 */
function stergeLocPropriu(int $idLoc, int $id): bool
{
    $cerere = mysqli_prepare(conectareBd(), 'DELETE FROM locuri_utilizatori WHERE ID = ? AND id_utilizator = ?');
    mysqli_stmt_bind_param($cerere, 'ii', $idLoc, $id);
    mysqli_stmt_execute($cerere);
    $sters = mysqli_stmt_affected_rows($cerere) === 1;
    mysqli_stmt_close($cerere);
    return $sters;
}

// ===== The content of each user's own pages (sectiuni_utilizatori, proiecte_utilizatori) =====
// Same rule as the places: the owner is always in the WHERE, from the session.

/** The kinds of entries and their limits per user. */
const TIPURI_SECTIUNI = ['despre', 'experienta', 'educatie', 'competenta'];
const MAX_SECTIUNI_PE_TIP = 20;
const MAX_PROIECTE_PROPRII = 20;

/** Runs a prepared statement on pai_app and returns how many rows it changed. */
function executaApp(string $sql, string $tipuri, mixed ...$valori): int
{
    $cerere = mysqli_prepare(conectareBd(), $sql);
    mysqli_stmt_bind_param($cerere, $tipuri, ...$valori);
    mysqli_stmt_execute($cerere);
    $randuri = mysqli_stmt_affected_rows($cerere);
    mysqli_stmt_close($cerere);
    return $randuri;
}

/** Runs a prepared SELECT on pai_app and returns all rows. */
function citesteApp(string $sql, string $tipuri, mixed ...$valori): array
{
    $cerere = mysqli_prepare(conectareBd(), $sql);
    mysqli_stmt_bind_param($cerere, $tipuri, ...$valori);
    mysqli_stmt_execute($cerere);
    $randuri = mysqli_fetch_all(mysqli_stmt_get_result($cerere), MYSQLI_ASSOC);
    mysqli_stmt_close($cerere);
    return $randuri;
}

/** The user's entries of one kind, in the order they were added. */
function sectiuniUtilizator(int $id, string $tip): array
{
    return citesteApp('SELECT ID, tip, titlu, subtitlu, perioada, text FROM sectiuni_utilizatori
                       WHERE id_utilizator = ? AND tip = ? ORDER BY ID', 'is', $id, $tip);
}

/** One of the user's entries, or null (someone else's ID finds nothing). */
function gasesteSectiune(int $idSectiune, int $id): ?array
{
    return citesteApp('SELECT ID, tip, titlu, subtitlu, perioada, text FROM sectiuni_utilizatori
                       WHERE ID = ? AND id_utilizator = ?', 'ii', $idSectiune, $id)[0] ?? null;
}

/** Adds an entry (0 when the user already has MAX_SECTIUNI_PE_TIP of that kind) and returns its ID. */
function adaugaSectiune(int $id, array $s): int
{
    $max = MAX_SECTIUNI_PE_TIP;
    $randuri = executaApp('INSERT INTO sectiuni_utilizatori (id_utilizator, tip, titlu, subtitlu, perioada, text)
        SELECT ?, ?, ?, ?, ?, ? FROM DUAL
        WHERE (SELECT COUNT(*) FROM sectiuni_utilizatori WHERE id_utilizator = ? AND tip = ?) < ?',
        'isssssisi', $id, $s['tip'], $s['titlu'], $s['subtitlu'], $s['perioada'], $s['text'], $id, $s['tip'], $max);
    return $randuri === 1 ? mysqli_insert_id(conectareBd()) : 0;
}

/** Changes one of the user's entries (its kind stays). True if it is the user's. */
function modificaSectiune(int $idSectiune, int $id, array $s): bool
{
    executaApp('UPDATE sectiuni_utilizatori SET titlu = ?, subtitlu = ?, perioada = ?, text = ?
                WHERE ID = ? AND id_utilizator = ?',
        'ssssii', $s['titlu'], $s['subtitlu'], $s['perioada'], $s['text'], $idSectiune, $id);
    return gasesteSectiune($idSectiune, $id) !== null;      // unchanged text also counts as saved
}

function stergeSectiune(int $idSectiune, int $id): bool
{
    return executaApp('DELETE FROM sectiuni_utilizatori WHERE ID = ? AND id_utilizator = ?', 'ii', $idSectiune, $id) === 1;
}

/** The user's projects, in the order they were added. */
function proiecteUtilizator(int $id): array
{
    return citesteApp('SELECT ID, titlu, scurt, descriere, tehnologii, link FROM proiecte_utilizatori
                       WHERE id_utilizator = ? ORDER BY ID', 'i', $id);
}

/** One of the user's projects, or null (someone else's ID finds nothing). */
function gasesteProiectUtilizator(int $idProiect, int $id): ?array
{
    return citesteApp('SELECT ID, titlu, scurt, descriere, tehnologii, link FROM proiecte_utilizatori
                       WHERE ID = ? AND id_utilizator = ?', 'ii', $idProiect, $id)[0] ?? null;
}

/** Adds a project (0 when the user already has MAX_PROIECTE_PROPRII) and returns its ID. */
function adaugaProiectUtilizator(int $id, array $p): int
{
    $max = MAX_PROIECTE_PROPRII;
    $randuri = executaApp('INSERT INTO proiecte_utilizatori (id_utilizator, titlu, scurt, descriere, tehnologii, link)
        SELECT ?, ?, ?, ?, ?, ? FROM DUAL
        WHERE (SELECT COUNT(*) FROM proiecte_utilizatori WHERE id_utilizator = ?) < ?',
        'isssssii', $id, $p['titlu'], $p['scurt'], $p['descriere'], $p['tehnologii'], $p['link'], $id, $max);
    return $randuri === 1 ? mysqli_insert_id(conectareBd()) : 0;
}

function modificaProiectUtilizator(int $idProiect, int $id, array $p): bool
{
    executaApp('UPDATE proiecte_utilizatori SET titlu = ?, scurt = ?, descriere = ?, tehnologii = ?, link = ?
                WHERE ID = ? AND id_utilizator = ?',
        'sssssii', $p['titlu'], $p['scurt'], $p['descriere'], $p['tehnologii'], $p['link'], $idProiect, $id);
    return gasesteProiectUtilizator($idProiect, $id) !== null;
}

function stergeProiectUtilizator(int $idProiect, int $id): bool
{
    return executaApp('DELETE FROM proiecte_utilizatori WHERE ID = ? AND id_utilizator = ?', 'ii', $idProiect, $id) === 1;
}

/** "a, b,, c " → ['a', 'b', 'c']: the tags of a skill group or a project. */
function listaDinVirgule(string $text): array
{
    return array_values(array_filter(array_map('trim', explode(',', $text)), fn($x) => $x !== ''));
}

/** One point per line → a list, without empty lines. */
function listaDinRanduri(string $text): array
{
    return array_values(array_filter(array_map('trim', explode("\n", $text)), fn($x) => $x !== ''));
}

/**
 * The user's contact links, like linkuriContact() for the admin (includes/contacte.php):
 * [cheie, nume, href, text, extern]. Only http(s) links and a valid e-mail reach here.
 */
function contacteUtilizator(array $profil): array
{
    $linkuri = [];
    if ($profil['email'] !== '') {
        $linkuri[] = ['cheie' => 'email', 'nume' => 'Email', 'href' => 'mailto:' . $profil['email'],
                      'text' => $profil['email'], 'extern' => false];
    }
    if ($profil['telefon'] !== '') {
        $linkuri[] = ['cheie' => 'telefon', 'nume' => 'Telefon', 'href' => 'tel:' . preg_replace('/[^0-9+]/', '', $profil['telefon']),
                      'text' => $profil['telefon'], 'extern' => false];
    }
    foreach (['github' => 'GitHub', 'linkedin' => 'LinkedIn', 'site' => 'Website'] as $cheie => $nume) {
        if ($profil[$cheie] !== '' && preg_match('#^https?://#i', $profil[$cheie])) {
            $linkuri[] = ['cheie' => $cheie, 'nume' => $nume, 'href' => $profil[$cheie],
                          'text' => preg_replace('#^https?://(www\.)?#i', '', $profil[$cheie]), 'extern' => true];
        }
    }
    return $linkuri;
}

