<?php
/**
 * "My content": an ordinary account fills in its own About, Projects and CV pages.
 * Five kinds of entries, each with an add/edit form and a list with Edit / Delete:
 *   despre (About sections), experienta and educatie (CV), competenta (skill groups),
 *   and the projects (their own table).
 *
 * Same rules as profil.php and the places on the map:
 * - only for logged-in accounts that are not admins;
 * - every change is a POST with the CSRF token, then a redirect (Post/Redirect/Get);
 * - the owner is the session's account; every query has it in the WHERE, so the ID
 *   of someone else's entry changes or deletes nothing;
 * - lengths are checked here and by the columns; links must be http(s);
 * - everything is shown as text (e()), never as HTML.
 */
require_once __DIR__ . '/includes/functii.php';
require_once __DIR__ . '/includes/limba.php';
$paginaUtilizator = true;
$accesFaraCont = false;
require_once __DIR__ . '/includes/poarta.php';

if (!$siteUtilizator) {
    header('Location: index.php', true, 303);
    exit;
}

/**
 * The fields of each kind: field => [maximum length, required, type of input].
 * The labels are $t['continut_camp_<kind>_<field>'].
 */
const CAMPURI_CONTINUT = [
    'despre'     => ['titlu' => [120, true, 'text'], 'text' => [2000, true, 'textarea']],
    'experienta' => ['titlu' => [120, true, 'text'], 'subtitlu' => [160, false, 'text'],
                     'perioada' => [60, false, 'text'], 'text' => [2000, false, 'textarea']],
    'educatie'   => ['titlu' => [120, true, 'text'], 'subtitlu' => [160, false, 'text'],
                     'perioada' => [60, false, 'text'], 'text' => [2000, false, 'textarea']],
    'competenta' => ['titlu' => [120, true, 'text'], 'text' => [2000, true, 'textarea']],
    'proiect'    => ['titlu' => [120, true, 'text'], 'scurt' => [300, false, 'textarea'],
                     'descriere' => [4000, false, 'textarea'], 'tehnologii' => [300, false, 'text'],
                     'link' => [255, false, 'url']],
];

/** Remembers a message and reloads the page at the right card (Post/Redirect/Get). */
function inapoiLaContinut(string $tip, string $cheie, string $ancora): never
{
    $_SESSION['mesaj_continut'] = [$tip, $cheie];
    header('Location: continut.php#' . $ancora, true, 303);
    exit;
}

/** Reads and checks the posted fields of one kind. Returns [values, errors]. */
function citesteCampuri(string $tip, array $t): array
{
    $valori = ['subtitlu' => '', 'perioada' => '', 'text' => '', 'scurt' => '', 'descriere' => '',
               'tehnologii' => '', 'link' => ''];
    $erori = [];
    foreach (CAMPURI_CONTINUT[$tip] as $camp => [$maxim, $obligatoriu]) {
        $valoare = str_replace("\r\n", "\n", trim((string) ($_POST[$camp] ?? '')));
        $eticheta = $t['continut_camp_' . $tip . '_' . $camp];
        if ($obligatoriu && $valoare === '') {
            $erori[] = sprintf($t['eroare_continut_gol'], $eticheta);
        } elseif (mb_strlen($valoare) > $maxim) {
            $erori[] = sprintf($t['eroare_profil_lung'], $eticheta, $maxim);
        } elseif ($camp === 'link' && $valoare !== ''
                  && !(filter_var($valoare, FILTER_VALIDATE_URL) && preg_match('#^https?://[^\s]+$#i', $valoare))) {
            $erori[] = sprintf($t['eroare_profil_link'], $eticheta);
        }
        $valori[$camp] = $valoare;
    }
    return [$valori, $erori];
}

$erori = [];
$tipEroare = null;                                 // which card the errors belong to
$mesaj = $_SESSION['mesaj_continut'] ?? null;
unset($_SESSION['mesaj_continut']);

// The entry in a form: ?sectiune=ID or ?proiect=ID opens it for editing
$editat = ['tip' => null, 'ID' => null, 'valori' => []];
$idSectiune = filter_input(INPUT_GET, 'sectiune', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$idProiect = filter_input(INPUT_GET, 'proiect', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idSectiune && ($rand = gasesteSectiune($idSectiune, $idUtilizator))) {
    $editat = ['tip' => $rand['tip'], 'ID' => (int) $rand['ID'], 'valori' => $rand];
} elseif ($idProiect && ($rand = gasesteProiectUtilizator($idProiect, $idUtilizator))) {
    $editat = ['tip' => 'proiect', 'ID' => (int) $rand['ID'], 'valori' => $rand];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actiune = $_POST['actiune'] ?? '';
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    $tip = $actiune === 'salveaza_proiect' || $actiune === 'sterge_proiect' ? 'proiect' : (string) ($_POST['tip'] ?? '');

    if (!verificaCsrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $erori[] = $t['eroare_csrf'];

    } elseif ($actiune === 'salveaza_sectiune' && in_array($tip, TIPURI_SECTIUNI, true)) {
        [$valori, $erori] = citesteCampuri($tip, $t);
        if (!$erori) {
            $valori['tip'] = $tip;
            if ($id === null) {
                adaugaSectiune($idUtilizator, $valori) > 0
                    ? inapoiLaContinut('succes', 'mesaj_continut_adaugat', $tip)
                    : inapoiLaContinut('eroare', 'eroare_continut_plin', $tip);
            }
            modificaSectiune($id, $idUtilizator, $valori)
                ? inapoiLaContinut('succes', 'mesaj_continut_salvat', $tip)
                : inapoiLaContinut('eroare', 'eroare_continut_inexistent', $tip);
        }
        http_response_code(422);
        $tipEroare = $tip;
        $editat = ['tip' => $tip, 'ID' => $id, 'valori' => $valori];

    } elseif ($actiune === 'salveaza_proiect') {
        [$valori, $erori] = citesteCampuri('proiect', $t);
        if (!$erori) {
            if ($id === null) {
                adaugaProiectUtilizator($idUtilizator, $valori) > 0
                    ? inapoiLaContinut('succes', 'mesaj_continut_adaugat', 'proiect')
                    : inapoiLaContinut('eroare', 'eroare_continut_plin', 'proiect');
            }
            modificaProiectUtilizator($id, $idUtilizator, $valori)
                ? inapoiLaContinut('succes', 'mesaj_continut_salvat', 'proiect')
                : inapoiLaContinut('eroare', 'eroare_continut_inexistent', 'proiect');
        }
        http_response_code(422);
        $tipEroare = 'proiect';
        $editat = ['tip' => 'proiect', 'ID' => $id, 'valori' => $valori];

    } elseif ($actiune === 'sterge_sectiune') {
        $rand = $id !== null ? gasesteSectiune($id, $idUtilizator) : null;
        $rand !== null && stergeSectiune($id, $idUtilizator)
            ? inapoiLaContinut('succes', 'mesaj_continut_sters', $rand['tip'])
            : inapoiLaContinut('eroare', 'eroare_continut_inexistent', 'despre');

    } elseif ($actiune === 'sterge_proiect') {
        $id !== null && stergeProiectUtilizator($id, $idUtilizator)
            ? inapoiLaContinut('succes', 'mesaj_continut_sters', 'proiect')
            : inapoiLaContinut('eroare', 'eroare_continut_inexistent', 'proiect');

    } else {
        http_response_code(400);
        $erori[] = $t['eroare_continut_inexistent'];
    }
}

// Everything the user has, by kind
$intrari = [];
foreach (TIPURI_SECTIUNI as $tip) {
    $intrari[$tip] = sectiuniUtilizator($idUtilizator, $tip);
}
$intrari['proiect'] = proiecteUtilizator($idUtilizator);

$pagina = 'continut';
$scripturi = ['js/profil.js'];                     // the "Delete?" questions
require __DIR__ . '/includes/antet.php';
$token = tokenCsrf();
?>

    <main>
        <section class="card">
            <h1><?= e($t['continut_titlu_pagina']) ?></h1>
            <p><?= e($t['continut_intro']) ?></p>
            <nav class="butoane" aria-label="<?= e($t['continut_cuprins']) ?>">
                <?php foreach (CAMPURI_CONTINUT as $tip => $campuri): ?>
                    <a class="btn btn-mic btn-secundar" href="#<?= e($tip) ?>"><?= e($t['continut_tip_' . $tip]) ?></a>
                <?php endforeach; ?>
            </nav>
        </section>

        <?php if ($mesaj): ?>
            <p class="mesaj <?= e($mesaj[0]) ?>" role="status"><?= e($t[$mesaj[1]]) ?></p>
        <?php endif; ?>
        <?php if ($erori && $tipEroare === null): ?>
            <p class="mesaj eroare" role="alert"><?= e($erori[0]) ?></p>
        <?php endif; ?>

        <?php foreach (CAMPURI_CONTINUT as $tip => $campuri): ?>
            <?php
            $esteProiect = $tip === 'proiect';
            $inEditare = $editat['tip'] === $tip;
            $valori = $inEditare ? $editat['valori'] : [];
            ?>
            <section class="card continut-tip" id="<?= e($tip) ?>">
                <h2><?= e($t['continut_tip_' . $tip]) ?></h2>
                <p class="text-slab"><?= e($t['continut_ajutor_' . $tip]) ?></p>

                <?php if ($intrari[$tip]): ?>
                    <ul class="lista-continut">
                        <?php foreach ($intrari[$tip] as $rand): ?>
                            <li>
                                <span>
                                    <strong><?= e($rand['titlu']) ?></strong>
                                    <?php if (!$esteProiect && $rand['perioada'] !== ''): ?><small><?= e($rand['perioada']) ?></small><?php endif; ?>
                                </span>
                                <a class="btn btn-mic" href="continut.php?<?= $esteProiect ? 'proiect' : 'sectiune' ?>=<?= (int) $rand['ID'] ?>#<?= e($tip) ?>"><?= e($t['buton_modifica']) ?></a>
                                <form method="post" action="continut.php" data-confirmare="<?= e(sprintf($t['confirma_sterge_continut'], $rand['titlu'])) ?>">
                                    <input type="hidden" name="actiune" value="<?= $esteProiect ? 'sterge_proiect' : 'sterge_sectiune' ?>">
                                    <input type="hidden" name="id" value="<?= (int) $rand['ID'] ?>">
                                    <input type="hidden" name="csrf" value="<?= e($token) ?>">
                                    <button class="btn btn-mic btn-pericol" type="submit"><?= e($t['buton_sterge']) ?></button>
                                </form>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p><?= e($t['continut_gol']) ?></p>
                <?php endif; ?>

                <form class="formular" method="post" action="continut.php#<?= e($tip) ?>">
                    <h3><?= e($inEditare && $editat['ID'] ? $t['continut_modifica'] : $t['continut_adauga']) ?></h3>
                    <input type="hidden" name="actiune" value="<?= $esteProiect ? 'salveaza_proiect' : 'salveaza_sectiune' ?>">
                    <?php if (!$esteProiect): ?><input type="hidden" name="tip" value="<?= e($tip) ?>"><?php endif; ?>
                    <input type="hidden" name="csrf" value="<?= e($token) ?>">
                    <?php if ($inEditare && $editat['ID']): ?>
                        <input type="hidden" name="id" value="<?= (int) $editat['ID'] ?>">
                    <?php endif; ?>

                    <?php if ($erori && $tipEroare === $tip): ?>
                        <ul class="mesaj eroare" role="alert">
                            <?php foreach ($erori as $eroare): ?>
                                <li><?= e($eroare) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php foreach ($campuri as $camp => [$maxim, $obligatoriu, $tipCamp]): ?>
                        <?php $idCamp = 'c-' . $tip . '-' . $camp; ?>
                        <label for="<?= e($idCamp) ?>"><?= e($t['continut_camp_' . $tip . '_' . $camp]) ?></label>
                        <?php if ($tipCamp === 'textarea'): ?>
                            <textarea id="<?= e($idCamp) ?>" name="<?= e($camp) ?>" rows="4" maxlength="<?= $maxim ?>"<?= $obligatoriu ? ' required' : '' ?>><?= e($valori[$camp] ?? '') ?></textarea>
                        <?php else: ?>
                            <input id="<?= e($idCamp) ?>" name="<?= e($camp) ?>" type="<?= e($tipCamp) ?>" maxlength="<?= $maxim ?>"
                                   value="<?= e($valori[$camp] ?? '') ?>"<?= $obligatoriu ? ' required' : '' ?><?= $tipCamp === 'url' ? ' placeholder="https://"' : '' ?>>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <div class="butoane">
                        <button class="btn" type="submit"><?= e($t['buton_salveaza']) ?></button>
                        <?php if ($inEditare && $editat['ID']): ?>
                            <a class="btn btn-secundar" href="continut.php#<?= e($tip) ?>"><?= e($t['buton_anuleaza']) ?></a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
        <?php endforeach; ?>
    </main>

<?php require __DIR__ . '/includes/subsol.php'; ?>
