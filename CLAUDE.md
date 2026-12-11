# Seba. – site personal (PAI)

## Scop
Site personal și aplicație web pentru disciplina Programarea Aplicațiilor Internet (PAI), UNITBV 2026–2027: pagini publice RO/EN (Acasă, Despre, Proiecte, CV, Contact), conturi cu autentificare, pagina protejată cu harta locurilor vizitate și panoul de administrare. „Gata” = cerințele din enunț (`docs/Proiect - PAI 2025.pdf`) îndeplinite și prezentarea M10 susținută. După curs: același site publicat gratuit, ca portofoliu pentru angajatori.

## Decizii (cu data și cine a decis)
- 2026-10-21 — PHP 8.2 + MariaDB pe XAMPP, `www/` legat la `htdocs\pai` printr-un junction (David)
- Acces la bază prin contul dedicat `pai_app` (doar citire și adăugare) și interogări pregătite `mysqli` (David)
- Administratorii stau în `config.php` (`admini`), nu într-o coloană nouă: tabelul `users` rămâne cel din enunț (Claude, aprobat de David)
- 2026-10-27 — Design curat (mint, carduri albe); tema „cyber” rămâne modul întunecat (David)
- 2026-11-09 — Limita de autentificare: 5 greșeli / nume, 20 / IP, în 15 min → HTTP 429; nume și IP doar ca SHA-256 (Claude, aprobat de David)
- 2026-11-11 — CSP strictă: fără `unsafe-inline` / `unsafe-eval` la scripturi; `style-src 'unsafe-inline'` doar pentru hărți (Claude)
- Harta: implicit Leaflet (`harta_furnizor = 'demo'` în `config.example.php`); local, din 2026-11-11, Google Maps cu cheia lui David (credit 300 $). Modul implicit final așteaptă acordul profesorului (David)
- 2026-11-13 — Căutare Google Places în panoul admin; David a scris pașii 1a–1b, restul l-a cerut gata făcut (David)
- 2026-11-13 — Comutatoarele `harta_publica` și `inregistrare_deschisa` în `config.php`; valorile implicite păstrează cerințele cursului (David)
- 2026-11-13 — Texte profesionale: „Hobby-uri” → „Interese”, obiective de carieră și călătorii, sportul într-o frază (David)
- 2026-11-13 — Repo redenumit `pai-proiect` → `seba-dvd/seba-portfolio`; proiectul „CV web” scos de pe site (David)
- 2026-11-13 — Găzduire: nu Vercel (nu suportă PHP + MySQL + sesiuni în fișiere + `.htaccess`); de ales între Oracle Cloud Always Free și InfinityFree. Ideea de platformă pentru alți oameni: abandonată (David)
- 2026-12-08 — Autoratul: jurnalul nu se modifică (David)
- 2026-12-11 — Paragraful despre Claude din raport și din README reformulat: ajutor la sarcinile complexe, ca proiectul să iasă cum și l-a imaginat; rămâne spus că o parte din cod a fost scrisă de Claude la cererea lui (David)
- 2026-12-08 — Limita de autentificare: nume și IP ca HMAC-SHA-256 cu `cheie_limitare` din `config.php` (SHA-256 simplu se putea inversa pentru IPv4); sesiunea legată de ID în `auth.php`; la login se caută doar numele care respectă regula de format (Claude, cerut de David)
- 2026-12-09 — Limita de conturi noi: cel mult 3 pe lângă administratori (`conturi_noi_max` în `config.php`); când e atinsă, formularul de cont nou dispare (David)
- 2026-12-10 — Site privat + site propriu pentru fiecare cont: `site_privat` în `config.php` (implicit `false`), profil (descriere, informații, culoare, temă, font, colțuri) și locuri proprii pe hartă; ideea de platformă din 13.11 revine. Pe site-ul de curs, harta unui cont arată și locurile lui Seba (David)
- Permanent — commit și push doar la „git them”, cu trailer `Co-Authored-By: Claude`; parolele site-ului le alege David (David)

## Mediu de lucru
- XAMPP 8.2.12: Apache 2.4.58, PHP 8.2 (`/c/xampp/php/php.exe`), MariaDB 10.4 (`/c/xampp/mysql/bin/mysql.exe -u root`); site-ul la `http://localhost/pai/`.
- `www/includes/config.php` se face din `config.example.php` și nu intră în git. Conține parolele bazei de date și cheia Google: nu se afișează, se editează doar linia necesară.
- Teste: cu Apache și MySQL pornite, `bash teste/verificare.sh` (376 de verificări, cu `site_privat` oprit; cu `ADMIN_USER=seba ADMIN_PASS='…'`, câteva în plus pentru administrare) și `php teste/verificare-bd.php`.
- Raport Word: `cd docs/raport-generator && py -3.12 genereaza.py` (indicatorii `*_GATA` din `continut.py`); validare cu `validate.py` din skill-ul docx și un shim `defusedxml`.
- GitHub: `gh` CLI, tag-uri `vX.Y.Z`, Conventional Commits; CHANGELOG în engleză, documentația în română; `main` primește schimbări prin PR.

## Structura repo-ului
- `www/` — rădăcina web: paginile, `includes/` (cod comun, blocat din browser; `lang/ro.php` și `en.php` au aceleași chei), `api/`, `css/`, `js/`, `img/`
- `sql/` — `schema.sql`, `date-initiale.sql`, `utilizator.sql`, `admin.sql`, `profiluri.sql`
- `teste/` — scripturile de verificare
- `docs/` — enunțul, carta, documentația, `jurnal.md` (jurnalul de dezvoltare pentru curs), `jurnal-sesiuni.md` (sesiunile de lucru cu Claude), `raport-generator/` (sursa raportului Word și capturile)
- `.claude/` — kitul de agenți: `settings.json`, hook-urile `guard-bash` și `guard-secrets`, agenții `architect`, `security-reviewer`, `test-runner`, skill-ul `livrare`

## Cifre de referință
- 11.12.2026 (limita de conturi + site-urile utilizatorilor cu toate paginile portofoliului): 376 / 376 în `teste/verificare.sh` și 48 / 48 în `verificare-bd.php` (măsurat). Cu `ADMIN_USER`/`ADMIN_PASS`: 394 / 394 (măsurat 11.12.2026).
- Lighthouse, simulare de telefon: 100 la accesibilitate, bune practici și SEO pe paginile publice (măsurat la v0.13.0, fără raport salvat în repo).
- Raportul Word (08.12.2026, cifrele testelor v0.14.0): 12 figuri, 6 tabele, 49 de titluri; validare structurală trecută (792 de paragrafe).

## Capcane cunoscute
- `teste/verificare.sh` rulează ca `root` pe baza reală `pai_proiect`: golește `incercari_login` și inserează date de test care rămân dacă scriptul se oprește la jumătate. Locul de test cu ID 999999 a făcut AUTO_INCREMENT să sară (locurile noi au ID 1000001+).
- `verificare.sh` se oprește dacă `config.php` are setările de site public (`harta_publica` / `inregistrare_deschisa`).
- Rolul de admin e doar un nume din `config.php` (`'admini' => ['seba']`): pe o instalare nouă cu înregistrarea deschisă, primul care își face contul „seba” devine admin. Sesiunea e legată de ID (`auth.php`, din 08.12), deci un cont recreat cu același nume nu primește sesiunea veche.
- Modul Google al hărții folosește `mapId: 'DEMO_MAP_ID'` (`www/js/harta.js`).
- `sql/date-initiale.sql` are doar 2 locuri; locurile reale (Milano, Istanbul, Bologna, Veneția…) sunt doar în baza locală.
- Bara Google Places cere „Places API (New)” pe cheie (confirmat funcțional 13.11.2026); dacă Google refuză, bara rămâne ascunsă.
- README-ul spune „depozit privat”, dar repo-ul e public.
- Unelte: `python` 3.15 n-are lxml / Pillow → `py -3.12` (nici el n-are Pillow: imaginile se compun cu `System.Drawing`). Edge headless nu citește consola → Chrome DevTools MCP. Capturile DevTools pe `despre.php` dau timeout → `msedge --headless=new --screenshot`. Cardurile apar la derulare: adaugă `vizibil` înainte de o captură full-page.
- În `verificare.sh`, Git Bash îi dă lui `curl.exe` literele non-ASCII în cp1252, nu în UTF-8: trimite-le deja codate (`-d "user=%C5%BE…"`), nu cu `--data-urlencode`.
- `verificare.sh` creează conturi prin formular, deci are nevoie de un loc liber sub `conturi_noi_max`; altfel se oprește la început. Contul `Profa` (ID 848, apărut 09.12) ocupă un loc.
- `verificare.sh` se oprește dacă `config.php` are `'site_privat' => true`. Înainte de prezentare, alege valoarea lui `site_privat`: cu `true`, paginile publice cerute de enunț nu se mai văd fără cont.
- Pe o bază existentă, site-urile utilizatorilor au nevoie de `sql/schema.sql` și `sql/profiluri.sql` rulate ca root.
- `config.php` trebuie să aibă `cheie_limitare` (64 hex): fără ea, `login.php` se oprește cu 503. Schimbarea cheii uită doar greșelile din ultimele 15 minute.
- Clasificatorul automat de permisiuni refuză `git reset --hard`.
- Încărcarea fotografiilor de profil cere extensia GD (pornită pe 10.12.2026 în `C:\xampp\php\php.ini`, linia 931; o instalare XAMPP nouă o are oprită): fără ea, `profil.php` arată „indisponibilă”. Pozele stau în `incarcari/` (în afara `www/`, ignorat de git).
- În `verificare.sh`, `curl` din Git Bash nu citește `/tmp/…` în `-F "camp=@fisier"`: calea trece prin `cygpath -m`.
- Înainte de prezentare: `config.php` fără `'harta_publica' => true`, altfel harta nu mai e protejată.

## Unde am rămas
M0–M9 sunt încheiate. 11.12.2026: site-ul fiecărui cont (toate paginile portofoliului, fotografie, culori), limita de conturi, locurile reale exportate în `date-initiale.sql`, raportul Word regenerat (12 figuri, 7 tabele, 13 coduri, validare trecută), arhiva de predare `C:\Facultate\Anul IV\PAI\PAI_Pilat_David_Sebastian.zip` (fără `config.php`). `config.php` local: `site_privat` oprit, ca la curs. Ramura `feat/site-personalizat` e în PR #17. **Următorul pas:** merge la PR #17 și tag-ul v0.15.0 pe `main`, o trecere prin browser a paginilor noi, apoi prezentarea #10 (10–17 decembrie). Sesiunile sunt în `docs/jurnal-sesiuni.md`.
