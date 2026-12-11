#!/usr/bin/env bash
# Smoke tests for the site: pages, languages, 404s, security rules and the database.
#
# Needs: Apache and MySQL running (XAMPP) with the site at http://localhost/pai/, curl, php,
# the database imported from sql/ and www/includes/config.php (see README).
# Run from the project folder, in Git Bash:
#     bash teste/verificare.sh
# Another address:  SITE=http://localhost:8080/pai bash teste/verificare.sh

SITE="${SITE:-http://localhost/pai}"
DIR="$(cd "$(dirname "$0")/.." && pwd)"
PHP="${PHP:-php}"
command -v "$PHP" >/dev/null 2>&1 || PHP=/c/xampp/php/php.exe

TRECUTE=0
PICATE=0
COOKIES="$(mktemp)"
trap 'rm -f "$COOKIES"' EXIT

verifica() {   # verifica "description" "expected" "actual"
    if [ "$2" = "$3" ]; then
        TRECUTE=$((TRECUTE + 1))
        printf '  ok    %s\n' "$1"
    else
        PICATE=$((PICATE + 1))
        printf '  FAIL  %s (expected: %s, got: %s)\n' "$1" "$2" "$3"
    fi
}

cod()   { curl -s -o /dev/null -w '%{http_code}' "$@"; }
limba() { curl -s "$@" | grep -o '<html lang="[a-z]*"' | head -1 | cut -d'"' -f2; }

if [ "$(cod "$SITE/")" = "000" ]; then
    echo "The site does not answer at $SITE/. Start Apache in XAMPP first."
    exit 2
fi

# The checks expect the course project's settings: protected map, open registration.
# config.php can switch both for the public site ('harta_publica', 'inregistrare_deschisa').
config() { "$PHP" -r 'require $argv[1]; echo eval("return " . $argv[2] . ";") ? 1 : 0;' "$DIR/www/includes/db.php" "$1"; }
if [ "$(config 'hartaPublica() || !inregistrareDeschisa()')" = 1 ]; then
    echo "config.php has the public-site settings (harta_publica / inregistrare_deschisa)."
    echo "These checks are for the course setup: remove both lines from config.php and run again."
    exit 2
fi
# The private site sends every visitor to login.php: the checks of the public pages can't run
if [ "$(config 'sitePrivat()')" = 1 ]; then
    echo "config.php has 'site_privat' => true: every page needs a login."
    echo "These checks are for the course setup: set it to false (or remove the line) and run again."
    exit 2
fi
# The checks register one account at a time through the form, so one free place is needed
if [ "$(config 'locuriConturiLibere() < 1')" = 1 ]; then
    echo "The new-account limit (conturi_noi_max) is reached: the checks need one free place."
    echo "Delete an account from the admin panel, or raise conturi_noi_max in config.php, and run again."
    exit 2
fi

echo "1. PHP syntax"
for f in "$DIR"/www/*.php "$DIR"/www/api/*.php "$DIR"/www/includes/*.php "$DIR"/www/includes/lang/*.php; do
    "$PHP" -l "$f" >/dev/null 2>&1
    verifica "${f#"$DIR"/}" 0 $?
done

echo "2. Both dictionaries have the same keys"
DIF=$("$PHP" -r '
    function chei($a, $p = "") { $r = []; foreach ($a as $k => $v) { $c = "$p/$k"; $r[] = $c;
        if (is_array($v) && !array_is_list($v)) $r = array_merge($r, chei($v, $c)); } return $r; }
    $ro = chei(require $argv[1]); $en = chei(require $argv[2]);
    echo count(array_diff($ro, $en)) + count(array_diff($en, $ro));
' "$DIR/www/includes/lang/ro.php" "$DIR/www/includes/lang/en.php")
verifica "missing keys in ro.php / en.php" 0 "$DIF"

echo "3. Pages answer"
for p in "" index.php despre.php proiecte.php cv.php contact.php "proiect.php?id=1" "proiect.php?id=8"; do
    verifica "/$p" 200 "$(cod "$SITE/$p")"
done

echo "4. Missing pages and bad ids give 404"
for p in nu-exista.php proiect.php "proiect.php?id=0" "proiect.php?id=-1" "proiect.php?id=999" \
         "proiect.php?id=abc" "proiect.php?id=%3Cscript%3E"; do
    verifica "/$p" 404 "$(cod "$SITE/$p")"
done

echo "5. Private folders are blocked (403)"
for p in includes/ includes/functii.php includes/lang/ro.php includes/db.php includes/config.php \
         includes/config.example.php css/ js/ img/ .htaccess; do
    verifica "/$p" 403 "$(cod "$SITE/$p")"
done

echo "6. Language switch"
verifica "default language" ro "$(limba "$SITE/")"
verifica "?lang=en redirects (303)" 303 "$(cod -c "$COOKIES" "$SITE/index.php?lang=en")"
verifica "the cookie keeps English" en "$(limba -b "$COOKIES" "$SITE/despre.php")"
verifica "?lang=en keeps ?id=" "proiect.php?id=4" \
    "$(curl -s -o /dev/null -w '%{redirect_url}' "$SITE/proiect.php?id=4&lang=en" | sed 's#.*/##')"
COOKIE=$(curl -s -D - -o /dev/null "$SITE/index.php?lang=en" | grep -i '^set-cookie')
verifica "cookie is HttpOnly"       1 "$(echo "$COOKIE" | grep -c -i 'httponly')"
verifica "cookie is SameSite=Lax"   1 "$(echo "$COOKIE" | grep -c -i 'samesite=lax')"

echo "7. Bad language values are ignored (page stays Romanian)"
for v in "../../../xampp/apache/conf/httpd.conf" "en%00" "EN" "fr" "%3Cscript%3E"; do
    verifica "?lang=$v" ro "$(limba "$SITE/index.php?lang=$v")"
done
verifica "forged cookie lang=../../x" ro "$(limba -b 'lang=../../x' "$SITE/")"

echo "8. Output is escaped"
verifica "no raw <script> from the address" 0 \
    "$(curl -s "$SITE/proiect.php?id=4&x=%3Cscript%3Ealert(1)%3C/script%3E" | grep -c '<script>alert')"

echo "9. Accounts and sessions"
MYSQL="${MYSQL:-/c/xampp/mysql/bin/mysql.exe}"
# Start with an empty failed-login log, so earlier runs can't trigger the login limit
"$MYSQL" -u root -e "DELETE FROM pai_proiect.incercari_login" 2>/dev/null
J1="$(mktemp)"; J2="$(mktemp)"
trap 'rm -f "$COOKIES" "$J1" "$J2"' EXIT
U="zz_test_$RANDOM$RANDOM"                  # removed again at the end
P="parola-de-test-123"
token() { curl -s -c "$1" -b "$1" "$SITE/login.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4; }
trimite() { local jar="$1"; shift; curl -s -c "$jar" -b "$jar" "$@" "$SITE/login.php"; }
sid() { grep 'pai_sesiune' "$1" | awk '{print $7}'; }
are() { printf '%s\n' "$1" | grep -c -F -e "$2" | sed 's/[2-9]/1/'; }   # 1 if the text is there, 0 if not

verifica "login.php answers" 200 "$(cod "$SITE/login.php")"
verifica "harta.php without login → login.php" "303 login.php" \
    "$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$SITE/harta.php" | sed 's#http[^ ]*/##')"
COOKIE=$(curl -s -D - -o /dev/null "$SITE/login.php" | grep -i '^set-cookie: pai_sesiune')
verifica "session cookie is HttpOnly"     1 "$(echo "$COOKIE" | grep -c -i 'httponly')"
verifica "session cookie is SameSite=Lax" 1 "$(echo "$COOKIE" | grep -c -i 'samesite=lax')"
verifica "personal site pages set no session cookie" 0 \
    "$(curl -s -D - -o /dev/null "$SITE/index.php" | grep -c -i 'pai_sesiune')"

T=$(token "$J1")
verifica "register without CSRF token is refused" 1 "$(are "$(trimite "$J1" -d actiune=inregistrare \
    --data-urlencode "user=$U" -d "password=$P" -d "password2=$P")" 'Formularul a expirat')"
verifica "register name <b>x</b> is refused" 1 "$(are "$(trimite "$J1" -d actiune=inregistrare -d "csrf=$T" \
    --data-urlencode 'user=<b>x</b>' -d "password=$P" -d "password2=$P")" 'Numele de utilizator trebuie')"
verifica "register password of 7 characters is refused" 1 "$(are "$(trimite "$J1" -d actiune=inregistrare -d "csrf=$T" \
    --data-urlencode "user=$U" -d 'password=1234567' -d 'password2=1234567')" 'Parola trebuie')"
verifica "register with different passwords is refused" 1 "$(are "$(trimite "$J1" -d actiune=inregistrare -d "csrf=$T" \
    --data-urlencode "user=$U" -d "password=$P" -d "password2=${P}x")" 'nu coincid')"

INAINTE=$(sid "$J1")
verifica "register a new user → the map page (as the brief asks)" "303 harta.php" "$(trimite "$J1" -o /dev/null -w '%{http_code} %{redirect_url}' \
    -d actiune=inregistrare -d "csrf=$T" --data-urlencode "user=$U" -d "password=$P" -d "password2=$P" | sed 's#http[^ ]*/##')"
verifica "new session id after register" 1 "$([ -n "$INAINTE" ] && [ "$INAINTE" != "$(sid "$J1")" ] && echo 1 || echo 0)"
HARTA=$(curl -s -D - -c "$J1" -b "$J1" "$SITE/harta.php")
verifica "harta.php greets the user" 1 "$(are "$HARTA" "Bine ai venit, $U!")"
verifica "harta.php is not cached (no-store)" 1 "$(echo "$HARTA" | grep -c -i '^cache-control: no-store')"
verifica "harta.php has the map and its data" 2 "$(echo "$HARTA" | grep -c -E 'id="harta"|id="date-harta"')"
verifica "harta.php shows the level, the XP bar and 6 achievements" 1 \
    "$([ "$(printf '%s\n' "$HARTA" | grep -c '<li class="realizare')" = 6 ] \
        && printf '%s\n' "$HARTA" | grep -q '<progress class="bara-xp"' \
        && printf '%s\n' "$HARTA" | grep -q 'class="nivel-insigna"' && echo 1 || echo 0)"
verifica "harta.php has the explore bar (hidden until JavaScript starts it)" 1 \
    "$(printf '%s\n' "$HARTA" | grep -c '<div class="explorare" id="explorare" tabindex="0" hidden')"
verifica "the map data has the distance from home" 1 "$(are "$HARTA" '"distanta_km":')"
verifica "the map library is Leaflet with SRI or Google Maps" 1 \
    "$(echo "$HARTA" | grep -c -E 'leaflet\.js" integrity="sha256-|maps\.googleapis\.com' | sed 's/[2-9]/1/')"
# A description with HTML in the database must stay text, in the list and in the JSON for the map
"$MYSQL" -u root -e "INSERT INTO pai_proiect.points (ID, lat, \`long\`, description)
    VALUES (999999, 45, 25, '<img src=x onerror=alert(1)>')" 2>/dev/null
HARTA_XSS=$(curl -s -c "$J1" -b "$J1" "$SITE/harta.php")
verifica "a description with HTML is escaped in the list" 1 "$(are "$HARTA_XSS" '&lt;img src=x onerror=alert(1)&gt;')"
verifica "… and in the map JSON (\u003C)" 1 "$(are "$HARTA_XSS" '\u003Cimg src=x')"
verifica "… and appears nowhere as a real tag" 0 "$(printf '%s\n' "$HARTA_XSS" | grep -c '<img src=x')"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.points WHERE ID = 999999" 2>/dev/null
verifica "the password is stored as a bcrypt hash" '$2y$' \
    "$("$MYSQL" -u root -N -e "SELECT LEFT(password, 4) FROM pai_proiect.users WHERE user = '$U'" 2>/dev/null)"

T2=$(token "$J2")
verifica "the same name twice is refused" 1 "$(are "$(trimite "$J2" -d actiune=inregistrare -d "csrf=$T2" \
    --data-urlencode "user=$U" -d "password=$P" -d "password2=$P")" 'deja folosit')"
verifica "the same name in capitals is refused" 1 "$(are "$(trimite "$J2" -d actiune=inregistrare -d "csrf=$T2" \
    --data-urlencode "user=${U^^}" -d "password=$P" -d "password2=$P")" 'deja folosit')"

verifica "logout without token does nothing" 200 "$(curl -s -o /dev/null -c "$J1" -b "$J1" -L -w '%{http_code}' "$SITE/logout.php")"
verifica "… the user is still logged in" 1 "$(are "$(curl -s -c "$J1" -b "$J1" "$SITE/harta.php")" "Bine ai venit")"
LT=$(curl -s -c "$J1" -b "$J1" "$SITE/harta.php" | grep -o 'logout.php?token=[a-f0-9]*' | head -1)
verifica "logout with token → login.php" "303 login.php?iesire=1" \
    "$(curl -s -o /dev/null -c "$J1" -b "$J1" -w '%{http_code} %{redirect_url}' "$SITE/$LT" | sed 's#http[^ ]*/##')"
verifica "after logout harta.php → login.php" 303 "$(cod -c "$J1" -b "$J1" "$SITE/harta.php")"

T=$(token "$J1")
verifica "login with a wrong password is refused" 1 "$(are "$(trimite "$J1" -d actiune=login -d "csrf=$T" \
    --data-urlencode "user=$U" -d 'password=gresita')" 'Utilizator sau parol')"
verifica "login with an unknown name: same message" 1 "$(are "$(trimite "$J1" -d actiune=login -d "csrf=$T" \
    -d 'user=nu_exista_deloc' -d "password=$P")" 'Utilizator sau parol')"
verifica "login with x' OR '1'='1 is refused" 1 "$(are "$(trimite "$J1" -d actiune=login -d "csrf=$T" \
    --data-urlencode "user=x' OR '1'='1" --data-urlencode "password=x' OR '1'='1")" 'Utilizator sau parol')"
INAINTE=$(sid "$J1")
verifica "login with the right password → the map page" "303 harta.php" "$(trimite "$J1" -o /dev/null -w '%{http_code} %{redirect_url}' \
    -d actiune=login -d "csrf=$T" --data-urlencode "user=$U" -d "password=$P" | sed 's#http[^ ]*/##')"
verifica "new session id after login" 1 "$([ "$INAINTE" != "$(sid "$J1")" ] && echo 1 || echo 0)"
verifica "login.php while logged in → the map page" 303 "$(cod -c "$J1" -b "$J1" "$SITE/login.php")"

echo "10. Autocomplete (api/utilizatori.php)"
API="$SITE/api/utilizatori.php"
numara() { "$PHP" -r 'echo count(json_decode(stream_get_contents(STDIN)) ?? [9999]);'; }
# 12 names with the same start, and one where "_" is another letter (zzXtest_...), to test the LIKE escaping
"$MYSQL" -u root -e "INSERT INTO pai_proiect.users (user, password) VALUES
    $(for i in 01 02 03 04 05 06 07 08 09 10 11 12; do printf "('zz_test_lim_%s','x')," $i; done) ('zzXtest_ac','x')" 2>/dev/null

verifica "answers JSON" "application/json; charset=utf-8" "$(curl -s -o /dev/null -w '%{content_type}' "$API?term=zz")"
verifica "has X-Content-Type-Options: nosniff" 1 "$(curl -s -D - -o /dev/null "$API?term=zz" | grep -c -i '^x-content-type-options: nosniff')"
verifica "the start of a name finds it" 1 "$(are "$(curl -s "$API?term=${U:0:12}")" "\"$U\"")"
verifica "names in other case are found too" 1 "$(are "$(curl -s "$API?term=$(echo "${U:0:12}" | tr a-z A-Z)")" "\"$U\"")"
verifica "at most 10 names" 10 "$(curl -s "$API?term=zz_test_lim" | numara)"
verifica "one letter gives nothing" '[]' "$(curl -s "$API?term=z")"
verifica "\"_\" is a plain character, not a wildcard" 0 "$(curl -s "$API?term=zz_test_ac" | grep -c 'zzXtest')"
for v in "%25%25" "__" "zz%27%20OR%20%271%27%3D%271" "%3Cscript%3E" ""; do
    verifica "term=$v gives nothing" '[]' "$(curl -s "$API?term=$v")"
done
verifica "term[]=zz (array) gives nothing" '[]' "$(curl -s "$API?term[]=zz")"
verifica "login.php loads jQuery UI with an SRI hash" 2 \
    "$(curl -s "$SITE/login.php" | grep -c 'code.jquery.com.*integrity="sha256-')"

echo "11. Admin panel"
# $J1 is still logged in as the ordinary test user $U
verifica "admin.php without login → login.php" 303 "$(cod "$SITE/admin.php")"
verifica "admin.php for an ordinary user → 403" 403 "$(cod -c "$J1" -b "$J1" "$SITE/admin.php")"
verifica "no admin link on the map for an ordinary user" 0 "$(curl -s -c "$J1" -b "$J1" "$SITE/harta.php" | grep -c 'href="admin.php"')"
TU=$(curl -s -c "$J1" -b "$J1" "$SITE/harta.php" | grep -o 'logout.php?token=[a-f0-9]*' | head -1 | cut -d= -f2)
verifica "an ordinary user can't delete a place (POST → 403)" 403 "$(cod -c "$J1" -b "$J1" \
    -d actiune=sterge_loc -d id=1 -d "csrf=$TU" "$SITE/admin.php")"
verifica "… and the place is still there" 1 "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.points WHERE ID = 1" 2>/dev/null)"
verifica "403.php answers 403" 403 "$(cod "$SITE/403.php")"

# The full flow needs an admin account (listed in config.php 'admini'):
#     ADMIN_USER=seba ADMIN_PASS='...' bash teste/verificare.sh
if [ -n "$ADMIN_USER" ] && [ -n "$ADMIN_PASS" ]; then
    J3="$(mktemp)"
    T3=$(token "$J3")
    # Create the account if it doesn't exist yet (an existing one just gives "taken")
    trimite "$J3" -o /dev/null -d actiune=inregistrare -d "csrf=$T3" --data-urlencode "user=$ADMIN_USER" \
        --data-urlencode "password=$ADMIN_PASS" --data-urlencode "password2=$ADMIN_PASS"
    if [ "$(cod -c "$J3" -b "$J3" "$SITE/harta.php")" != 200 ]; then
        T3=$(token "$J3")
        trimite "$J3" -o /dev/null -d actiune=login -d "csrf=$T3" --data-urlencode "user=$ADMIN_USER" --data-urlencode "password=$ADMIN_PASS"
    fi
    verifica "admin.php for an admin → 200" 200 "$(cod -c "$J3" -b "$J3" "$SITE/admin.php")"
    # The Google Places search: only when the site uses Google Maps with a key
    GOOGLE=$(config '(configuratie()["harta_furnizor"] ?? "demo") === "google" && trim((string) (configuratie()["google_maps_cheie"] ?? "")) !== ""')
    PA=$(curl -s -c "$J3" -b "$J3" "$SITE/admin.php")
    verifica "place search box on the panel only with Google Maps" "$GOOGLE" "$(printf '%s\n' "$PA" | grep -c 'id="cautare-loc"')"
    verifica "… hidden until Google's search box has loaded" "$GOOGLE" \
        "$(printf '%s\n' "$PA" | grep -c 'id="cautare-loc" class="cautare-loc" hidden')"
    verifica "… Google's loader comes after js/admin.js, which defines its callback" "$GOOGLE" \
        "$(printf '%s\n' "$PA" | grep -o 'src="[^"]*"' | grep -A1 'js/admin.js' | grep -c 'callback=pornesteCautarea')"
    verifica "the map shows the admin link to an admin (map, menu, footer)" 3 "$(curl -s -c "$J3" -b "$J3" "$SITE/harta.php" | grep -c 'href="admin.php"')"
    TA=$(curl -s -c "$J3" -b "$J3" "$SITE/admin.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
    admin_post() { curl -s -c "$J3" -b "$J3" "$@" "$SITE/admin.php"; }

    verifica "a change without CSRF token is refused" 1 "$(are "$(admin_post -d actiune=salveaza_loc -d lat=45 -d long=25 \
        -d description=zz_test_loc)" 'Formularul a expirat')"
    verifica "latitude 100 is refused" 1 "$(are "$(admin_post -d actiune=salveaza_loc -d "csrf=$TA" -d lat=100 -d long=25 \
        -d description=zz_test_loc)" 'Latitudinea trebuie')"
    verifica "an empty description is refused" 1 "$(are "$(admin_post -d actiune=salveaza_loc -d "csrf=$TA" -d lat=45 -d long=25 \
        -d description=)" 'Descrierea trebuie')"
    verifica "add a place → 303" 303 "$(admin_post -o /dev/null -w '%{http_code}' -d actiune=salveaza_loc -d "csrf=$TA" \
        -d lat=45,5 -d long=25.1 --data-urlencode 'description=zz_test_loc <b>x</b>')"
    IDL=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.points WHERE description LIKE 'zz\\_test\\_loc%'" 2>/dev/null)
    verifica "… it is in the database (a comma works as decimal point)" "45.500000" \
        "$("$MYSQL" -u root -N -e "SELECT lat FROM pai_proiect.points WHERE ID = '$IDL'" 2>/dev/null)"
    verifica "… and shown escaped in the panel" 1 "$(are "$(admin_post)" 'zz_test_loc &lt;b&gt;x&lt;/b&gt;')"
    verifica "edit the place → 303" 303 "$(admin_post -o /dev/null -w '%{http_code}' -d actiune=salveaza_loc -d "csrf=$TA" \
        -d "id=$IDL" -d lat=46 -d long=24 -d description=zz_test_loc_modificat)"
    verifica "… the change is saved" "zz_test_loc_modificat" \
        "$("$MYSQL" -u root -N -e "SELECT description FROM pai_proiect.points WHERE ID = '$IDL'" 2>/dev/null)"
    verifica "delete the place → 303" 303 "$(admin_post -o /dev/null -w '%{http_code}' -d actiune=sterge_loc -d "csrf=$TA" -d "id=$IDL")"
    verifica "… it is gone" 0 "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.points WHERE ID = '$IDL'" 2>/dev/null)"

    IDA=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.users WHERE user = '$ADMIN_USER'" 2>/dev/null)
    admin_post -o /dev/null -d actiune=sterge_utilizator -d "csrf=$TA" -d "id=$IDA"
    verifica "an admin account can't be deleted" 1 "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.users WHERE ID = '$IDA'" 2>/dev/null)"
    IDU=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.users WHERE user = '$U'" 2>/dev/null)
    verifica "delete an ordinary user → 303" 303 "$(admin_post -o /dev/null -w '%{http_code}' -d actiune=sterge_utilizator \
        -d "csrf=$TA" -d "id=$IDU")"
    verifica "… the deleted user is logged out" 303 "$(cod -c "$J1" -b "$J1" "$SITE/harta.php")"
    rm -f "$J3"
    "$MYSQL" -u root -e "DELETE FROM pai_proiect.points WHERE description LIKE 'zz\\_test\\_loc%'" 2>/dev/null
else
    echo "  (skipped the admin flow: set ADMIN_USER and ADMIN_PASS to an admin account to run it)"
fi

"$MYSQL" -u root -e "DELETE FROM pai_proiect.users WHERE user LIKE 'zz\\_test\\_%' OR user = 'zzXtest_ac'" 2>/dev/null \
    || echo "  (could not remove the test users: run as root: DELETE FROM pai_proiect.users WHERE user LIKE 'zz\\_test\\_%')"

# 12. Database (teste/verificare-bd.php prints its own ok / FAIL lines)
IESIRE_BD=$("$PHP" "$DIR/teste/verificare-bd.php" 2>&1)
echo "$IESIRE_BD" | grep -v '^Database passed' | sed '/^$/d'
TRECUTE=$((TRECUTE + $(echo "$IESIRE_BD" | grep -c '^  ok ')))
PICATE=$((PICATE + $(echo "$IESIRE_BD" | grep -c '^  FAIL ')))
if ! echo "$IESIRE_BD" | grep -q '^Database passed'; then
    PICATE=$((PICATE + 1))            # the script stopped early (MySQL off, no config.php)
    echo "  FAIL  database checks did not run (is MySQL started?)"
fi

# 13. Travel progress (teste/verificare-progres.php, no server needed)
IESIRE_PROGRES=$("$PHP" "$DIR/teste/verificare-progres.php" 2>&1)
echo "$IESIRE_PROGRES" | grep -v '^Progress passed' | sed '/^$/d'
TRECUTE=$((TRECUTE + $(echo "$IESIRE_PROGRES" | grep -c '^  ok ')))
PICATE=$((PICATE + $(echo "$IESIRE_PROGRES" | grep -c '^  FAIL ')))
if ! echo "$IESIRE_PROGRES" | grep -q '^Progress passed'; then
    PICATE=$((PICATE + 1))
    echo "  FAIL  progress checks did not run"
fi

echo "14. Clean design: home page, About page, footer"
ACASA=$(curl -s "$SITE/index.php")
ACASA_EN=$(curl -s -b 'lang=en' "$SITE/index.php")
DESPRE=$(curl -s "$SITE/despre.php")
CONTACT=$(curl -s "$SITE/contact.php")
CV=$(curl -s "$SITE/cv.php")
verifica "home: the full greeting is in the HTML (works without JS)" 1 "$(are "$ACASA" 'Salut, sunt Seba!')"
verifica "home (EN): the greeting is translated" 1 "$(are "$ACASA_EN" 'Hi, I&#039;m Seba!')"
verifica "home: the typewriter script is loaded" 1 "$(are "$ACASA" 'src="js/acasa.js"')"
verifica "home: one link onward, to the About page" 1 "$(are "$ACASA" 'class="link-parcurs" href="despre.php"')"
verifica "home: the GitHub icon link" 1 "$(are "$ACASA" 'aria-label="GitHub"')"
verifica "home: no bento grid any more" 0 "$(are "$ACASA" 'class="bento"')"
verifica "about: the typewriter script is not loaded" 0 "$(are "$DESPRE" 'js/acasa.js')"
verifica "about: four info tiles" 4 "$(printf '%s\n' "$DESPRE" | grep -c 'class="card info-tile"')"
verifica "about: the profile photo" 1 "$(are "$DESPRE" 'src="img/profil-rotund.jpg"')"
verifica "about: the timeline, one card per step" 1 "$(are "$DESPRE" 'class="timeline-carduri"')"
verifica "about: link cards to the projects and the map" 2 \
    "$(printf '%s\n' "$DESPRE" | grep -c -E 'class="card card-link[^"]*" href="(proiecte|harta)\.php"')"
for img in avatar.jpg profil-rotund.jpg; do
    verifica "img/$img is served" 200 "$(cod "$SITE/img/$img")"
done
for p in index.php despre.php proiecte.php contact.php cv.php nu-exista.php; do
    PAGINA=$(curl -s "$SITE/$p")
    verifica "$p: footer menu has all 6 links" 6 \
        "$(printf '%s\n' "$PAGINA" | sed -n '/class="subsol-meniu"/,/<\/nav>/p' | grep -c '<a href=')"
done
verifica "footer menu in English" 1 \
    "$(curl -s -b 'lang=en' "$SITE/despre.php" | sed -n '/class="subsol-meniu"/,/<\/nav>/p' | grep -c '>About<')"
for pagina in ACASA CONTACT CV; do
    verifica "${pagina,,}: no [EMAIL] / [LINKEDIN] placeholders" 0 \
        "$(printf '%s\n' "${!pagina}" | grep -c -E '\[(EMAIL|LINKEDIN)\]')"
done
CONTACTE=$("$PHP" -r 'require $argv[1]; echo count(linkuriContact()) + 1;' "$DIR/www/includes/contacte.php")
verifica "contact: a card per filled-in contact + location" "$CONTACTE" \
    "$(printf '%s\n' "$CONTACT" | grep -c 'class="card contact-card"')"

echo "15. Limit on repeated logins (includes/limitare.php)"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.incercari_login" 2>/dev/null
J3="$(mktemp)"; J4="$(mktemp)"; J5="$(mktemp)"
U2="zz_test_lim_$RANDOM"                    # removed again at the end of this section
# The name key, made by cheiIncercare() itself (HMAC with the key from config.php)
cheie() { "$PHP" -r 'require $argv[1]; echo cheiIncercare($argv[2], "")[0];' "$DIR/www/includes/limitare.php" "$1"; }
esecuri() { "$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.incercari_login WHERE cheie = '$(cheie "$1")'" 2>/dev/null; }
greseste() { trimite "$1" -o /dev/null -w '%{http_code}' -d actiune=login -d "csrf=$2" --data-urlencode "user=$3" -d 'password=gresita'; }

T=$(token "$J3")
verifica "a user for these checks" "303 harta.php" "$(trimite "$J3" -o /dev/null -w '%{http_code} %{redirect_url}' \
    -d actiune=inregistrare -d "csrf=$T" --data-urlencode "user=$U2" -d "password=$P" -d "password2=$P" | sed 's#http[^ ]*/##')"

T=$(token "$J4")
greseste "$J4" "$T" "$U2" >/dev/null; greseste "$J4" "$T" "$U2" >/dev/null
verifica "2 wrong passwords are counted for the name" 2 "$(esecuri "$U2")"
SIMPLU=$(printf '%s' "nume:$U2" | sha256sum | cut -d' ' -f1)
verifica "… stored with the secret key: a plain SHA-256 of the name finds nothing" 0 \
    "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.incercari_login WHERE cheie = '$SIMPLU'" 2>/dev/null)"
verifica "a correct login still works → harta.php" "303 harta.php" "$(trimite "$J4" -o /dev/null -w '%{http_code} %{redirect_url}' \
    -d actiune=login -d "csrf=$T" --data-urlencode "user=$U2" -d "password=$P" | sed 's#http[^ ]*/##')"
verifica "… and clears the name's failures" 0 "$(esecuri "$U2")"

T=$(token "$J5")
CODURI=""
for i in 1 2 3 4 5; do CODURI="$CODURI $(greseste "$J5" "$T" "$U2")"; done
verifica "5 wrong passwords get the normal answer (200)" " 200 200 200 200 200" "$CODURI"
R=$(trimite "$J5" -D - -d actiune=login -d "csrf=$T" --data-urlencode "user=$U2" -d "password=$P")
verifica "the 6th attempt, even with the right password: 429" 1 "$(printf '%s\n' "$R" | grep -c '^HTTP/1.1 429')"
verifica "… says 'Prea multe încercări greșite'" 1 "$(are "$R" 'Prea multe încercări greșite')"
verifica "… sends Retry-After: 900 (15 minutes)" 1 "$(printf '%s\n' "$R" | grep -c -i '^retry-after: 900')"
verifica "… and does not log in (harta.php → login.php)" 303 "$(cod -c "$J5" -b "$J5" "$SITE/harta.php")"
verifica "the same name in capitals shares the counter: 429" 429 "$(trimite "$J5" -o /dev/null -w '%{http_code}' \
    -d actiune=login -d "csrf=$T" --data-urlencode "user=${U2^^}" -d "password=$P")"
# "ž" + the rest of the name: the database finds the same account under this spelling.
# Sent already encoded as UTF-8 (%C5%BE): on Windows, curl would get "ž" in the ANSI code page.
V="%C5%BE${U2:1}"
verifica "a look-alike spelling with the right password doesn't get around the limit" 200 \
    "$(trimite "$J5" -o /dev/null -w '%{http_code}' -d actiune=login -d "csrf=$T" -d "user=$V" -d "password=$P")"
N="zz_test_nimeni_$RANDOM"
for i in 1 2 3 4 5; do greseste "$J5" "$T" "$N" >/dev/null; done
verifica "an unknown name is blocked the same way (nothing revealed)" 429 "$(greseste "$J5" "$T" "$N")"
verifica "another name from the same address still gets the normal answer" 200 "$(greseste "$J5" "$T" zz_test_altul)"
for i in 1 2 3 4 5 6; do greseste "$J5" "$T" "zz_test_ip_$i" >/dev/null; done      # 20 failures from this address
verifica "after 20 failures from one address, every name is blocked" 429 "$(greseste "$J5" "$T" zz_test_ip_nou)"
verifica "the log holds hashes, not names" 0 \
    "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.incercari_login WHERE cheie LIKE '%zz%'" 2>/dev/null)"
verifica "… 64 hex characters each" 0 \
    "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.incercari_login WHERE cheie NOT REGEXP '^[0-9a-f]{64}\$'" 2>/dev/null)"
# A session belongs to one account (ID), not to a name: delete the account, register the
# same name again, and the old session ($J4, logged in above) must not open the new account
verifica "a logged-in session opens the map" 200 "$(cod -c "$J4" -b "$J4" "$SITE/harta.php")"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.users WHERE user = '$U2'" 2>/dev/null
J6="$(mktemp)"; T=$(token "$J6")
verifica "the same name registered again (new account)" 303 "$(trimite "$J6" -o /dev/null -w '%{http_code}' \
    -d actiune=inregistrare -d "csrf=$T" --data-urlencode "user=$U2" -d "password=$P" -d "password2=$P")"
verifica "… the old session is logged out, not let into the new account" 303 "$(cod -c "$J4" -b "$J4" "$SITE/harta.php")"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.incercari_login; DELETE FROM pai_proiect.users WHERE user = '$U2'" 2>/dev/null
rm -f "$J3" "$J4" "$J5" "$J6"

echo "16. Security headers (www/.htaccess)"
antet() { curl -s -D - -o /dev/null "$1" | tr -d '\r' | grep -i "^$2:" | cut -d' ' -f2-; }
for p in index.php login.php nu-exista.php css/style.css "api/utilizatori.php?term=ab"; do
    CSP=$(antet "$SITE/$p" content-security-policy)
    verifica "$p: has a Content-Security-Policy" 1 "$([ -n "$CSP" ] && echo 1 || echo 0)"
    verifica "$p: scripts only from listed sources (no 'unsafe-inline' / 'unsafe-eval')" 0 \
        "$(printf '%s\n' "$CSP" | grep -o "script-src[^;]*" | grep -c "unsafe")"
    verifica "$p: X-Content-Type-Options nosniff (once)" "nosniff" "$(antet "$SITE/$p" x-content-type-options)"
done
CSP=$(antet "$SITE/index.php" content-security-policy)
for d in "default-src 'self'" "object-src 'none'" "base-uri 'self'" "form-action 'self'" "frame-ancestors 'none'"; do
    verifica "CSP has $d" 1 "$(printf '%s\n' "$CSP" | grep -c -F "$d")"
done
verifica "X-Frame-Options DENY (older browsers)" DENY "$(antet "$SITE/index.php" x-frame-options)"
verifica "Referrer-Policy (still sends the origin, for the Google key)" "strict-origin-when-cross-origin" \
    "$(antet "$SITE/index.php" referrer-policy)"
verifica "Permissions-Policy turns off the camera and location" 1 \
    "$(antet "$SITE/index.php" permissions-policy | grep -c 'camera=(), microphone=(), geolocation=()')"
verifica "no X-Powered-By (PHP version hidden)" "" "$(antet "$SITE/index.php" x-powered-by)"
verifica "the tab icon is linked and served" "1 200" \
    "$(curl -s "$SITE/index.php" | grep -c 'rel="icon" href="img/favicon.svg"') $(cod "$SITE/img/favicon.svg")"

echo "17. Content, accessibility and the public-site switch"
for p in index.php despre.php proiecte.php cv.php contact.php; do
    for l in ro en; do
        verifica "$p ($l): no [PLACEHOLDER] left" 0 "$(curl -s "$SITE/$p?lang=$l" -L | grep -cE '\[[A-ZĂÂÎȘȚ_ /–-]{3,}\]')"
    done
done
CONTACT=$(curl -s "$SITE/contact.php")
verifica "contact: card titles are h2 under the h1 (no skipped heading level)" 0 "$(printf '%s\n' "$CONTACT" | grep -c '<h3')"
verifica "contact: LinkedIn and email are shown" 2 \
    "$(printf '%s\n' "$CONTACT" | grep -oE 'href="(https://www\.linkedin\.com/in/[^"]*|mailto:[^"]*)"' | sort -u | wc -l | tr -d ' ')"
PR=$(curl -s "$SITE/proiecte.php")
verifica "projects: no card pretends to be a button (role=\"button\")" 0 "$(printf '%s\n' "$PR" | grep -c 'role="button"')"
verifica "projects: every card has a real button to open the preview" \
    "$(printf '%s\n' "$PR" | grep -c 'class="card proiect')" "$(printf '%s\n' "$PR" | grep -c '<button class="proiect-deschide" type="button"')"
for id in 9 10; do
    verifica "proiect.php?id=$id (new team project) → 200" 200 "$(cod "$SITE/proiect.php?id=$id")"
done
verifica "config.example.php: protected map and open registration by default" "10" \
    "$("$PHP" -r '$c = require $argv[1]; echo (int) ($c["harta_publica"] === false), (int) ($c["inregistrare_deschisa"] === false);' \
        "$DIR/www/includes/config.example.php")"
verifica "with the course settings the map still needs an account" 303 "$(cod "$SITE/harta.php")"
verifica "… and login.php still shows the new-account form" 1 "$(curl -s "$SITE/login.php" | grep -c 'value="inregistrare"')"

echo "18. Limit on new accounts (conturi_noi_max)"
# Fill the free places straight in the database, then try the form
LIBERE=$("$PHP" -r 'require $argv[1]; echo locuriConturiLibere();' "$DIR/www/includes/db.php")
"$MYSQL" -u root -e "INSERT INTO pai_proiect.users (user, password) VALUES
    $(for i in $(seq 1 "$LIBERE"); do printf "('zz_test_plin_%s','x')," "$i"; done | sed 's/,$//')" 2>/dev/null
LOGIN=$(curl -s "$SITE/login.php")
verifica "with no free place the new-account form is hidden" 0 "$(printf '%s\n' "$LOGIN" | grep -c 'value="inregistrare"')"
verifica "… and the limit message is shown" 1 "$(printf '%s\n' "$LOGIN" | grep -c 'conturi noi')"
J5="$(mktemp)"
T=$(token "$J5")
U3="zz_test_peste_$RANDOM"
verifica "… a form sent anyway is refused (403)" 403 "$(trimite "$J5" -o /dev/null -w '%{http_code}' \
    -d actiune=inregistrare -d "csrf=$T" --data-urlencode "user=$U3" -d "password=$P" -d "password2=$P")"
verifica "… and the account is not created" 0 \
    "$("$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.users WHERE user = '$U3'" 2>/dev/null)"
rm -f "$J5"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.users WHERE user LIKE 'zz\\_test\\_p%'" 2>/dev/null
verifica "a free place again brings the form back" 1 "$(curl -s "$SITE/login.php" | grep -c 'value="inregistrare"')"

echo "19. Each user's own site (profil.php, tema.php, own places on harta.php)"
# Two accounts straight in the database (the account limit is tested in 18)
UA="zz_test_sa_$RANDOM"; UB="zz_test_sb_$RANDOM"
HASH=$("$PHP" -r 'echo password_hash($argv[1], PASSWORD_DEFAULT);' "$P")
"$MYSQL" -u root -e "INSERT INTO pai_proiect.users (user, password) VALUES ('$UA', '$HASH'), ('$UB', '$HASH')" 2>/dev/null
IDA=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.users WHERE user = '$UA'" 2>/dev/null)
J6="$(mktemp)"; J7="$(mktemp)"
intra() { local t; t=$(token "$1"); trimite "$1" -o /dev/null -w '%{http_code} %{redirect_url}' \
    -d actiune=login -d "csrf=$t" --data-urlencode "user=$2" -d "password=$P" | sed 's#http[^ ]*/##'; }
verifica "user A logs in → harta.php" "303 harta.php" "$(intra "$J6" "$UA")"
verifica "user B logs in → harta.php" "303 harta.php" "$(intra "$J7" "$UB")"
ACASA=$(curl -s -c "$J6" -b "$J6" "$SITE/index.php")
verifica "an empty profile: the home page invites to personalise the site" 1 "$(are "$ACASA" 'Personalizează site-ul')"
verifica "the user's menu has the portfolio pages and \"My content\"" 1 "$(are "$ACASA" '<a href="continut.php">')"
verifica "… and the About and CV links (menu and footer)" 4 "$(printf '%s\n' "$ACASA" | grep -c -E '<a href="(despre|cv)\.php"')"
verifica "… but has the profile page (menu and footer) and a logout link" 3 "$(printf '%s\n' "$ACASA" | grep -c -E '<a href="profil\.php"|class="iesire" href="logout\.php\?token=')"
verifica "profil.php without login → login.php" "303 login.php" \
    "$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$SITE/profil.php" | sed 's#http[^ ]*/##')"
verifica "profil.php answers the user" 200 "$(cod -c "$J6" -b "$J6" "$SITE/profil.php")"
TP=$(curl -s -c "$J6" -b "$J6" "$SITE/profil.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
profil() { curl -s -c "$J6" -b "$J6" "$@" "$SITE/profil.php"; }
BUN=(-d tema=noapte -d font=mono -d colturi=drepte -d fundal=puncte -d text=mare --data-urlencode 'culoare2=#00FF88')
verifica "saving the profile without the CSRF token → 403" 403 "$(profil -o /dev/null -w '%{http_code}' -d 'culoare=#123456' "${BUN[@]}")"
verifica "a colour that is not #rrggbb is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=red;}body{display:none' "${BUN[@]}")"
verifica "a theme outside the list is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' --data-urlencode 'culoare2=#123456' -d tema=neon -d font=mono -d colturi=drepte -d fundal=grila -d text=normal)"
verifica "a background outside the list is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' --data-urlencode 'culoare2=#123456' -d tema=mint -d font=mono -d colturi=drepte -d fundal=video -d text=normal)"
verifica "a second colour that is not #rrggbb is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' --data-urlencode 'culoare2=url(x)' -d tema=mint -d font=mono -d colturi=drepte -d fundal=grila -d text=normal)"
verifica "a description over 2000 characters is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' "${BUN[@]}" --data-urlencode "descriere=$(printf 'x%.0s' $(seq 1 2001))")"
verifica "a valid profile is saved → profil.php" "303 profil.php" "$(profil -o /dev/null -w '%{http_code} %{redirect_url}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#AB12cd' "${BUN[@]}" --data-urlencode 'nume_afisat=Ana Test' \
    --data-urlencode 'descriere=<script>alert(1)</script> salut' | sed 's#http[^ ]*/##')"
ACASA=$(curl -s -c "$J6" -b "$J6" "$SITE/index.php")
verifica "the description is on the home page, escaped" 1 "$(are "$ACASA" '&lt;script&gt;alert(1)&lt;/script&gt; salut')"
verifica "… and appears nowhere as a real tag" 0 "$(printf '%s\n' "$ACASA" | grep -c '<script>alert(1)')"
verifica "the display name replaces Seba in the menu and the tab title" 2 "$(printf '%s\n' "$ACASA" | grep -c -E '</span>Ana Test<span>|<title>.* – Ana Test</title>')"
verifica "the chosen design is on <body>" 1 "$(are "$ACASA" '<body class="tema-noapte font-mono colturi-drepte fundal-puncte accent-propriu">')"
verifica "… and the text size on <html>" 1 "$(are "$ACASA" '<html lang="ro" class="text-mare">')"
PROFIL=$(curl -s -c "$J6" -b "$J6" "$SITE/profil.php")
verifica "profil.php offers 8 themes" 8 "$(printf '%s\n' "$PROFIL" | grep -c 'class="alegere tema-mostra')"
verifica "… and loads the live preview (js/profil.js)" 1 "$(are "$PROFIL" 'src="js/profil.js"')"
TEMA=$(curl -s -D - -c "$J6" -b "$J6" "$SITE/tema.php")
verifica "tema.php gives the colour, in lower case" 1 "$(are "$TEMA" '--accent: #ab12cd;')"
verifica "… and the second colour" 1 "$(are "$TEMA" '--accent-2: #00ff88;')"
verifica "tema.php is CSS" 1 "$(echo "$TEMA" | grep -c -i '^content-type: text/css')"
verifica "tema.php gives a visitor nothing" 0 "$(curl -s "$SITE/tema.php" | wc -c | tr -d ' ')"
verifica "user B keeps the default design" 1 "$(are "$(curl -s -c "$J7" -b "$J7" "$SITE/index.php")" '<body class="font-sans colturi-rotunde accent-propriu">')"
# Own places
TH=$(curl -s -c "$J6" -b "$J6" "$SITE/harta.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
loc() { local jar="$1"; shift; curl -s -c "$jar" -b "$jar" -o /dev/null -w '%{http_code}' "$@" "$SITE/harta.php"; }
numarLocuri() { "$MYSQL" -u root -N -e "SELECT COUNT(*) FROM pai_proiect.locuri_utilizatori WHERE id_utilizator = $IDA" 2>/dev/null; }
verifica "adding a place → 303" 303 "$(loc "$J6" -d actiune=adauga_loc -d "csrf=$TH" -d lat=44.4268 -d long=26.1025 --data-urlencode 'description=Loc test <b>A</b>')"
verifica "a latitude of 91 is refused (422)" 422 "$(loc "$J6" -d actiune=adauga_loc -d "csrf=$TH" -d lat=91 -d long=26 -d description=x)"
verifica "adding without the CSRF token → 403" 403 "$(loc "$J6" -d actiune=adauga_loc -d lat=44 -d long=26 -d description=x)"
verifica "the place is saved once, for user A" 1 "$(numarLocuri)"
HA=$(curl -s -c "$J6" -b "$J6" "$SITE/harta.php")
verifica "user A sees the place in the map data, escaped" 1 "$(are "$HA" 'Loc test \u003Cb\u003EA\u003C\/b\u003E')"
verifica "… and in the list of own places" 1 "$(are "$HA" 'Loc test &lt;b&gt;A&lt;/b&gt;')"
verifica "user B does not see it" 0 "$(curl -s -c "$J7" -b "$J7" "$SITE/harta.php" | grep -c 'Loc test')"
IDL=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.locuri_utilizatori WHERE id_utilizator = $IDA" 2>/dev/null)
TB=$(curl -s -c "$J7" -b "$J7" "$SITE/harta.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
loc "$J7" -d actiune=sterge_loc -d "csrf=$TB" -d "id=$IDL" >/dev/null
verifica "user B can't delete user A's place (its ID sent anyway)" 1 "$(numarLocuri)"
verifica "deleting without the CSRF token → 403" 403 "$(loc "$J6" -d actiune=sterge_loc -d "id=$IDL")"
loc "$J6" -d actiune=adauga_loc -d "csrf=$TH" -d lat=41 -d long=29 -d description=al-doilea >/dev/null
loc "$J6" -d actiune=sterge_loc -d "csrf=$TH" -d "id=$IDL" >/dev/null
verifica "user A deletes the own place (the other one stays)" 1 "$(numarLocuri)"
echo "20. The user's own portfolio pages (contact, colours, photo, continut.php, About/Projects/CV/Contact)"
# Contact details and the page/box colours, on profil.php
verifica "a javascript: link is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' "${BUN[@]}" --data-urlencode 'github=javascript:alert(1)')"
verifica "an invalid e-mail is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' "${BUN[@]}" -d 'email=nu-e-email')"
verifica "an own box colour that is not #rrggbb is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#123456' "${BUN[@]}" -d culori_proprii=1 --data-urlencode 'culoare_fundal=#000000' -d 'culoare_card=red')"
verifica "contact details and own colours are saved" "303 profil.php" "$(profil -o /dev/null -w '%{http_code} %{redirect_url}' -d "csrf=$TP" \
    --data-urlencode 'culoare=#AB12cd' "${BUN[@]}" --data-urlencode 'nume_afisat=Ana Test' -d 'email=ana@example.com' \
    --data-urlencode 'telefon=+40 700 000 000' -d 'locatie=Cluj' --data-urlencode 'github=https://github.com/ana-test' \
    -d culori_proprii=1 --data-urlencode 'culoare_fundal=#101820' --data-urlencode 'culoare_card=#1c2833' | sed 's#http[^ ]*/##')"
TEMA=$(curl -s -c "$J6" -b "$J6" "$SITE/tema.php")
verifica "tema.php gives the page and box colours" 2 "$(printf '%s\n' "$TEMA" | grep -c -E -e '--(fundal: #101820|card: #1c2833);')"
verifica "… and picks light text on a dark page" 1 "$(are "$TEMA" '--text: #f3f4f6;')"
verifica "the body gets the culori-proprii class" 1 "$(are "$(curl -s -c "$J6" -b "$J6" "$SITE/index.php")" 'fundal-puncte culori-proprii accent-propriu">')"
# The photo: only from a real upload; without GD the server says so (422)
printf 'not an image' > "$J6.txt"
verifica "a text file is not accepted as a photo (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -F "csrf=$TP" -F actiune=poza -F "poza=@$(cygpath -m "$J6.txt");type=image/jpeg")"
rm -f "$J6.txt"
verifica "poza.php without a photo → 404" 404 "$(cod -c "$J6" -b "$J6" "$SITE/poza.php")"
# A real photo (needs GD, like the site): an 800 × 600 PNG made here
"$PHP" -r '$i = imagecreatetruecolor(800, 600); imagefill($i, 0, 0, imagecolorallocate($i, 200, 30, 90)); imagepng($i, $argv[1]);' "$J6.png"
POZA_F=(-F "csrf=$TP" -F actiune=poza -F "poza=@$(cygpath -m "$J6.png");type=image/png")
verifica "a PNG photo is accepted → profil.php#poza" "303 profil.php#poza" \
    "$(profil -o /dev/null -w '%{http_code} %{redirect_url}' "${POZA_F[@]}" | sed 's#http[^ ]*/##')"
pozaA() { "$MYSQL" -u root -N -e "SELECT IFNULL(poza, '-') FROM pai_proiect.profiluri WHERE id_utilizator = $IDA" 2>/dev/null; }
POZA1=$(pozaA)
verifica "the stored name is random (32 hex + .jpg)" 1 "$(echo "$POZA1" | grep -c -E '^[0-9a-f]{32}\.jpg$')"
verifica "the file is in incarcari/, outside www/, redrawn as a 320 × 320 JPEG" "320x320 image/jpeg" \
    "$("$PHP" -r '$d = getimagesize($argv[1]); echo $d[0], "x", $d[1], " ", $d["mime"];' "$DIR/incarcari/$POZA1")"
POZA_H=$(curl -s -D - -o /dev/null -c "$J6" -b "$J6" "$SITE/poza.php")
verifica "poza.php gives the owner the photo as image/jpeg, nosniff" 3 \
    "$(printf '%s\n' "$POZA_H" | grep -c -i -E '^HTTP/[0-9.]+ 200|^content-type: image/jpeg|^x-content-type-options: nosniff')"
verifica "user B does not get A's photo" 404 "$(cod -c "$J7" -b "$J7" "$SITE/poza.php")"
verifica "the photo is not reachable under www/" 404 "$(cod "$SITE/../incarcari/$POZA1")"
verifica "the photo shows in the menu and on despre.php" 2 "$(curl -s -c "$J6" -b "$J6" "$SITE/despre.php" | grep -c 'src="poza.php?v=')"
profil -o /dev/null "${POZA_F[@]}"
POZA2=$(pozaA)
verifica "a new photo replaces the old file" "1 0" "$([ "$POZA2" != "$POZA1" ] && [ -f "$DIR/incarcari/$POZA2" ] && echo 1 || echo 0) $([ -f "$DIR/incarcari/$POZA1" ] && echo 1 || echo 0)"
"$PHP" -r '$f = fopen($argv[1], "w"); fwrite($f, "\x89PNG"); ftruncate($f, 2 * 1024 * 1024 + 10); fclose($f);' "$J6.mare"
verifica "a photo over 2 MB is refused (422)" 422 "$(profil -o /dev/null -w '%{http_code}' -F "csrf=$TP" -F actiune=poza -F "poza=@$(cygpath -m "$J6.mare");type=image/png")"
"$PHP" -r '$i = imagecreatetruecolor(5000, 5000); imagepng($i, $argv[1], 9);' "$J6.mare"
verifica "a 5000 × 5000 photo is refused (too many pixels, 422)" 422 "$(profil -o /dev/null -w '%{http_code}' -F "csrf=$TP" -F actiune=poza -F "poza=@$(cygpath -m "$J6.mare");type=image/png")"
verifica "deleting the photo without the CSRF token → 403" 403 "$(profil -o /dev/null -w '%{http_code}' -d actiune=sterge_poza)"
profil -o /dev/null -d "csrf=$TP" -d actiune=sterge_poza
verifica "deleting the photo empties the column and removes the file" "- 0" "$(pozaA) $([ -f "$DIR/incarcari/$POZA2" ] && echo 1 || echo 0)"
rm -f "$J6.png" "$J6.mare"
verifica "poza.php for a visitor → 404" 404 "$(cod "$SITE/poza.php")"
# continut.php: entries and projects
continut() { curl -s -c "$1" -b "$1" -o /dev/null -w '%{http_code}' "${@:2}" "$SITE/continut.php"; }
verifica "continut.php without login → login.php" "303 login.php" \
    "$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$SITE/continut.php" | sed 's#http[^ ]*/##')"
TC=$(curl -s -c "$J6" -b "$J6" "$SITE/continut.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
verifica "continut.php offers the five kinds" 5 "$(curl -s -c "$J6" -b "$J6" "$SITE/continut.php" | grep -c 'class="card continut-tip"')"
verifica "adding an entry without the CSRF token → 403" 403 "$(continut "$J6" -d actiune=salveaza_sectiune -d tip=despre -d titlu=x -d text=y)"
verifica "an entry of an unknown kind is refused (400)" 400 "$(continut "$J6" -d actiune=salveaza_sectiune -d "csrf=$TC" -d tip=script -d titlu=x -d text=y)"
verifica "an entry without a title is refused (422)" 422 "$(continut "$J6" -d actiune=salveaza_sectiune -d "csrf=$TC" -d tip=despre -d text=y)"
verifica "an About section is added" 303 "$(continut "$J6" -d actiune=salveaza_sectiune -d "csrf=$TC" -d tip=despre \
    --data-urlencode 'titlu=Povestea <i>mea</i>' --data-urlencode 'text=Un text <script>x</script>')"
continut "$J6" -d actiune=salveaza_sectiune -d "csrf=$TC" -d tip=competenta -d titlu=Limbaje --data-urlencode 'text=PHP, Python,, C' >/dev/null
continut "$J6" -d actiune=salveaza_sectiune -d "csrf=$TC" -d tip=experienta -d 'titlu=Stagiar' -d 'subtitlu=Firma X' -d 'perioada=2025' \
    --data-urlencode $'text=Punct unu\nPunct doi' >/dev/null
verifica "a project with a javascript: link is refused (422)" 422 "$(continut "$J6" -d actiune=salveaza_proiect -d "csrf=$TC" -d titlu=P \
    --data-urlencode 'link=javascript:alert(1)')"
verifica "a project is added" 303 "$(continut "$J6" -d actiune=salveaza_proiect -d "csrf=$TC" -d 'titlu=Proiect Ana' -d 'scurt=Pe scurt' \
    --data-urlencode $'descriere=Face A\nFace B' -d 'tehnologii=PHP, MySQL' --data-urlencode 'link=https://example.com/ana')"
IDP=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.proiecte_utilizatori WHERE id_utilizator = $IDA" 2>/dev/null)
IDS=$("$MYSQL" -u root -N -e "SELECT ID FROM pai_proiect.sectiuni_utilizatori WHERE id_utilizator = $IDA AND tip = 'despre'" 2>/dev/null)
verifica "user A has 3 entries and 1 project" "3 1" "$("$MYSQL" -u root -N -e "SELECT (SELECT COUNT(*) FROM pai_proiect.sectiuni_utilizatori WHERE id_utilizator = $IDA),
    (SELECT COUNT(*) FROM pai_proiect.proiecte_utilizatori WHERE id_utilizator = $IDA)" 2>/dev/null | tr '\t' ' ')"
# The pages show A's content, escaped
DESPRE=$(curl -s -c "$J6" -b "$J6" "$SITE/despre.php")
verifica "despre.php shows A's section, escaped" 2 "$(printf '%s\n' "$DESPRE" | grep -c -F -e 'Povestea &lt;i&gt;mea&lt;/i&gt;' -e 'Un text &lt;script&gt;x&lt;/script&gt;')"
verifica "… the skills as tags (empty items dropped)" 3 "$(printf '%s\n' "$DESPRE" | grep -c -E '<li>(PHP|Python|C)</li>')"
verifica "… and not Seba's About page" 0 "$(printf '%s\n' "$DESPRE" | grep -c 'img/avatar.jpg\|Povestea mea</h2>.*Seba')"
PROIECTE=$(curl -s -c "$J6" -b "$J6" "$SITE/proiecte.php")
verifica "proiecte.php shows only A's project" "1 1" "$(printf '%s\n' "$PROIECTE" | grep -c 'class="card proiect solo"') $(are "$PROIECTE" "proiect.php?id=$IDP")"
PD=$(curl -s -c "$J6" -b "$J6" "$SITE/proiect.php?id=$IDP")
verifica "proiect.php shows the points and the link (noopener)" 3 "$(printf '%s\n' "$PD" | grep -c -E '<li>Face (A|B)</li>|href="https://example.com/ana" target="_blank" rel="noopener noreferrer"')"
verifica "proiect.php?id=1 (Seba's project) is not found for A" 404 "$(cod -c "$J6" -b "$J6" "$SITE/proiect.php?id=1")"
verifica "user B can't open A's project" 404 "$(cod -c "$J7" -b "$J7" "$SITE/proiect.php?id=$IDP")"
CV=$(curl -s -c "$J6" -b "$J6" "$SITE/cv.php")
verifica "cv.php has A's name, experience points and project" 4 "$(printf '%s\n' "$CV" | grep -c -E '<h1>Ana Test</h1>|<li>Punct (unu|doi)</li>|<strong>Proiect Ana</strong>')"
CONTACT=$(curl -s -c "$J6" -b "$J6" "$SITE/contact.php")
verifica "contact.php has A's e-mail, phone and GitHub" 3 "$(printf '%s\n' "$CONTACT" | grep -c -E 'class="card contact-card" href="(mailto:ana@example.com|tel:\+40700000000|https://github.com/ana-test)"')"
verifica "… and not Seba's" 0 "$(printf '%s\n' "$CONTACT" | grep -c 'seba-dvd')"
verifica "user B's pages stay empty" "0 0" "$(curl -s -c "$J7" -b "$J7" "$SITE/despre.php" | grep -c 'Povestea &lt;i') $(curl -s -c "$J7" -b "$J7" "$SITE/proiecte.php" | grep -c 'Proiect Ana')"
# Edit and delete: only the owner
TCB=$(curl -s -c "$J7" -b "$J7" "$SITE/continut.php" | grep -o 'name="csrf" value="[^"]*"' | head -1 | cut -d'"' -f4)
continut "$J7" -d actiune=salveaza_proiect -d "csrf=$TCB" -d "id=$IDP" -d titlu=Furat >/dev/null
continut "$J7" -d actiune=sterge_sectiune -d "csrf=$TCB" -d "id=$IDS" >/dev/null
verifica "user B can't change or delete A's entries (IDs sent anyway)" "Proiect Ana 1" \
    "$("$MYSQL" -u root -N -e "SELECT titlu, (SELECT COUNT(*) FROM pai_proiect.sectiuni_utilizatori WHERE ID = $IDS) FROM pai_proiect.proiecte_utilizatori WHERE ID = $IDP" 2>/dev/null | tr '\t' ' ')"
verifica "user B does not get A's entry in the edit form" 0 "$(curl -s -c "$J7" -b "$J7" "$SITE/continut.php?sectiune=$IDS" | grep -c 'mea&lt;/i')"
verifica "A edits the project" 303 "$(continut "$J6" -d actiune=salveaza_proiect -d "csrf=$TC" -d "id=$IDP" -d 'titlu=Proiect Ana 2')"
verifica "A deletes the About section" 303 "$(continut "$J6" -d actiune=sterge_sectiune -d "csrf=$TC" -d "id=$IDS")"
verifica "… the project has the new title and the section is gone" "Proiect Ana 2 0" \
    "$("$MYSQL" -u root -N -e "SELECT titlu, (SELECT COUNT(*) FROM pai_proiect.sectiuni_utilizatori WHERE ID = $IDS) FROM pai_proiect.proiecte_utilizatori WHERE ID = $IDP" 2>/dev/null | tr '\t' ' ')"
verifica "the admin's pages are unchanged for a visitor" 1 "$(are "$(curl -s "$SITE/despre.php")" 'img/avatar.jpg')"

# Deleting the account removes its site (ON DELETE CASCADE)
"$MYSQL" -u root -e "DELETE FROM pai_proiect.users WHERE user = '$UA'" 2>/dev/null
verifica "deleting the account removes its profile, places, entries and projects" "0 0 0 0" \
    "$("$MYSQL" -u root -N -e "SELECT (SELECT COUNT(*) FROM pai_proiect.profiluri WHERE id_utilizator = $IDA),
        (SELECT COUNT(*) FROM pai_proiect.locuri_utilizatori WHERE id_utilizator = $IDA),
        (SELECT COUNT(*) FROM pai_proiect.sectiuni_utilizatori WHERE id_utilizator = $IDA),
        (SELECT COUNT(*) FROM pai_proiect.proiecte_utilizatori WHERE id_utilizator = $IDA)" 2>/dev/null | tr '\t' ' ')"
verifica "… and its session is logged out" "303 login.php" \
    "$(curl -s -c "$J6" -b "$J6" -o /dev/null -w '%{http_code} %{redirect_url}' "$SITE/profil.php" | sed 's#http[^ ]*/##')"
"$MYSQL" -u root -e "DELETE FROM pai_proiect.users WHERE user = '$UB'" 2>/dev/null
rm -f "$J6" "$J7"

echo
echo "Passed: $TRECUTE   Failed: $PICATE"
[ "$PICATE" -eq 0 ]
