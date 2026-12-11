<?php
/**
 * The users' profile photos: upload, check, re-encode, store, delete.
 *
 * Why so careful: a file upload is the riskiest input a site takes. The rules:
 * - only JPEG, PNG or WebP, at most 2 MB and 6000 × 6000 pixels (no "decompression bombs");
 * - the type is read from the file's bytes (finfo + getimagesize), never from its name
 *   or from what the browser claims;
 * - the image is DRAWN AGAIN with GD into a new 320 × 320 JPEG: whatever else was in
 *   the file (hidden script, EXIF data such as the GPS location) does not survive;
 * - the new file gets a random name (32 hex + .jpg) chosen here, never by the user;
 * - it is stored in incarcari/, outside the web folder (www/), so the browser can't
 *   open it directly; poza.php serves it, only to its owner, as image/jpeg.
 */
require_once __DIR__ . '/db.php';

const POZA_MAX_OCTETI = 2 * 1024 * 1024;
const POZA_MAX_LATURA = 6000;
const POZA_MAX_PIXELI = 16_000_000;       // e.g. 4000 × 4000
const POZA_LATURA = 320;
const POZA_TIPURI = ['image/jpeg', 'image/png', 'image/webp'];
const MODEL_NUME_POZA = '/^[0-9a-f]{32}\.jpg$/';

/** The folder of the photos: 'dosar_incarcari' in config.php, or incarcari/ next to www/. */
function dosarPoze(): string
{
    return rtrim(configuratie()['dosar_incarcari'] ?? dirname(__DIR__, 2) . '/incarcari', '/\\');
}

/** Can the server take photos? GD draws them again; without it the upload stays off. */
function pozeDisponibile(): bool
{
    return extension_loaded('gd') && function_exists('imagecreatefromstring');
}

/** The full path of a stored photo, or null for a name that isn't one of ours. */
function caleaPozei(?string $nume): ?string
{
    return ($nume !== null && preg_match(MODEL_NUME_POZA, $nume)) ? dosarPoze() . '/' . $nume : null;
}

/** Deletes a stored photo file (a name that isn't ours is ignored). */
function stergeFisierPoza(?string $nume): void
{
    $cale = caleaPozei($nume);
    if ($cale !== null && is_file($cale)) {
        unlink($cale);
    }
}

/**
 * Checks an uploaded file ($_FILES['poza']) and stores it as a new 320 × 320 JPEG.
 * Returns the new file name, or ['eroare' => dictionary key] when it is refused.
 */
function salveazaPozaIncarcata(mixed $fisier): string|array
{
    if (!pozeDisponibile()) {
        return ['eroare' => 'eroare_poza_indisponibila'];
    }
    if (!is_array($fisier) || !isset($fisier['error'], $fisier['tmp_name'], $fisier['size'])
        || is_array($fisier['error']) || $fisier['error'] === UPLOAD_ERR_NO_FILE) {
        return ['eroare' => 'eroare_poza_lipsa'];
    }
    if ($fisier['error'] === UPLOAD_ERR_INI_SIZE || $fisier['error'] === UPLOAD_ERR_FORM_SIZE
        || $fisier['size'] > POZA_MAX_OCTETI) {
        return ['eroare' => 'eroare_poza_mare'];
    }
    if ($fisier['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($fisier['tmp_name'])) {
        return ['eroare' => 'eroare_poza_tip'];
    }

    // The type from the bytes, not from the name or the browser
    $tip = (new finfo(FILEINFO_MIME_TYPE))->file($fisier['tmp_name']);
    $dimensiuni = @getimagesize($fisier['tmp_name']);
    if (!in_array($tip, POZA_TIPURI, true) || $dimensiuni === false
        || !in_array($dimensiuni['mime'] ?? '', POZA_TIPURI, true)) {
        return ['eroare' => 'eroare_poza_tip'];
    }
    [$latime, $inaltime] = $dimensiuni;
    // Also a cap on the pixels: GD keeps about 5 bytes per pixel in memory, whatever the file size
    if ($latime < 1 || $inaltime < 1 || $latime > POZA_MAX_LATURA || $inaltime > POZA_MAX_LATURA
        || $latime * $inaltime > POZA_MAX_PIXELI) {
        return ['eroare' => 'eroare_poza_dimensiuni'];
    }

    $sursa = @imagecreatefromstring((string) file_get_contents($fisier['tmp_name']));
    if ($sursa === false) {
        return ['eroare' => 'eroare_poza_tip'];
    }

    // Square crop from the middle, drawn on white (a transparent PNG gets a white background)
    $latura = min($latime, $inaltime);
    $poza = imagecreatetruecolor(POZA_LATURA, POZA_LATURA);
    imagefill($poza, 0, 0, imagecolorallocate($poza, 255, 255, 255));
    imagecopyresampled($poza, $sursa, 0, 0, intdiv($latime - $latura, 2), intdiv($inaltime - $latura, 2),
        POZA_LATURA, POZA_LATURA, $latura, $latura);

    $dosar = dosarPoze();
    if (!is_dir($dosar) && !mkdir($dosar, 0750, true)) {
        error_log('[pai] photos: cannot create ' . $dosar);
        return ['eroare' => 'eroare_poza_indisponibila'];
    }
    $nume = bin2hex(random_bytes(16)) . '.jpg';
    if (!imagejpeg($poza, $dosar . '/' . $nume, 85)) {
        error_log('[pai] photos: cannot write ' . $nume);
        return ['eroare' => 'eroare_poza_indisponibila'];
    }
    return $nume;
}

/**
 * The user's photo as HTML: the image from poza.php, or the first letter of the name
 * in a coloured circle when there is no photo. $alt empty = decorative (next to the name).
 */
function htmlPoza(array $profil, string $nume, string $clasa, int $latura, string $alt = ''): string
{
    if ($profil['poza'] !== null && caleaPozei($profil['poza']) !== null) {
        return '<img class="' . e($clasa) . '" src="poza.php?v=' . e(substr($profil['poza'], 0, 8)) . '" alt="' . e($alt)
            . '" width="' . $latura . '" height="' . $latura . '">';
    }
    return '<span class="' . e($clasa) . ' avatar-initiala" aria-hidden="true">' . e(mb_strtoupper(mb_substr($nume, 0, 1))) . '</span>';
}
