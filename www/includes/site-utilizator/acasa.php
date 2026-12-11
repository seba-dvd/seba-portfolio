<?php
/**
 * A user's own home page (index.php): the same calm column as the admin's,
 * with the greeting typed out, the title, the description and the social links.
 * Required after includes/antet.php ($profil, $numeSite, $idUtilizator).
 */
$salut = sprintf($t['utilizator_salut_scurt'], $numeSite);
$profilGol = $profil['titlu'] === '' && $profil['descriere'] === '' && !sectiuniUtilizator($idUtilizator, 'despre')
    && !proiecteUtilizator($idUtilizator);
?>

    <main class="acasa">
        <h1 class="scris">
            <span class="vizual-ascuns"><?= e($salut) ?></span>
            <span class="scris-text" aria-hidden="true"><?= e($salut) ?></span><span class="cursor" aria-hidden="true"></span>
        </h1>

        <?php if ($profil['titlu'] !== ''): ?>
            <p><strong><?= e($profil['titlu']) ?></strong></p>
        <?php endif; ?>
        <?php if ($profil['descriere'] !== ''): ?>
            <p><?= nl2br(e($profil['descriere'])) ?></p>
        <?php endif; ?>

        <?php if ($profilGol): ?>
            <section class="card">
                <h2><?= e($t['utilizator_gol_titlu']) ?></h2>
                <p><?= e($t['utilizator_gol_text']) ?></p>
                <div class="butoane">
                    <a class="btn" href="profil.php"><?= e($t['utilizator_editeaza']) ?></a>
                    <a class="btn btn-secundar" href="continut.php"><?= e($t['utilizator_adauga_continut']) ?></a>
                </div>
            </section>
        <?php endif; ?>

        <a class="link-parcurs" href="despre.php"><?= e($t['utilizator_acasa_link']) ?> <span aria-hidden="true">→</span></a>

        <?= htmlSocialeDin(contacteUtilizator($profil), $t['social_eticheta']) ?>
    </main>
