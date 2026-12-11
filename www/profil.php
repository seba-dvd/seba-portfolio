<?php
/**
 * "My profile": an ordinary account sets up its own site here.
 * What its home page says (display name, title, description, information) and how
 * the whole site looks for it: theme (8 ready-made ones), two colours, font, corners,
 * background pattern and text size. js/profil.js shows the choices live, before saving;
 * only the server's checks decide what is stored.
 *
 * - Only for logged-in accounts that are not admins (the admin has the portfolio).
 * - One form with the CSRF token; every field is checked against a whitelist or a
 *   length, and the database has the same rules (CHECK, ENUM) as a second wall.
 * - The account is the session's one (includes/poarta.php), never a value from the form.
 * - After saving: redirect + a message in the session (Post/Redirect/Get).
 */
require_once __DIR__ . '/includes/functii.php';
require_once __DIR__ . '/includes/limba.php';
$paginaUtilizator = true;
$accesFaraCont = false;                            // always needs an account, even on the course site
require_once __DIR__ . '/includes/poarta.php';
require_once __DIR__ . '/includes/poze.php';

if (!$siteUtilizator) {
    header('Location: index.php', true, 303);       // the admin's site is the portfolio itself
    exit;
}

/** The allowed values of the choice fields: field => [value => dictionary key]. */
const ALEGERI_PROFIL = [
    'tema'    => ['mint' => 'profil_tema_mint', 'cyber' => 'profil_tema_cyber', 'ocean' => 'profil_tema_ocean',
                  'apus' => 'profil_tema_apus', 'padure' => 'profil_tema_padure', 'roz' => 'profil_tema_roz',
                  'noapte' => 'profil_tema_noapte', 'hartie' => 'profil_tema_hartie'],
    'font'    => ['sans' => 'profil_font_sans', 'mono' => 'profil_font_mono', 'serif' => 'profil_font_serif'],
    'colturi' => ['rotunde' => 'profil_colturi_rotunde', 'drepte' => 'profil_colturi_drepte'],
    'fundal'  => ['grila' => 'profil_fundal_grila', 'puncte' => 'profil_fundal_puncte',
                  'simplu' => 'profil_fundal_simplu', 'gradient' => 'profil_fundal_gradient'],
    'text'    => ['normal' => 'profil_text_normal', 'mare' => 'profil_text_mare', 'foarte_mare' => 'profil_text_foarte_mare'],
];

/** The two colours each theme suggests: picking a theme fills the colour fields (js/profil.js). */
const CULORI_TEME = [
    'mint'   => ['#0f766e', '#f59e0b'], 'cyber' => ['#39ff14', '#00e5ff'], 'ocean'  => ['#0369a1', '#06b6d4'],
    'apus'   => ['#ea580c', '#db2777'], 'padure' => ['#4ade80', '#facc15'], 'roz'   => ['#be185d', '#8b5cf6'],
    'noapte' => ['#a78bfa', '#f472b6'], 'hartie' => ['#8a5a2b', '#b45309'],
];

/** Each theme's own page and box colours: the starting point of the "my own colours" pickers. */
const FUNDALURI_TEME = [
    'mint'   => ['#f4f8f6', '#ffffff'], 'cyber' => ['#0d1117', '#161b22'], 'ocean'  => ['#f0f6fb', '#ffffff'],
    'apus'   => ['#fff6ef', '#fffdfb'], 'padure' => ['#0f1a14', '#16241c'], 'roz'   => ['#fdf2f6', '#ffffff'],
    'noapte' => ['#120f1f', '#1c1830'], 'hartie' => ['#f7f3ea', '#fffdf8'],
];

/** The text fields and their maximum length (same as the columns in sql/schema.sql). */
const TEXTE_PROFIL = ['nume_afisat' => 60, 'titlu' => 120, 'descriere' => 2000, 'informatii' => 2000,
                      'locatie' => 80];

/** The links: empty, or a full http(s) address (never javascript: or data:). */
const LINKURI_PROFIL = ['github' => 200, 'linkedin' => 200, 'site' => 200];

/** An http(s) address of at most $maxim characters, or null. */
function adresaWeb(string $text, int $maxim): ?string
{
    return (mb_strlen($text) <= $maxim && filter_var($text, FILTER_VALIDATE_URL)
        && preg_match('#^https?://[^\s]+$#i', $text)) ? $text : null;
}

$erori = [];
$valori = $profil;
$mesaj = $_SESSION['mesaj_profil'] ?? null;
unset($_SESSION['mesaj_profil']);

$actiune = $_POST['actiune'] ?? 'profil';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verificaCsrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    $erori[] = $t['eroare_csrf'];

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $actiune === 'poza') {
    // A new photo: checked and drawn again by includes/poze.php, then the old file goes
    $rezultat = salveazaPozaIncarcata($_FILES['poza'] ?? null);
    if (is_array($rezultat)) {
        http_response_code(422);
        $erori[] = $t[$rezultat['eroare']];
    } else {
        $veche = $profil['poza'];
        seteazaPoza($idUtilizator, $rezultat);
        stergeFisierPoza($veche);
        $_SESSION['mesaj_profil'] = 'mesaj_poza_salvata';
        header('Location: profil.php#poza', true, 303);
        exit;
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $actiune === 'sterge_poza') {
    seteazaPoza($idUtilizator, null);
    stergeFisierPoza($profil['poza']);
    $_SESSION['mesaj_profil'] = 'mesaj_poza_stearsa';
    header('Location: profil.php#poza', true, 303);
    exit;

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (TEXTE_PROFIL as $camp => $maxim) {
        // \r\n from the browser becomes \n; the text is shown with e() + nl2br, never as HTML
        $valori[$camp] = str_replace("\r\n", "\n", trim((string) ($_POST[$camp] ?? '')));
        if (mb_strlen($valori[$camp]) > $maxim) {
            $erori[] = sprintf($t['eroare_profil_lung'], $t['profil_' . $camp], $maxim);
        }
    }

    // Contact details: each one is empty or valid
    $valori['email'] = trim((string) ($_POST['email'] ?? ''));
    if ($valori['email'] !== '' && (mb_strlen($valori['email']) > 120 || !filter_var($valori['email'], FILTER_VALIDATE_EMAIL))) {
        $erori[] = $t['eroare_profil_email'];
    }
    $valori['telefon'] = trim((string) ($_POST['telefon'] ?? ''));
    if (!preg_match('/^[0-9 +().\-]{0,30}$/', $valori['telefon'])) {
        $erori[] = $t['eroare_profil_telefon'];
    }
    foreach (LINKURI_PROFIL as $camp => $maxim) {
        $valori[$camp] = trim((string) ($_POST[$camp] ?? ''));
        if ($valori[$camp] !== '' && adresaWeb($valori[$camp], $maxim) === null) {
            $erori[] = sprintf($t['eroare_profil_link'], $t['profil_' . $camp]);
        }
    }

    foreach (['culoare', 'culoare2'] as $camp) {
        $culoare = strtolower(trim((string) ($_POST[$camp] ?? '')));
        if (preg_match('/^#[0-9a-f]{6}$/', $culoare)) {
            $valori[$camp] = $culoare;
        } else {
            $erori[] = $t['eroare_profil_culoare'];
        }
    }
    // The page and box colours: the theme's own, unless "my own colours" is ticked
    if (isset($_POST['culori_proprii'])) {
        foreach (['culoare_fundal', 'culoare_card'] as $camp) {
            $culoare = strtolower(trim((string) ($_POST[$camp] ?? '')));
            if (preg_match('/^#[0-9a-f]{6}$/', $culoare)) {
                $valori[$camp] = $culoare;
            } else {
                $erori[] = $t['eroare_profil_culoare'];
            }
        }
    } else {
        $valori['culoare_fundal'] = $valori['culoare_card'] = null;
    }

    foreach (ALEGERI_PROFIL as $camp => $optiuni) {
        $valoare = $_POST[$camp] ?? '';
        if (is_string($valoare) && isset($optiuni[$valoare])) {
            $valori[$camp] = $valoare;
        } else {
            $erori[] = $t['eroare_profil_alegere'];
            break;                                  // one message is enough
        }
    }

    if (!$erori) {
        salveazaProfil($idUtilizator, $valori);
        $_SESSION['mesaj_profil'] = 'mesaj_profil_salvat';
        header('Location: profil.php', true, 303);
        exit;
    }
    http_response_code(422);
}

$pagina = 'profil';
$scripturi = ['js/profil.js'];                     // the live preview
require __DIR__ . '/includes/antet.php';
$token = tokenCsrf();
?>

    <main>
        <section class="card">
            <h1><?= e($t['profil_titlu_pagina']) ?></h1>
            <p><?= e($t['profil_intro']) ?></p>
        </section>

        <?php if ($mesaj): ?>
            <p class="mesaj succes" role="status"><?= e($t[$mesaj]) ?></p>
        <?php endif; ?>

        <!-- ===== The photo: its own small forms (multipart), separate from the profile ===== -->
        <section class="card poza-profil" id="poza">
            <h2><?= e($t['profil_poza']) ?></h2>
            <div class="poza-rand">
                <?php if ($profil['poza']): ?>
                    <img class="profil-poza" src="poza.php?v=<?= e(substr($profil['poza'], 0, 8)) ?>" alt="<?= e($t['profil_poza_alt']) ?>" width="120" height="120">
                <?php else: ?>
                    <span class="profil-poza avatar-initiala avatar-mare" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($numeSite, 0, 1))) ?></span>
                <?php endif; ?>
                <div>
                    <?php if (pozeDisponibile()): ?>
                        <form class="formular" method="post" action="profil.php" enctype="multipart/form-data">
                            <input type="hidden" name="actiune" value="poza">
                            <input type="hidden" name="csrf" value="<?= e($token) ?>">
                            <label for="profil-poza-fisier"><?= e($t['profil_poza_alege']) ?></label>
                            <input id="profil-poza-fisier" name="poza" type="file" accept="image/jpeg,image/png,image/webp" required
                                   aria-describedby="profil-poza-ajutor">
                            <small id="profil-poza-ajutor"><?= e($t['profil_poza_ajutor']) ?></small>
                            <button class="btn" type="submit"><?= e($t['buton_incarca_poza']) ?></button>
                        </form>
                    <?php else: ?>
                        <p class="text-slab"><?= e($t['eroare_poza_indisponibila']) ?></p>
                    <?php endif; ?>
                    <?php if ($profil['poza']): ?>
                        <form method="post" action="profil.php" data-confirmare="<?= e($t['confirma_sterge_poza']) ?>">
                            <input type="hidden" name="actiune" value="sterge_poza">
                            <input type="hidden" name="csrf" value="<?= e($token) ?>">
                            <button class="btn btn-mic btn-pericol" type="submit"><?= e($t['buton_sterge_poza']) ?></button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <form class="card formular formular-profil" method="post" action="profil.php">
            <input type="hidden" name="actiune" value="profil">
            <input type="hidden" name="csrf" value="<?= e($token) ?>">

            <?php if ($erori): ?>
                <ul class="mesaj eroare" role="alert">
                    <?php foreach ($erori as $eroare): ?>
                        <li><?= e($eroare) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h2><?= e($t['profil_sectiune_continut']) ?></h2>

            <label for="profil-nume"><?= e($t['profil_nume_afisat']) ?></label>
            <input id="profil-nume" name="nume_afisat" type="text" maxlength="60" value="<?= e($valori['nume_afisat']) ?>"
                   placeholder="<?= e($utilizator) ?>">

            <label for="profil-titlu"><?= e($t['profil_titlu']) ?></label>
            <input id="profil-titlu" name="titlu" type="text" maxlength="120" value="<?= e($valori['titlu']) ?>"
                   placeholder="<?= e($t['profil_titlu_exemplu']) ?>">

            <label for="profil-descriere"><?= e($t['profil_descriere']) ?></label>
            <textarea id="profil-descriere" name="descriere" rows="6" maxlength="2000"><?= e($valori['descriere']) ?></textarea>

            <label for="profil-informatii"><?= e($t['profil_informatii']) ?></label>
            <textarea id="profil-informatii" name="informatii" rows="5" maxlength="2000" aria-describedby="profil-informatii-ajutor"><?= e($valori['informatii']) ?></textarea>
            <small id="profil-informatii-ajutor"><?= e($t['profil_informatii_ajutor']) ?></small>

            <h2><?= e($t['profil_sectiune_contact']) ?></h2>
            <p class="text-slab"><?= e($t['profil_contact_ajutor']) ?></p>

            <label for="profil-email"><?= e($t['profil_email']) ?></label>
            <input id="profil-email" name="email" type="email" maxlength="120" value="<?= e($valori['email']) ?>" autocomplete="email">

            <label for="profil-telefon"><?= e($t['profil_telefon']) ?></label>
            <input id="profil-telefon" name="telefon" type="tel" maxlength="30" value="<?= e($valori['telefon']) ?>" autocomplete="tel">

            <label for="profil-locatie"><?= e($t['profil_locatie']) ?></label>
            <input id="profil-locatie" name="locatie" type="text" maxlength="80" value="<?= e($valori['locatie']) ?>">

            <?php foreach (LINKURI_PROFIL as $camp => $maxim): ?>
                <label for="profil-<?= e($camp) ?>"><?= e($t['profil_' . $camp]) ?></label>
                <input id="profil-<?= e($camp) ?>" name="<?= e($camp) ?>" type="url" maxlength="<?= $maxim ?>" value="<?= e($valori[$camp]) ?>"
                       placeholder="https://">
            <?php endforeach; ?>

            <h2><?= e($t['profil_sectiune_design']) ?></h2>

            <p class="text-slab" id="previzualizare-nota"><?= e($t['profil_previzualizare']) ?></p>

            <fieldset class="alegeri alegeri-teme">
                <legend><?= e($t['profil_tema']) ?></legend>
                <?php foreach (ALEGERI_PROFIL['tema'] as $valoare => $cheie): ?>
                    <label class="alegere tema-mostra mostra-<?= e($valoare) ?>">
                        <input type="radio" name="tema" value="<?= e($valoare) ?>"
                               data-culoare="<?= e(CULORI_TEME[$valoare][0]) ?>" data-culoare2="<?= e(CULORI_TEME[$valoare][1]) ?>"
                               data-fundal="<?= e(FUNDALURI_TEME[$valoare][0]) ?>" data-card="<?= e(FUNDALURI_TEME[$valoare][1]) ?>"<?= $valori['tema'] === $valoare ? ' checked' : '' ?>>
                        <span class="mostra" aria-hidden="true"></span>
                        <?= e($t[$cheie]) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <div class="culori">
                <div>
                    <label for="profil-culoare"><?= e($t['profil_culoare']) ?></label>
                    <input id="profil-culoare" name="culoare" type="color" value="<?= e($valori['culoare']) ?>">
                </div>
                <div>
                    <label for="profil-culoare2"><?= e($t['profil_culoare2']) ?></label>
                    <input id="profil-culoare2" name="culoare2" type="color" value="<?= e($valori['culoare2']) ?>">
                </div>
            </div>

            <!-- The page and box colours: off = the theme's own. The text colour follows automatically. -->
            <label class="alegere bifa">
                <input type="checkbox" name="culori_proprii" id="culori-proprii" value="1"<?= $valori['culoare_fundal'] !== null ? ' checked' : '' ?>>
                <?= e($t['profil_culori_proprii']) ?>
            </label>
            <div class="culori" id="culori-fundal">
                <div>
                    <label for="profil-culoare-fundal"><?= e($t['profil_culoare_fundal']) ?></label>
                    <input id="profil-culoare-fundal" name="culoare_fundal" type="color"
                           value="<?= e($valori['culoare_fundal'] ?? FUNDALURI_TEME[$valori['tema']][0]) ?>">
                </div>
                <div>
                    <label for="profil-culoare-card"><?= e($t['profil_culoare_card']) ?></label>
                    <input id="profil-culoare-card" name="culoare_card" type="color"
                           value="<?= e($valori['culoare_card'] ?? FUNDALURI_TEME[$valori['tema']][1]) ?>">
                </div>
            </div>
            <small><?= e($t['profil_culori_proprii_ajutor']) ?></small>

            <?php foreach (array_slice(ALEGERI_PROFIL, 1, null, true) as $camp => $optiuni): ?>
                <fieldset class="alegeri">
                    <legend><?= e($t['profil_' . $camp]) ?></legend>
                    <?php foreach ($optiuni as $valoare => $cheie): ?>
                        <label class="alegere">
                            <input type="radio" name="<?= e($camp) ?>" value="<?= e($valoare) ?>"<?= $valori[$camp] === $valoare ? ' checked' : '' ?>>
                            <?= e($t[$cheie]) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>

            <div class="butoane">
                <button class="btn" type="submit"><?= e($t['buton_salveaza']) ?></button>
                <a class="btn btn-secundar" href="index.php"><?= e($t['profil_vezi_site']) ?></a>
            </div>
        </form>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
