-- Database for the PAI project: the two tables required by the brief.
-- Run as root (XAMPP), from the project folder, in Git Bash:
--     /c/xampp/mysql/bin/mysql -u root < sql/schema.sql
-- Safe to run again: nothing is created twice and no data is deleted.

CREATE DATABASE IF NOT EXISTS pai_proiect
    CHARACTER SET utf8mb4            -- full Unicode: Romanian diacritics, emoji
    COLLATE utf8mb4_unicode_ci;

USE pai_proiect;
SET NAMES utf8mb4;                   -- the Windows client defaults to cp850 and garbles diacritics

-- Accounts for the login page.
-- password holds the result of password_hash(), never the password itself:
-- bcrypt hashes are 60 characters, VARCHAR(255) leaves room for newer algorithms.
CREATE TABLE IF NOT EXISTS users (
    ID       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user     VARCHAR(50)  NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (ID),
    UNIQUE KEY uq_users_user (user)  -- two accounts can't share a name (error 1062)
) ENGINE=InnoDB;

-- Places shown on the map, one marker per row.
-- DECIMAL(9,6): exact numbers, 6 decimals ≈ 10 cm. The lab stored them as text.
-- `long` is a reserved word in MySQL, so it must always be written in backticks.
CREATE TABLE IF NOT EXISTS points (
    ID          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    lat         DECIMAL(9,6)  NOT NULL,
    `long`      DECIMAL(9,6)  NOT NULL,
    description VARCHAR(255)  NOT NULL,
    PRIMARY KEY (ID),
    CONSTRAINT chk_points_lat  CHECK (lat BETWEEN -90 AND 90),
    CONSTRAINT chk_points_long CHECK (`long` BETWEEN -180 AND 180)
) ENGINE=InnoDB;

-- Failed logins, for the limit on repeated attempts (www/includes/limitare.php).
-- Not one of the brief's tables: a technical log, like a server log file.
-- cheie is a SHA-256 hash of the user name or the IP address, so the table
-- never holds a name or an address. Rows older than a day are deleted.
CREATE TABLE IF NOT EXISTS incercari_login (
    ID     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cheie  CHAR(64)     NOT NULL,
    moment DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ID),
    KEY idx_incercari_cheie_moment (cheie, moment)   -- "failures of this key since ..."
) ENGINE=InnoDB;

-- Each user's own site (not one of the brief's tables; added 10.12.2026).
-- One row per account: what its home page says and how the site looks for it.
-- The row disappears with the account (ON DELETE CASCADE).
CREATE TABLE IF NOT EXISTS profiluri (
    id_utilizator INT UNSIGNED NOT NULL,
    nume_afisat   VARCHAR(60)   NOT NULL DEFAULT '',
    titlu         VARCHAR(120)  NOT NULL DEFAULT '',
    descriere     VARCHAR(2000) NOT NULL DEFAULT '',
    informatii    VARCHAR(2000) NOT NULL DEFAULT '',
    culoare       CHAR(7)       NOT NULL DEFAULT '#0f766e',     -- the accent colour, #rrggbb
    culoare2      CHAR(7)       NOT NULL DEFAULT '#f59e0b',     -- the second colour (the dot, highlights)
    tema          ENUM('mint', 'cyber', 'ocean', 'apus', 'padure', 'roz', 'noapte', 'hartie') NOT NULL DEFAULT 'mint',
    font          ENUM('sans', 'mono', 'serif')    NOT NULL DEFAULT 'sans',
    colturi       ENUM('rotunde', 'drepte')        NOT NULL DEFAULT 'rotunde',
    fundal        ENUM('grila', 'puncte', 'simplu', 'gradient') NOT NULL DEFAULT 'grila',
    text          ENUM('normal', 'mare', 'foarte_mare')         NOT NULL DEFAULT 'normal',
    culoare_fundal CHAR(7)      NULL,                          -- NULL = the theme's own background
    culoare_card   CHAR(7)      NULL,                          -- NULL = the theme's own boxes
    poza          CHAR(36)      NULL,                          -- photo file name (random), in incarcari/
    email         VARCHAR(120)  NOT NULL DEFAULT '',
    telefon       VARCHAR(30)   NOT NULL DEFAULT '',
    locatie       VARCHAR(80)   NOT NULL DEFAULT '',
    github        VARCHAR(200)  NOT NULL DEFAULT '',
    linkedin      VARCHAR(200)  NOT NULL DEFAULT '',
    site          VARCHAR(200)  NOT NULL DEFAULT '',
    actualizat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilizator),
    CONSTRAINT fk_profiluri_user FOREIGN KEY (id_utilizator) REFERENCES users (ID) ON DELETE CASCADE,
    CONSTRAINT chk_profiluri_culoare CHECK (culoare REGEXP '^#[0-9a-f]{6}$'),
    CONSTRAINT chk_profiluri_culoare2 CHECK (culoare2 REGEXP '^#[0-9a-f]{6}$'),
    -- XAMPP's MariaDB is not in strict mode: a value outside an ENUM would quietly
    -- become '' instead of an error. These CHECKs refuse it.
    CONSTRAINT chk_profiluri_tema    CHECK (tema IN ('mint', 'cyber', 'ocean', 'apus', 'padure', 'roz', 'noapte', 'hartie')),
    CONSTRAINT chk_profiluri_font    CHECK (font IN ('sans', 'mono', 'serif')),
    CONSTRAINT chk_profiluri_colturi CHECK (colturi IN ('rotunde', 'drepte')),
    CONSTRAINT chk_profiluri_fundal  CHECK (fundal IN ('grila', 'puncte', 'simplu', 'gradient')),
    CONSTRAINT chk_profiluri_text    CHECK (text IN ('normal', 'mare', 'foarte_mare')),
    CONSTRAINT chk_profiluri_fundal_c CHECK (culoare_fundal IS NULL OR culoare_fundal REGEXP '^#[0-9a-f]{6}$'),
    CONSTRAINT chk_profiluri_card_c   CHECK (culoare_card IS NULL OR culoare_card REGEXP '^#[0-9a-f]{6}$'),
    CONSTRAINT chk_profiluri_poza     CHECK (poza IS NULL OR poza REGEXP '^[0-9a-f]{32}\\.jpg$'),
    -- Links are shown as <a href>: only http(s), never javascript: or data:
    CONSTRAINT chk_profiluri_linkuri  CHECK ((github = '' OR github REGEXP '^https?://')
                                         AND (linkedin = '' OR linkedin REGEXP '^https?://')
                                         AND (site = '' OR site REGEXP '^https?://'))
) ENGINE=InnoDB;

-- Each user's own places on the map (the admin's places stay in points).
CREATE TABLE IF NOT EXISTS locuri_utilizatori (
    ID            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_utilizator INT UNSIGNED NOT NULL,
    lat           DECIMAL(9,6) NOT NULL,
    `long`        DECIMAL(9,6) NOT NULL,
    description   VARCHAR(255) NOT NULL,
    PRIMARY KEY (ID),
    KEY idx_locuri_utilizator (id_utilizator),
    CONSTRAINT fk_locuri_user FOREIGN KEY (id_utilizator) REFERENCES users (ID) ON DELETE CASCADE,
    CONSTRAINT chk_locuri_lat  CHECK (lat BETWEEN -90 AND 90),
    CONSTRAINT chk_locuri_long CHECK (`long` BETWEEN -180 AND 180)
) ENGINE=InnoDB;

-- The content of each user's own pages: About sections, CV entries, skill groups.
-- One table for the four kinds; the pages pick by tip.
--   despre      titlu + text                      (About page, one card each)
--   experienta  titlu, subtitlu, perioada, text   (CV; text = one point per line)
--   educatie    titlu, subtitlu, perioada         (CV and the About timeline)
--   competenta  titlu + text                      (text = skills separated by commas)
CREATE TABLE IF NOT EXISTS sectiuni_utilizatori (
    ID            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_utilizator INT UNSIGNED NOT NULL,
    tip           ENUM('despre', 'experienta', 'educatie', 'competenta') NOT NULL,
    titlu         VARCHAR(120)  NOT NULL,
    subtitlu      VARCHAR(160)  NOT NULL DEFAULT '',
    perioada      VARCHAR(60)   NOT NULL DEFAULT '',
    text          VARCHAR(2000) NOT NULL DEFAULT '',
    PRIMARY KEY (ID),
    KEY idx_sectiuni_utilizator (id_utilizator, tip),
    CONSTRAINT fk_sectiuni_user FOREIGN KEY (id_utilizator) REFERENCES users (ID) ON DELETE CASCADE,
    CONSTRAINT chk_sectiuni_tip CHECK (tip IN ('despre', 'experienta', 'educatie', 'competenta'))
) ENGINE=InnoDB;

-- Each user's own projects (Projects page and the project's own page).
CREATE TABLE IF NOT EXISTS proiecte_utilizatori (
    ID            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_utilizator INT UNSIGNED NOT NULL,
    titlu         VARCHAR(120)  NOT NULL,
    scurt         VARCHAR(300)  NOT NULL DEFAULT '',     -- one or two sentences for the card
    descriere     VARCHAR(4000) NOT NULL DEFAULT '',     -- what it does: one point per line
    tehnologii    VARCHAR(300)  NOT NULL DEFAULT '',     -- separated by commas
    link          VARCHAR(255)  NOT NULL DEFAULT '',     -- code or demo, http(s) only
    PRIMARY KEY (ID),
    KEY idx_proiecte_utilizator (id_utilizator),
    CONSTRAINT fk_proiecte_user FOREIGN KEY (id_utilizator) REFERENCES users (ID) ON DELETE CASCADE,
    CONSTRAINT chk_proiecte_link CHECK (link = '' OR link REGEXP '^https?://')
) ENGINE=InnoDB;
