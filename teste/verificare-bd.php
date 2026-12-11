<?php
/**
 * Database checks: structure, constraints, rights of pai_app, prepared statements.
 *
 * Needs: MySQL running (XAMPP), sql/*.sql imported, www/includes/config.php.
 * Run from the project folder:  php teste/verificare-bd.php
 * (verificare.sh runs it too). Test rows are added inside a transaction and
 * rolled back, so the database is left as it was.
 */
require __DIR__ . '/../www/includes/db.php';

$trecute = 0;
$picate = 0;

function verifica(string $descriere, $asteptat, $primit): void
{
    global $trecute, $picate;
    if ($asteptat === $primit) {
        $trecute++;
        echo "  ok    $descriere\n";
    } else {
        $picate++;
        echo "  FAIL  $descriere (expected: " . var_export($asteptat, true) . ', got: ' . var_export($primit, true) . ")\n";
    }
}

/** Runs $sql and returns the MySQL error code, or 0 if it worked. */
function codEroare(mysqli $bd, string $sql): int
{
    try {
        mysqli_query($bd, $sql);
        return 0;
    } catch (mysqli_sql_exception $e) {
        return $e->getCode();
    }
}

$bd = conectareBd();

echo "12. Database\n";
verifica('connected as pai_app', 'pai_app@localhost',
    mysqli_fetch_row(mysqli_query($bd, 'SELECT CURRENT_USER()'))[0]);
verifica('connection charset is utf8mb4', 'utf8mb4', mysqli_character_set_name($bd));

$coloane = fn(string $tabel) => array_column(
    mysqli_fetch_all(mysqli_query($bd, "SHOW COLUMNS FROM $tabel"), MYSQLI_ASSOC), 'Field');
verifica('users has ID, user, password', ['ID', 'user', 'password'], $coloane('users'));
verifica('points has ID, lat, long, description', ['ID', 'lat', 'long', 'description'], $coloane('points'));

$puncte = toatePunctele();
verifica('points has at least one place', true, count($puncte) >= 1);
verifica('diacritics survive the round trip', true,
    in_array('Brașov – acasă, Universitatea Transilvania', array_column($puncte, 'description'), true));

// Prepared statement: the input is compared as text, it can't change the query
verifica("login name x' OR '1'='1 finds nobody", null, gasesteUtilizator("x' OR '1'='1"));
verifica('unknown name finds nobody', null, gasesteUtilizator('nu-exista-' . bin2hex(random_bytes(4))));

// Constraints, inside a transaction that is rolled back
mysqli_begin_transaction($bd);
$nume = 'test_' . bin2hex(random_bytes(4));
verifica('a new user can be inserted', 0, codEroare($bd, "INSERT INTO users (user, password) VALUES ('$nume', 'x')"));
verifica('the same name twice is refused (1062)', 1062, codEroare($bd, "INSERT INTO users (user, password) VALUES ('$nume', 'x')"));
verifica('latitude 100 is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO points (lat, `long`, description) VALUES (100, 0, 'test')"));
verifica('longitude -200 is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO points (lat, `long`, description) VALUES (0, -200, 'test')"));
mysqli_rollback($bd);

// Least privilege: pai_app can't delete, change or drop anything (1142 = command denied)
verifica('pai_app cannot DELETE', 1142, codEroare($bd, 'DELETE FROM points WHERE ID = 0'));
verifica('pai_app cannot UPDATE', 1142, codEroare($bd, 'UPDATE users SET user = user WHERE ID = 0'));
verifica('pai_app cannot DROP', 1142, codEroare($bd, 'DROP TABLE points'));
verifica('pai_app cannot read the mysql database', 1142, codEroare($bd, 'SELECT user FROM mysql.user'));

// The failed-login log (limit on repeated logins): pai_app may clear it, nothing more
verifica('incercari_login has ID, cheie, moment', ['ID', 'cheie', 'moment'], $coloane('incercari_login'));
verifica('pai_app can DELETE from the failed-login log', 0, codEroare($bd, 'DELETE FROM incercari_login WHERE ID = 0'));
verifica('pai_app cannot UPDATE the failed-login log', 1142,
    codEroare($bd, 'UPDATE incercari_login SET cheie = cheie WHERE ID = 0'));

// Each user's own site (profiluri, locuri_utilizatori): the rules sit in the database too
verifica('profiluri has the profile columns',
    ['id_utilizator', 'nume_afisat', 'titlu', 'descriere', 'informatii', 'culoare', 'culoare2', 'tema', 'font', 'colturi',
     'fundal', 'text', 'culoare_fundal', 'culoare_card', 'poza', 'email', 'telefon', 'locatie', 'github', 'linkedin',
     'site', 'actualizat'],
    $coloane('profiluri'));
verifica('locuri_utilizatori has ID, id_utilizator, lat, long, description',
    ['ID', 'id_utilizator', 'lat', 'long', 'description'], $coloane('locuri_utilizatori'));
mysqli_begin_transaction($bd);
$nume = 'test_' . bin2hex(random_bytes(4));
mysqli_query($bd, "INSERT INTO users (user, password) VALUES ('$nume', 'x')");
$idTest = mysqli_insert_id($bd);
verifica('a colour that is not #rrggbb is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO profiluri (id_utilizator, culoare) VALUES ($idTest, 'red')"));
verifica('a theme outside the list is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO profiluri (id_utilizator, tema) VALUES ($idTest, 'neon')"));
verifica('a background outside the list is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO profiluri (id_utilizator, fundal) VALUES ($idTest, 'video')"));
verifica('a second colour that is not #rrggbb is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO profiluri (id_utilizator, culoare2) VALUES ($idTest, 'url(x)')"));
verifica('a profile for a missing account is refused (FOREIGN KEY, 1452)', 1452,
    codEroare($bd, 'INSERT INTO profiluri (id_utilizator) VALUES (4000000000)'));
verifica('pai_app can save a profile (INSERT IGNORE, then UPDATE)', [0, 0], [
    codEroare($bd, "INSERT IGNORE INTO profiluri (id_utilizator) VALUES ($idTest)"),
    codEroare($bd, "UPDATE profiluri SET titlu = 'a' WHERE id_utilizator = $idTest")]);
verifica('an own place with latitude 100 is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO locuri_utilizatori (id_utilizator, lat, `long`, description) VALUES ($idTest, 100, 0, 't')"));
verifica('pai_app can DELETE an own place', 0, codEroare($bd, 'DELETE FROM locuri_utilizatori WHERE ID = 0'));
// The user's own pages: photo name, links, page/box colours, entries and projects
verifica('a photo name that is not 32 hex + .jpg is refused (CHECK, 4025)', 4025,
    codEroare($bd, "UPDATE profiluri SET poza = '../../x.php' WHERE id_utilizator = $idTest"));
verifica('a javascript: link is refused (CHECK, 4025)', 4025,
    codEroare($bd, "UPDATE profiluri SET github = 'javascript:alert(1)' WHERE id_utilizator = $idTest"));
verifica('a box colour that is not #rrggbb is refused (CHECK, 4025)', 4025,
    codEroare($bd, "UPDATE profiluri SET culoare_card = 'red' WHERE id_utilizator = $idTest"));
verifica('an entry of an unknown kind is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO sectiuni_utilizatori (id_utilizator, tip, titlu) VALUES ($idTest, 'script', 't')"));
verifica('pai_app can add, change and delete entries', [0, 0, 0], [
    codEroare($bd, "INSERT INTO sectiuni_utilizatori (id_utilizator, tip, titlu) VALUES ($idTest, 'despre', 't')"),
    codEroare($bd, "UPDATE sectiuni_utilizatori SET titlu = 'u' WHERE id_utilizator = $idTest"),
    codEroare($bd, "DELETE FROM sectiuni_utilizatori WHERE id_utilizator = $idTest")]);
verifica('a project link that is not http(s) is refused (CHECK, 4025)', 4025,
    codEroare($bd, "INSERT INTO proiecte_utilizatori (id_utilizator, titlu, link) VALUES ($idTest, 't', 'data:text/html,x')"));
verifica('pai_app can add, change and delete projects', [0, 0, 0], [
    codEroare($bd, "INSERT INTO proiecte_utilizatori (id_utilizator, titlu, link) VALUES ($idTest, 't', 'https://a.ro')"),
    codEroare($bd, "UPDATE proiecte_utilizatori SET titlu = 'u' WHERE id_utilizator = $idTest"),
    codEroare($bd, "DELETE FROM proiecte_utilizatori WHERE id_utilizator = $idTest")]);
verifica('pai_app cannot move an entry, project or profile to another account (1143)', [1143, 1143, 1143], [
    codEroare($bd, 'UPDATE sectiuni_utilizatori SET id_utilizator = id_utilizator WHERE ID = 0'),
    codEroare($bd, 'UPDATE proiecte_utilizatori SET id_utilizator = id_utilizator WHERE ID = 0'),
    codEroare($bd, 'UPDATE profiluri SET id_utilizator = id_utilizator WHERE id_utilizator = 0')]);
mysqli_rollback($bd);
verifica('pai_app cannot DROP the new tables', [1142, 1142],
    [codEroare($bd, 'DROP TABLE sectiuni_utilizatori'), codEroare($bd, 'DROP TABLE proiecte_utilizatori')]);
verifica('pai_app cannot UPDATE own places', 1142,
    codEroare($bd, 'UPDATE locuri_utilizatori SET description = description WHERE ID = 0'));
verifica('pai_app cannot DELETE profiles', 1142, codEroare($bd, 'DELETE FROM profiluri WHERE id_utilizator = 0'));

// pai_admin (admin panel): may change places and delete users, nothing more
$admin = conectareBd(true);
verifica('connected as pai_admin', 'pai_admin@localhost',
    mysqli_fetch_row(mysqli_query($admin, 'SELECT CURRENT_USER()'))[0]);
mysqli_begin_transaction($admin);
verifica('pai_admin can UPDATE points', 0, codEroare($admin, 'UPDATE points SET description = description WHERE ID = 0'));
verifica('pai_admin can DELETE from points', 0, codEroare($admin, 'DELETE FROM points WHERE ID = 0'));
verifica('pai_admin can DELETE from users', 0, codEroare($admin, 'DELETE FROM users WHERE ID = 0'));
mysqli_rollback($admin);
verifica('pai_admin cannot change users (no password resets)', 1142, codEroare($admin, 'UPDATE users SET password = password WHERE ID = 0'));
verifica('pai_admin cannot create users', 1142, codEroare($admin, "INSERT INTO users (user, password) VALUES ('x', 'x')"));
verifica('pai_admin cannot DROP', 1142, codEroare($admin, 'DROP TABLE points'));
verifica('pai_admin cannot read the mysql database', 1142, codEroare($admin, 'SELECT user FROM mysql.user'));

echo "\nDatabase passed: $trecute   failed: $picate\n";
exit($picate === 0 ? 0 : 1);
