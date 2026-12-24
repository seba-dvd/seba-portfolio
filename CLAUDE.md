# Seba. – site personal (PAI)

## Scop
Portofoliul public al lui David, în RO și EN, pentru angajatori: Acasă, Despre, Proiecte, CV, Contact. Pagini statice pe Vercel. A început ca proiect la PAI (UNITBV 2026–2027), prezentat în decembrie 2026; versiunea de curs (conturi, hartă, admin, MariaDB) este la tag-ul `v0.15.0`.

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
- 2026-12-24 — După prezentare: harta, conturile și baza de date scoase; site public pe Vercel, ca David să se prezinte angajatorilor (David). Pagini statice generate din PHP în loc de runtime-ul comunitar `vercel-php`, pe care autorii lui nu-l mai recomandă la proiecte noi (Claude)
- 2026-12-24 — Designul rămâne cel de la prezentare (mint + cyber), doar cu îmbunătățiri mici; direcția „Frequency chart” a fost respinsă (David)
- 2026-12-24 — CV-ul: proiectele primele, cu rolul și rezultatele fiecăruia; fără secțiunea Interese (rămâne pe Despre) (propus de Claude, publicat cu acordul lui David)
- 2026-12-24 — Live Auction, IP Tracker și KubiDoIt trimit la repo-urile lor publice; private rămân doar licența și NutriTrack (David)
- 2026-12-24 — Paginile proiectelor separă ce merge de ce e „în lucru”; afirmațiile se verifică în codul repo-ului înainte de publicare (Claude, publicat cu acordul lui David)
- Permanent — commit și push doar la „git them”, cu trailer `Co-Authored-By: Claude`; parolele site-ului le alege David (David)

## Mediu de lucru
- Construire: `/c/xampp/php/php.exe construieste.php` (`www/` → `public/`). `public/` intră în git și nu se modifică de mână.
- Teste: `/c/xampp/php/php.exe teste/verificare.php` (fără Apache sau bază de date). Aceleași verificări rulează în GitHub Actions (`.github/workflows/verificare.yml`) la fiecare PR și la push pe `main`.
- Previzualizare: `/c/xampp/php/php.exe -S localhost:8000 previzualizare.php` (sau `site` din `.claude/launch.json`).
- GitHub: `gh` CLI, tag-uri `vX.Y.Z`, Conventional Commits; CHANGELOG în engleză, documentația în română; `main` primește schimbări prin PR.
- Vercel: proiectul `seba-pilat`, echipa `seba-dvd` (plan Hobby), legat de `main`. Conectorul Vercel nu poate crea proiecte (403).

## Structura repo-ului
- `www/` — șabloanele: paginile, `includes/` (`functii.php` cu adresele paginilor, `lang/ro.php` și `en.php` cu aceleași chei, `proiecte-date.php`, `contacte.php`), `css/`, `js/`, `img/`
- `public/` — site-ul generat, publicat de Vercel; `vercel.json` — anteturile de securitate
- `teste/verificare.php`, `construieste.php`, `previzualizare.php`
- `docs/` — documentele versiunii de curs și `jurnal-sesiuni.md`
- `.claude/` — kitul de agenți

## Cifre de referință (24.12.2026, v1.0.0)
- Măsurat: 1347 / 1347 verificări; 42 de fișiere publicate, identice cu repo-ul; CV-ul pe o pagină A4 în RO și EN (Chrome headless).
- Nemăsurat: Lighthouse, contrastul și cititorul de ecran pe site-ul static.

## Capcane cunoscute
- CV-ul e la limita unei pagini A4: după orice text nou, tipărește `/cv` și `/en/cv` în PDF și numără paginile.
- `main` nu e protejat: Vercel publică orice ajunge acolo, chiar dacă verificările pică.
- După orice modificare în `www/`: construire, apoi commit și la `public/`; altfel testele pică și Vercel publică versiunea veche.
- Anul din subsol este cel al construirii: în ianuarie, reconstruiește.
- `SITE_URL` din `construieste.php` trebuie să fie adresa reală de pe Vercel (canonical, sitemap, previzualizări). `seba-portfolio.vercel.app` este al altcuiva.
- `www/includes/config.php` (parole vechi, cheia Google) a rămas doar local, ignorat de git; nu se afișează. `http://localhost/pai/` răspunde acum 403.
- Clasificatorul automat de permisiuni refuză `git reset --hard`.
- Cardurile apar la derulare: adaugă `vizibil` înainte de o captură full-page.

## Unde am rămas
24.12.2026: v1.0.0 publicată la https://seba-pilat.vercel.app; proiect încheiat, doar întreținere. Detalii: ultima intrare din `docs/jurnal-sesiuni.md`.
**Următorul pas:** merge la PR-ul seba-dvd/live-auction-app#234 (secțiunea „Stadiu” din README) (CI verde din 24.12).
**De decis (David):** interfața web Live Auction trecută și ea „în lucru” pe site; dacă pagina licenței păstrează mențiunea despre testele pe hardware (în profilul GitHub nu apare); check-ul `teste` obligatoriu pe `main`.
