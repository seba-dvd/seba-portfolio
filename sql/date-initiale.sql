-- First places for the map. Run after schema.sql:
--     /c/xampp/mysql/bin/mysql -u root < sql/date-initiale.sql
-- The IDs are fixed, so running it again changes nothing (INSERT IGNORE).
-- The cities I have visited (exported from the local database on 11.12.2026).

USE pai_proiect;
SET NAMES utf8mb4;                   -- the Windows client defaults to cp850 and garbles diacritics

INSERT IGNORE INTO points (ID, lat, `long`, description) VALUES
    (1, 45.642500, 25.588600, 'Brașov – acasă, Universitatea Transilvania'),
    (2, 45.696700, 25.446900, 'Codlea – stagiul de practică la Dräxlmaier'),
    (3, 45.468503, 9.182403, 'Milano'),
    (4, 41.008238, 28.978359, 'Istanbul'),
    (5, 44.494887, 11.342616, 'Bologna'),
    (6, 45.440379, 12.315955, 'Veneția');
