-- Rights of pai_app on the users' own sites (10.12.2026).
-- Run as root, after schema.sql (a table-level right needs the table to exist):
--     /c/xampp/mysql/bin/mysql -u root < sql/schema.sql
--     /c/xampp/mysql/bin/mysql -u root < sql/profiluri.sql
-- pai_app may change only a profile (INSERT … ON DUPLICATE KEY UPDATE) and delete
-- only a user's own place. Every query also filters by the logged-in user's ID.
-- Deleting an account (pai_admin) removes its profile and places by the cascade.

-- Only these columns: never id_utilizator, so a row can't be moved to another account
GRANT UPDATE (nume_afisat, titlu, descriere, informatii, culoare, culoare2, tema, font, colturi, fundal, text, culoare_fundal, culoare_card, poza, email, telefon, locatie, github, linkedin, site, actualizat) ON pai_proiect.profiluri TO 'pai_app'@'localhost';
GRANT DELETE ON pai_proiect.locuri_utilizatori TO 'pai_app'@'localhost';

-- More design choices (10.12.2026): 6 more themes, a second colour, the background
-- pattern and the text size. For a profiluri table made before them; safe to run again.
ALTER TABLE pai_proiect.profiluri
    MODIFY tema ENUM('mint', 'cyber', 'ocean', 'apus', 'padure', 'roz', 'noapte', 'hartie') NOT NULL DEFAULT 'mint',
    ADD COLUMN IF NOT EXISTS culoare2 CHAR(7) NOT NULL DEFAULT '#f59e0b' AFTER culoare,
    ADD COLUMN IF NOT EXISTS fundal ENUM('grila', 'puncte', 'simplu', 'gradient') NOT NULL DEFAULT 'grila' AFTER colturi,
    ADD COLUMN IF NOT EXISTS text ENUM('normal', 'mare', 'foarte_mare') NOT NULL DEFAULT 'normal' AFTER fundal,
    DROP CONSTRAINT IF EXISTS chk_profiluri_tema,
    DROP CONSTRAINT IF EXISTS chk_profiluri_culoare2,
    DROP CONSTRAINT IF EXISTS chk_profiluri_fundal,
    DROP CONSTRAINT IF EXISTS chk_profiluri_text;
ALTER TABLE pai_proiect.profiluri
    ADD CONSTRAINT chk_profiluri_tema     CHECK (tema IN ('mint', 'cyber', 'ocean', 'apus', 'padure', 'roz', 'noapte', 'hartie')),
    ADD CONSTRAINT chk_profiluri_culoare2 CHECK (culoare2 REGEXP '^#[0-9a-f]{6}$'),
    ADD CONSTRAINT chk_profiluri_fundal   CHECK (fundal IN ('grila', 'puncte', 'simplu', 'gradient')),
    ADD CONSTRAINT chk_profiluri_text     CHECK (text IN ('normal', 'mare', 'foarte_mare'));

-- The users' own pages (10.12.2026): colours of the page and boxes, photo, contact details,
-- and the content of About / Projects / CV. Run schema.sql first (it creates the new tables).
ALTER TABLE pai_proiect.profiluri
    ADD COLUMN IF NOT EXISTS culoare_fundal CHAR(7) NULL AFTER text,
    ADD COLUMN IF NOT EXISTS culoare_card   CHAR(7) NULL AFTER culoare_fundal,
    ADD COLUMN IF NOT EXISTS poza     CHAR(36)     NULL AFTER culoare_card,
    ADD COLUMN IF NOT EXISTS email    VARCHAR(120) NOT NULL DEFAULT '' AFTER poza,
    ADD COLUMN IF NOT EXISTS telefon  VARCHAR(30)  NOT NULL DEFAULT '' AFTER email,
    ADD COLUMN IF NOT EXISTS locatie  VARCHAR(80)  NOT NULL DEFAULT '' AFTER telefon,
    ADD COLUMN IF NOT EXISTS github   VARCHAR(200) NOT NULL DEFAULT '' AFTER locatie,
    ADD COLUMN IF NOT EXISTS linkedin VARCHAR(200) NOT NULL DEFAULT '' AFTER github,
    ADD COLUMN IF NOT EXISTS site     VARCHAR(200) NOT NULL DEFAULT '' AFTER linkedin,
    DROP CONSTRAINT IF EXISTS chk_profiluri_fundal_c,
    DROP CONSTRAINT IF EXISTS chk_profiluri_card_c,
    DROP CONSTRAINT IF EXISTS chk_profiluri_poza,
    DROP CONSTRAINT IF EXISTS chk_profiluri_linkuri;
ALTER TABLE pai_proiect.profiluri
    ADD CONSTRAINT chk_profiluri_fundal_c CHECK (culoare_fundal IS NULL OR culoare_fundal REGEXP '^#[0-9a-f]{6}$'),
    ADD CONSTRAINT chk_profiluri_card_c   CHECK (culoare_card IS NULL OR culoare_card REGEXP '^#[0-9a-f]{6}$'),
    ADD CONSTRAINT chk_profiluri_poza     CHECK (poza IS NULL OR poza REGEXP '^[0-9a-f]{32}\\.jpg$'),
    ADD CONSTRAINT chk_profiluri_linkuri  CHECK ((github = '' OR github REGEXP '^https?://')
                                             AND (linkedin = '' OR linkedin REGEXP '^https?://')
                                             AND (site = '' OR site REGEXP '^https?://'));

-- Users edit and delete only their own rows (every query also filters by the session's ID)
GRANT UPDATE (titlu, subtitlu, perioada, text), DELETE ON pai_proiect.sectiuni_utilizatori TO 'pai_app'@'localhost';
GRANT UPDATE (titlu, scurt, descriere, tehnologii, link), DELETE ON pai_proiect.proiecte_utilizatori TO 'pai_app'@'localhost';

