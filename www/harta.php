<?php
/**
 * The protected page: only for logged-in users (includes/auth.php), unless
 * config.php has 'harta_publica' => true (the public site): then anyone sees it.
 * A map with one marker per row of the points table, the travel progress (level, XP,
 * achievements: includes/progres.php), an explore bar to jump from place to place,
 * and the same places as a list.
 *
 * An ordinary account (not an admin) also has its OWN places (table locuri_utilizatori):
 * it can add them (a click on the map fills in the coordinates) or delete them.
 * On the course site it sees the admin's places too (the brief's map); on a private
 * site ('site_privat') only its own.
 * Every change is a POST with the CSRF token, followed by a redirect (Post/Redirect/Get);
 * the owner is always the session's account, never a value from the form.
 *
 * The map provider is set in includes/config.php:
 *   'demo'   → Leaflet + OpenStreetMap, no key needed (default)
 *   'google' → Google Maps, needs a key with billing; without a key we fall back to demo
 */
require_once __DIR__ . '/includes/functii.php';
require_once __DIR__ . '/includes/limba.php';
require_once __DIR__ . '/includes/db.php';
// The public-map switch opens the map to visitors, except on a private site
$accesFaraCont = hartaPublica() && !sitePrivat();
$paginaUtilizator = true;                          // an ordinary account sees its own places here
require_once __DIR__ . '/includes/poarta.php';     // sets $utilizator, $idUtilizator, $siteUtilizator
require_once __DIR__ . '/includes/leaflet.php';    // LEAFLET: demo mode, and the fallback if Google refuses the key
require_once __DIR__ . '/includes/progres.php';

// ===== The user's own places: add / delete =====
$eroriLoc = [];
$locNou = ['lat' => '', 'long' => '', 'description' => ''];
$mesajLoc = $_SESSION['mesaj_harta'] ?? null;      // [type, dictionary key], shown once
unset($_SESSION['mesaj_harta']);

/** Remembers a message and reloads the map (Post/Redirect/Get). */
function inapoiLaHarta(string $tip, string $cheie): never
{
    $_SESSION['mesaj_harta'] = [$tip, $cheie];
    header('Location: harta.php#locurile-mele', true, 303);
    exit;
}

if ($siteUtilizator && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $actiune = $_POST['actiune'] ?? '';
    if (!verificaCsrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $eroriLoc[] = $t['eroare_csrf'];
    } elseif ($actiune === 'adauga_loc') {
        $lat = coordonata($_POST['lat'] ?? null, 90);
        $lng = coordonata($_POST['long'] ?? null, 180);
        $descriere = trim((string) ($_POST['description'] ?? ''));
        if ($lat === null) {
            $eroriLoc[] = $t['eroare_lat'];
        }
        if ($lng === null) {
            $eroriLoc[] = $t['eroare_long'];
        }
        if ($descriere === '' || mb_strlen($descriere) > 255) {
            $eroriLoc[] = $t['eroare_descriere'];
        }
        if (!$eroriLoc) {
            adaugaLocPropriu($idUtilizator, $lat, $lng, $descriere) > 0
                ? inapoiLaHarta('succes', 'mesaj_loc_adaugat')
                : inapoiLaHarta('eroare', 'eroare_locuri_pline');
        }
        http_response_code(422);                    // the form comes back with the errors
        $locNou = ['lat' => (string) ($_POST['lat'] ?? ''), 'long' => (string) ($_POST['long'] ?? ''),
                   'description' => $descriere];
    } elseif ($actiune === 'sterge_loc') {
        $idLoc = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        // stergeLocPropriu() also checks the owner: someone else's ID deletes nothing
        $idLoc && stergeLocPropriu($idLoc, $idUtilizator)
            ? inapoiLaHarta('succes', 'mesaj_loc_sters')
            : inapoiLaHarta('eroare', 'eroare_loc_inexistent');
    }
}

$locuriProprii = $siteUtilizator ? locurileUtilizatorului($idUtilizator) : [];
// On the map their IDs move up by a constant, so they can't clash with the IDs of points
// (progres.php keys the distances by ID). Forms keep using the real IDs.
$puncteHarta = array_map(fn(array $p) => ['ID' => (int) $p['ID'] + 2_000_000_000] + $p, $locuriProprii);
$puncte = ($siteUtilizator && sitePrivat()) ? $puncteHarta : array_merge(toatePunctele(), $puncteHarta);
$progres = progresCalatorii($puncte);

$config = configuratie();
$cheieGoogle = trim((string) ($config['google_maps_cheie'] ?? ''));
$furnizor = (($config['harta_furnizor'] ?? 'demo') === 'google' && $cheieGoogle !== '') ? 'google' : 'demo';

// What js/harta.js needs, as JSON. Coordinates become numbers; the descriptions stay
// text and are shown with textContent, never as HTML.
$dateHarta = [
    'furnizor' => $furnizor,
    'alegeLoc' => $siteUtilizator,                 // a click on the map fills in the form below it
    'leaflet'  => LEAFLET,
    'puncte'   => array_map(fn(array $p) => [
        'lat'       => (float) $p['lat'],
        'lng'       => (float) $p['long'],
        'descriere' => $p['description'],
        'distanta_km' => $progres['distante'][(int) $p['ID']],
    ], $puncte),
];

$pagina = 'harta';
if ($furnizor === 'demo') {
    $stiluri = [['href' => LEAFLET['css'], 'integrity' => LEAFLET['css_hash']]];
    $scripturi = [
        ['src' => LEAFLET['js'], 'integrity' => LEAFLET['js_hash']],
        'js/harta.js',
    ];
} else {
    // Google's loader changes over time, so it can't have an SRI hash.
    // js/harta.js comes first: it defines the callback the loader calls.
    $scripturi = [
        'js/harta.js',
        ['src' => 'https://maps.googleapis.com/maps/api/js?key=' . urlencode($cheieGoogle)
                  . '&loading=async&callback=pornesteHartaGoogle&language=' . LIMBA,
         'async' => true],
    ];
}
require __DIR__ . '/includes/antet.php';
?>

    <main>
        <section class="card harta-antet">
            <div>
                <h1><?= e($utilizator !== null ? sprintf($t['bun_venit'], $siteUtilizator ? $numeSite : $utilizator) : $t['harta_titlu']) ?></h1>
                <p><?= e($siteUtilizator ? $t['harta_intro_utilizator'] : $t['harta_intro']) ?></p>
            </div>
            <?php if ($utilizator !== null): ?>
                <div class="butoane">
                    <?php if (esteAdmin($utilizator)): ?>
                        <a class="btn btn-cyber" href="admin.php"><?= e($t['admin_link']) ?></a>
                    <?php endif; ?>
                    <a class="btn" href="logout.php?token=<?= e(tokenCsrf()) ?>"><?= e($t['iesire']) ?></a>
                </div>
            <?php endif; ?>
        </section>

        <section class="card hud" aria-labelledby="titlu-progres">
            <div class="hud-sus">
                <div class="nivel-insigna" aria-hidden="true"><?= e((string) $progres['nivel']) ?></div>
                <div class="hud-xp">
                    <h2 id="titlu-progres"><?= e(sprintf($t['progres_nivel'], $progres['nivel'])) ?></h2>
                    <progress class="bara-xp" max="<?= e((string) $progres['xp_pe_nivel']) ?>" value="<?= e((string) $progres['xp_in_nivel']) ?>"
                              aria-label="<?= e($t['progres_xp_eticheta']) ?>"></progress>
                    <p class="text-slab"><?= e(sprintf($t['progres_xp'], $progres['xp_in_nivel'], $progres['xp_pe_nivel'], $progres['nivel'] + 1)) ?></p>
                </div>
                <ul class="hud-contoare">
                    <li><strong><?= e((string) $progres['numar']) ?></strong> <?= e($t['progres_locuri']) ?></li>
                    <li><strong><?= e((string) $progres['max_km']) ?> km</strong> <?= e($t['progres_km']) ?></li>
                    <li><strong><?= e($progres['deblocate'] . ' / ' . count($progres['realizari'])) ?></strong> <?= e($t['progres_realizari']) ?></li>
                    <li><strong><?= e((string) $progres['xp']) ?> XP</strong> <?= e($t['progres_xp_total']) ?></li>
                </ul>
            </div>

            <h3><?= e($t['realizari_titlu']) ?></h3>
            <ul class="grid-realizari">
                <?php foreach ($progres['realizari'] as $realizare): ?>
                    <li class="realizare<?= $realizare['deblocat'] ? '' : ' blocata' ?>">
                        <span class="realizare-icon" aria-hidden="true"><?= e($realizare['icon']) ?></span>
                        <span>
                            <strong><?= e($t['realizare_' . $realizare['cheie']]) ?></strong>
                            <small><?= e($t['realizare_' . $realizare['cheie'] . '_text']) ?></small>
                            <small class="stare"><?= e($realizare['deblocat'] ? $t['realizare_deblocata'] : $t['realizare_blocata']) ?></small>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card harta-card">
            <div id="harta" class="harta-mare" role="region" aria-label="<?= e($t['harta_eticheta']) ?>"></div>
            <?php if ($puncte): ?>
                <!-- Shown by js/harta.js: without JavaScript there is nothing to move -->
                <div class="explorare" id="explorare" tabindex="0" hidden
                     aria-label="<?= e($t['explorare_eticheta']) ?>"
                     data-text-pozitie="<?= e($t['explorare_pozitie']) ?>"
                     data-text-distanta="<?= e($t['explorare_distanta']) ?>"
                     data-text-acasa="<?= e($t['explorare_acasa']) ?>"
                     data-text-start="<?= e($t['explorare_start']) ?>">
                    <button type="button" class="btn btn-mic" id="explorare-inapoi" aria-label="<?= e($t['explorare_inapoi']) ?>">◀</button>
                    <div class="explorare-info" aria-live="polite">
                        <small id="explorare-pozitie"></small>
                        <strong id="explorare-nume"></strong>
                        <small id="explorare-distanta"></small>
                    </div>
                    <button type="button" class="btn btn-mic" id="explorare-inainte" aria-label="<?= e($t['explorare_inainte']) ?>">▶</button>
                </div>
            <?php endif; ?>
            <?php if ($furnizor === 'demo'): ?>
                <p class="harta-nota"><?= e($t['harta_demo']) ?></p>
            <?php endif; ?>
            <script id="date-harta" type="application/json"><?= json_encode($dateHarta, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
        </section>

        <?php if ($siteUtilizator): ?>
            <?php $token = tokenCsrf(); ?>
            <section class="card" id="locurile-mele">
                <h2><?= e($t['locuri_mele_titlu']) ?></h2>

                <?php if ($mesajLoc): ?>
                    <p class="mesaj <?= e($mesajLoc[0]) ?>" role="status"><?= e($t[$mesajLoc[1]]) ?></p>
                <?php endif; ?>
                <?php if ($eroriLoc): ?>
                    <ul class="mesaj eroare" role="alert">
                        <?php foreach ($eroriLoc as $eroare): ?>
                            <li><?= e($eroare) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form class="formular formular-loc" method="post" action="harta.php#locurile-mele">
                    <input type="hidden" name="actiune" value="adauga_loc">
                    <input type="hidden" name="csrf" value="<?= e($token) ?>">
                    <p class="text-slab"><?= e(sprintf($t['locuri_mele_ajutor'], MAX_LOCURI_PROPRII)) ?></p>

                    <label for="loc-lat"><?= e($t['camp_lat']) ?></label>
                    <input id="loc-lat" name="lat" type="text" inputmode="decimal" value="<?= e($locNou['lat']) ?>" required>

                    <label for="loc-long"><?= e($t['camp_long']) ?></label>
                    <input id="loc-long" name="long" type="text" inputmode="decimal" value="<?= e($locNou['long']) ?>" required>

                    <label for="loc-descriere"><?= e($t['camp_descriere']) ?></label>
                    <input id="loc-descriere" name="description" type="text" maxlength="255" value="<?= e($locNou['description']) ?>" required>

                    <button class="btn" type="submit"><?= e($t['buton_adauga_loc']) ?></button>
                </form>

                <?php if ($locuriProprii): ?>
                    <ul class="lista-locuri">
                        <?php foreach ($locuriProprii as $punct): ?>
                            <li>
                                <span class="punct vizitat"></span>
                                <span><?= e($punct['description']) ?></span>
                                <small><?= e($punct['lat']) ?>, <?= e($punct['long']) ?></small>
                                <form method="post" action="harta.php#locurile-mele" data-confirmare="<?= e(sprintf($t['confirma_sterge_loc'], $punct['description'])) ?>">
                                    <input type="hidden" name="actiune" value="sterge_loc">
                                    <input type="hidden" name="id" value="<?= e((string) $punct['ID']) ?>">
                                    <input type="hidden" name="csrf" value="<?= e($token) ?>">
                                    <button class="btn btn-mic btn-pericol" type="submit"><?= e($t['buton_sterge']) ?></button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p><?= e($t['locuri_mele_gol']) ?></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
        <?php if (!$siteUtilizator || !sitePrivat()): ?>
        <section class="card">
            <h2><?= e($t['harta_locuri']) ?></h2>
            <?php if ($puncte): ?>
                <ul class="lista-locuri">
                    <?php foreach ($puncte as $punct): ?>
                        <li>
                            <span class="punct vizitat"></span>
                            <span><?= e($punct['description']) ?></span>
                            <small><?= e($punct['lat']) ?>, <?= e($punct['long']) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p><?= e($t['harta_gol']) ?></p>
            <?php endif; ?>
        </section>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
