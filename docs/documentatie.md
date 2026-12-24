# Documentație tehnică – site personal PAI

> Descrie **versiunea de curs** (până la tag-ul `v0.15.0`): PHP, MariaDB, conturi, hartă. Site-ul public de acum este descris în [README](../README.md).

Versiunea documentată: **v0.9.0** (24.10.2026), etapele M0–M7, panoul de administrare și progresul pe hartă.
Documentul descrie cum este construit site-ul și de ce; servește ca bază pentru raportul Word.

---

## 1. Ce este proiectul

Un site personal cu mai multe pagini (prezentare, proiecte, CV, contact), în română și engleză,
la care se va adăuga o aplicație web cu bază de date MySQL: înregistrare, autentificare,
autocomplete jQuery și o hartă a orașelor vizitate (baza de date în M3, conturile în M4–M5, autocomplete în M6, harta în M7).

---

## 2. Arhitectura: client – server

Proiectul folosește modelul client–server din laboratorul 1:

```
Browser (client)  ──cerere HTTP──►  Apache (XAMPP)  ──►  PHP 8.2  ──►  MariaDB 10.4
      ▲                                                     │
      └──────────────── răspuns: HTML + CSS + JS ◄──────────┘
```

- **Clientul** (browserul) cere o pagină și afișează HTML-ul primit. Codul JavaScript
  (tranziții, fereastra de proiect) rulează în browser.
- **Serverul** (Apache) primește cererea. Pentru un fișier `.php`, îl dă interpretorului PHP,
  care execută codul și trimite înapoi **doar HTML-ul rezultat**. Codul PHP nu ajunge niciodată
  în browser (verificabil cu Ctrl+U).
- **Fișierele statice** (CSS, JS, imagini) sunt trimise neschimbate.

### Rădăcina web
Apache servește doar `C:\xampp\htdocs`. Folderul `htdocs\pai` este un *junction* spre `www\` din
proiect, deci în browser este accesibil **doar** `www\`. Documentele, scripturile SQL, testele și
istoricul git (`.git`) stau în afara lui și nu pot fi cerute de nimeni.

---

## 3. Drumul unei cereri: `proiect.php?id=4`

1. Browserul cere `http://localhost/pai/proiect.php?id=4`.
2. `proiect.php` încarcă `includes/functii.php` și `includes/limba.php`.
3. `limba.php` citește cookie-ul `lang` (de exemplu `en`), îl verifică pe lista permisă și încarcă
   dicționarul `includes/lang/en.php` în variabila `$t`.
4. `proiect.php` validează `id` cu `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ...)`.
   Pentru `abc`, `-1` sau `<script>` rezultatul este `false`, iar pagina răspunde cu 404.
5. Caută proiectul cu `id = 4` în `includes/proiecte-date.php`.
6. Include `includes/antet.php` (head, meniu), afișează proiectul, apoi `includes/subsol.php`.
7. Fiecare text afișat trece prin `e()`, care transformă `<`, `>`, `&`, `"` și `'` în entități HTML.
8. Apache trimite HTML-ul final; browserul încarcă `style.css` și scripturile.

---

## 4. Componentele comune (`www/includes/`)

| Fișier | Rol |
|---|---|
| `antet.php` | `<!DOCTYPE>`, `<head>`, meniul cu pagina activă, comutatorul RO \| EN, butonul de temă. Pagina setează înainte `$pagina`, opțional `$titlu`, `$temaCyber`. |
| `subsol.php` | Subsolul: numele, meniul repetat (`$meniu` din antet), iconițele sociale, anul curent cu `date('Y')`; apoi scripturile paginii (`$scripturi`) și închiderea documentului. |
| `contacte.php` | Constanta `CONTACTE` (GitHub, LinkedIn, email), `linkuriContact()` (doar cele completate) și `htmlSociale()` (rândul de iconițe). Un câmp gol nu apare nicăieri. |
| `iconite.php` | `iconita($nume)`: iconițe SVG mici, în culoarea textului (`currentColor`), ascunse de cititoarele de ecran (`aria-hidden`). |
| `functii.php` | `e()` – escapare HTML; `tr()` – alege textul în limba curentă dintr-un `['ro' => ..., 'en' => ...]`; `gasesteProiect()`. |
| `limba.php` | Alege limba, setează cookie-ul, încarcă dicționarul în `$t`. Definește constanta `LIMBA`. |
| `db.php` | Conexiunea `mysqli` (o dată pe cerere), `toatePunctele()`, `gasesteUtilizator()` cu interogare pregătită. |
| `sesiune.php` | Pornește sesiunea (cookie securizat), `utilizatorConectat()`, `conecteaza()`, `deconecteaza()`, `tokenCsrf()`, `verificaCsrf()`. |
| `auth.php` | Paza paginilor protejate: fără sesiune → `login.php`; altfel `$utilizator` și `Cache-Control: no-store`. |
| `db-admin.php` | Funcțiile panoului: locuri (adăugare, modificare, ștergere), conturi (listă, ștergere), toate cu `conectareBd(true)` (contul `pai_admin`). |
| `progres.php` | `distantaKm()` (haversine) și `progresCalatorii()`: XP, nivel, realizări, distanțele de acasă. Fără bază de date, deci ușor de testat. |
| `leaflet.php` | Constanta `LEAFLET`: adresele și hash-urile SRI ale Leaflet, folosite de hartă și de panou. |
| `config.php` | Datele de conectare la baza de date. Ignorat de git; modelul este `config.example.php`. |
| `proiecte-date.php` | Un array cu cele 8 proiecte: tip (solo/echipă), texte RO/EN, tehnologii, depozit GitHub. |
| `lang/ro.php`, `lang/en.php` | Toate textele site-ului, cu aceleași chei în ambele fișiere. |

Avantajul: meniul, antetul și subsolul există **o singură dată**. O schimbare în `antet.php`
apare pe toate cele 7 pagini.

**De ce datele proiectelor stau într-un array PHP, nu în baza de date:** enunțul cere exact două
tabele (`users` și `points`), pentru aplicația cu hartă. Proiectele sunt conținut al site-ului,
care se schimbă rar, deci un fișier PHP este suficient și mai simplu.

---

## 5. Paginile

| Pagină | Ce face tehnic |
|---|---|
| `index.php` | Pagina de start minimală: salutul (`js/acasa.js` îl scrie literă cu literă), două paragrafe, un link spre Despre, iconițele din `contacte.php`. |
| `despre.php` | Profilul, cele 4 informații (`despre_info`), povestea, interesele, competențele, cronologia parcursului și cardurile spre Proiecte și Hartă, toate generate cu `foreach` din dicționar. |
| `proiecte.php` | Un singur `foreach` pentru ambele secțiuni (individuale și în echipă), filtrate cu `array_filter`. Fiecare card are `data-repo` și, la nevoie, `data-privat`, citite de `js/proiecte.js`. |
| `proiect.php` | Pagina unui proiect, cu validarea `id`-ului și 404 pentru valori invalide. |
| `cv.php` | CV formal, generat din dicționar. `js/cv.js` deschide fereastra de printare; `@media print` și `@page { size: A4 }` îl transformă într-o singură pagină A4. |
| `contact.php` | Carduri-link generate din `linkuriContact()`, plus locația. |
| `login.php` | Cele două formulare (autentificare, cont nou), trimise prin POST la aceeași pagină; câmpul ascuns `actiune` le deosebește. |
| `api/utilizatori.php` | JSON cu cel mult 10 nume de utilizator care încep cu `?term=`, pentru autocomplete. |
| `harta.php` | Pagina protejată: mesajul de bun venit, harta (`js/harta.js`), lista locurilor din `points`, linkul de ieșire. |
| `logout.php` | Închide sesiunea dacă tokenul din adresă este corect. |
| `admin.php` | Panoul de administrare (doar pentru numele din `config.php` → `admini`). |
| `403.php` | Codul 403 și o pagină în stilul site-ului; folosită de Apache (`ErrorDocument 403`) și de `admin.php`. |
| `404.php` | Trimite codul HTTP 404 (`http_response_code`) și o pagină în stilul site-ului. Folosită de Apache (`ErrorDocument`) și de `proiect.php`. |

---

## 6. Teme și tranziții

### Teme cu variabile CSS
Culorile, fontul și rotunjirea colțurilor sunt variabile CSS definite în `:root` (tema mint).
Clasa `.tema-cyber` redefinește aceleași variabile. Restul regulilor folosesc doar `var(--...)`,
deci o singură clasă schimbă aspectul:
- pe `<body>` → toată pagina (Proiecte, Proiect, 404);
- pe un singur card → doar acel card (cardul de proiecte de pe pagina Despre).

### Aspectul (v0.10.0)
Inspirat de site-urile de portofoliu minimaliste: puțin conținut pe prima pagină, restul la un click distanță.
- **Fundal:** grilă fină din CSS (`linear-gradient` orizontal și vertical, celule de 32 px, culoarea `--linie`) și o
  strălucire discretă (`radial-gradient`). În tema cyber, `--linie` este verde, deci grila arată ca un ecran de terminal.
- **Carduri:** albe, cu margine subțire (`--bordura`) și umbră moale; titlurile din carduri folosesc `--titlu`
  (culoarea textului în mint, verdele neon în cyber), iar etichetele `--chip`.
- **Tema cyber este modul întunecat** al aceluiași aspect: butonul `>_` schimbă doar variabilele.
- **Subsolul** stă jos și pe paginile scurte: `body` este o coloană flex, iar `main` are `flex: 1 0 auto`.
- **Salutul scris literă cu literă** (`js/acasa.js`): textul complet este în HTML (funcționează fără JavaScript),
  o copie `.vizual-ascuns` rămâne pentru cititoarele de ecran, iar cu `prefers-reduced-motion` textul apare direct.
- **Imagini:** `avatar.jpg` (128 px, 4 KB) în meniu și `profil-rotund.jpg` (360 px) pe Despre, decupate din
  `profil.jpeg` (247 KB), ca fotografia mare să nu se încarce pe fiecare pagină.

### Tranziții (`js/tranzitii.js`)
| Efect | Tehnică |
|---|---|
| Trecere lină între pagini | `@view-transition { navigation: auto; }` (View Transitions API) |
| Intrare / ieșire din modul cyber | Evenimentele `pageswap` și `pagereveal` compară tema paginii vechi cu a celei noi și aleg o animație (`clip-path`) |
| Cardurile apar la scroll | `IntersectionObserver` |
| Butonul de temă | `document.startViewTransition()` și un cerc `clip-path: circle()` care crește din buton |

Toate animațiile se opresc dacă utilizatorul a cerut asta în sistemul de operare
(`prefers-reduced-motion`). În browserele fără View Transitions (de exemplu Firefox),
site-ul funcționează identic, fără animații între pagini.

---

## 7. Site bilingv (RO / EN)

1. Linkurile RO | EN din meniu duc la pagina curentă cu `?lang=ro` sau `?lang=en`,
   păstrând ceilalți parametri (`adresaInLimba()`).
2. `limba.php` verifică valoarea pe lista permisă, setează cookie-ul `lang` pentru un an și
   redirecționează (HTTP 303) la aceeași adresă fără `?lang=`. Astfel fiecare pagină are o
   singură adresă, iar limba aleasă rămâne la navigare.
3. Fără parametru, decide cookie-ul; fără cookie, româna.
4. `<html lang="...">` primește limba curentă (pentru cititoarele de ecran și motoarele de căutare).
5. Textele pentru JavaScript (de exemplu „> acces permis_”, mesajele ferestrei GitHub) ajung în
   pagină ca JSON, într-un `<script type="application/json">`, generat cu `json_encode` și
   opțiunile `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT`.

---

## 8. Baza de date

### Structura (`sql/schema.sql`)

| Tabel | Coloană | Tip | Observații |
|---|---|---|---|
| `users` | `ID` | `INT UNSIGNED` | cheie primară, `AUTO_INCREMENT` |
| `users` | `user` | `VARCHAR(50)` | `NOT NULL`, `UNIQUE` (un nume dublat dă eroarea 1062) |
| `users` | `password` | `VARCHAR(255)` | hash-ul din `password_hash()`, niciodată parola |
| `points` | `ID` | `INT UNSIGNED` | cheie primară, `AUTO_INCREMENT` |
| `points` | `lat` | `DECIMAL(9,6)` | `CHECK` între -90 și 90 |
| `points` | `long` | `DECIMAL(9,6)` | `CHECK` între -180 și 180; cuvânt rezervat, scris mereu `` `long` `` |
| `points` | `description` | `VARCHAR(255)` | textul de lângă marcaj |
| `incercari_login` | `ID` | `INT UNSIGNED` | cheie primară, `AUTO_INCREMENT` |
| `incercari_login` | `cheie` | `CHAR(64)` | HMAC-SHA-256 al numelui sau al adresei IP, cu cheia secretă din `config.php` (niciodată valorile în clar) |
| `incercari_login` | `moment` | `DATETIME` | ora greșelii (`DEFAULT CURRENT_TIMESTAMP`); index `(cheie, moment)` |

`users` și `points` sunt tabelele cerute de enunț. `incercari_login` este un jurnal tehnic pentru
limita de autentificare, nu face parte din aplicația cu hartă.

Baza folosește `utf8mb4`, ca diacriticele să fie păstrate. Laboratorul 3 memora coordonatele ca
text (`varchar(20)`); aici sunt numere exacte, iar baza de date respinge valorile invalide.

### Scripturile
| Fișier | Ce face |
|---|---|
| `sql/schema.sql` | Creează baza `pai_proiect` și tabelele (`IF NOT EXISTS`, se poate rula din nou) |
| `sql/date-initiale.sql` | Primele locuri pentru hartă (`INSERT IGNORE` cu ID-uri fixe) |
| `sql/utilizator.sql` | Contul `pai_app`, cu `SELECT` și `INSERT` doar pe `pai_proiect` |
| `sql/profiluri.sql` | Drepturile `pai_app` pe site-urile utilizatorilor: `UPDATE` pe `profiluri`, `DELETE` pe `locuri_utilizatori` |

Toate încep cu `SET NAMES utf8mb4`: clientul `mysql` din Windows citește implicit fișierele în
`cp850` și strică diacriticele (problemă găsită de testul automat, vezi jurnalul).

### Accesul din PHP (`includes/db.php`)
- `conectareBd()` deschide conexiunea o singură dată pe cerere, cu `mysqli_report` (erorile devin
  excepții) și `mysqli_set_charset(..., 'utf8mb4')`.
- Dacă lipsește `config.php` sau conectarea eșuează: detaliile merg în jurnalul serverului
  (`error_log`), vizitatorul primește un mesaj general și codul 503.
- Orice valoare de la utilizator trece printr-o interogare pregătită:
  `mysqli_prepare` → `mysqli_stmt_bind_param` → `mysqli_stmt_execute`.
  Fără valori de la utilizator (lista punctelor), o interogare simplă este suficientă.

### Conturi și sesiuni (M4, M5)

**Cont nou** (`login.php`, `actiune=inregistrare`):
1. Verifică tokenul CSRF.
2. Validează pe server: nume `^[A-Za-z0-9._-]{3,30}$`, parolă de 8–72 de octeți (bcrypt ignoră
   ce trece de 72), cele două parole identice.
3. `adaugaUtilizator($nume, password_hash($parola, PASSWORD_DEFAULT))`, interogare pregătită.
4. Eroarea 1062 (cheia `UNIQUE`) → „nume deja folosit”. Colația `utf8mb4_unicode_ci` nu face
   diferența între majuscule și minuscule, deci `Seba` și `seba` sunt același nume.
5. `conecteaza()` și redirecționare 303 la `harta.php` (Post/Redirect/Get).

**Autentificare** (`actiune=login`): `gasesteUtilizator()` → `password_verify()`. Pentru un nume
inexistent se verifică un hash fals (`HASH_FALS`), ca timpul de răspuns să fie același. Un singur
mesaj: „Utilizator sau parolă greșită.”

**Limita de încercări** (`includes/limitare.php`, M9): înainte de verificarea parolei,
`loginBlocat()` numără greșelile din ultimele 15 minute (`esecuriRecente()`), pentru nume și pentru
adresa IP (`REMOTE_ADDR`, nu `X-Forwarded-For`, care poate fi falsificat). La 5 greșeli pe nume sau 20 pe
adresă, răspunsul este HTTP 429, cu `Retry-After: 900` și mesajul „Prea multe încercări greșite”, fără să
se mai verifice parola, la fel pentru nume existente și inexistente. O greșeală adaugă două rânduri
(`noteazaEsec()`); o autentificare reușită șterge rândurile numelui și pe cele mai vechi de o zi
(`stergeEsecuri()`), dar nu și pe ale adresei, ca intrarea în propriul cont să nu reseteze limita pentru
alte nume. Cheile sunt `hash_hmac('sha256', 'nume:' . strtolower($nume), $cheie)` și `hash_hmac('sha256', 'ip:' . $ip, $cheie)`, cu `$cheie` = `cheie_limitare` din `config.php`. Un SHA-256 fără cheie nu ar ajunge: cele circa 4 miliarde de adrese IPv4 pot fi încercate toate în câteva minute, deci adresa s-ar putea afla din hash.

**Sesiunea** (`includes/sesiune.php`): numele cookie-ului `pai_sesiune`, calea `/pai/`,
`HttpOnly`, `SameSite=Lax`, `Secure` pe HTTPS, `session.use_strict_mode`. `conecteaza()` apelează
`session_regenerate_id(true)`. După 30 de minute fără activitate, utilizatorul este uitat. Paginile
site-ului personal nu pornesc sesiunea, deci vizitatorii lor nu primesc cookie.

**Ieșire:** `logout.php?token=…` → `deconecteaza()`: golește `$_SESSION`, expiră cookie-ul,
`session_destroy()`, apoi `login.php?iesire=1`. Fără token valid, nu se întâmplă nimic.

### Completarea automată (M6)

`login.php` încarcă jQuery 3.7.1 și jQuery UI 1.13.2 de pe code.jquery.com, cu `integrity`
(hash SRI) și `crossorigin="anonymous"`; `includes/subsol.php` acceptă pentru asta intrări de forma
`['src' => ..., 'integrity' => ...]`. Doar pagina de autentificare încarcă bibliotecile.

`js/autocomplete.js` activează `autocomplete` pe `#login-user` (`minLength: 2`, `delay: 250`).
jQuery UI trimite `api/utilizatori.php?term=...` și afișează numele cu `.text()`. Lista este
stilizată în `style.css`, fără tema jQuery UI.

`api/utilizatori.php`:
1. Acceptă doar un șir de 2–30 de caractere permise într-un nume (`[A-Za-z0-9._-]`); altfel `[]`.
2. `addcslashes($text, '%_\\')` + `%`: `_` devine caracter obișnuit, `%` final înseamnă „începe cu”.
3. `SELECT user FROM users WHERE user LIKE ? ORDER BY user LIMIT 10` (interogare pregătită).
4. `json_encode` cu `JSON_HEX_*`, antetele `Content-Type: application/json`,
   `X-Content-Type-Options: nosniff`, `Cache-Control: no-store`.

Lista arată ce conturi există (user enumeration): tema o cere; limitele de mai sus o reduc.

### Harta (M7)

Furnizorul se alege în `includes/config.php`:

| `harta_furnizor` | Ce se încarcă | Cheie |
|---|---|---|
| `demo` (implicit) | Leaflet 1.9.4 de pe unpkg (CSS și JS, cu SRI), hărți OpenStreetMap | nu |
| `google` | `maps.googleapis.com/maps/api/js?...&callback=pornesteHartaGoogle` (async, fără SRI: încărcătorul Google se schimbă) | `google_maps_cheie`, cu facturare |

`google` fără cheie → `demo`. Cheie refuzată → `gm_authFailure()` încarcă Leaflet (aceleași hash-uri SRI, trimise în JSON)
și afișează harta demo cu o notă; doar dacă nici Leaflet nu se încarcă apare un mesaj de eroare.

**De ce un mod demo:** API-ul Google Maps JavaScript cere un proiect Google Cloud cu facturare
activată, chiar și în limitele gratuite. Un abonament Gemini nu ajută: este facturat separat.

**Datele:** `harta.php` → `toatePunctele()` → JSON în `<script id="date-harta" type="application/json">`
(`json_encode` cu `JSON_HEX_*`): `{furnizor, puncte: [{lat, lng, descriere}]}`.

**`js/harta.js`:**
- demo: `L.circleMarker` verde pentru fiecare punct, `bindTooltip` (descrierea la hover) și
  `bindPopup` (descriere + coordonate). Ambele primesc **elemente DOM** create cu `textContent`;
  un șir ar fi inserat de Leaflet ca HTML. `fitBounds` pe toate marcajele.
- google: `importLibrary('maps')` și `('marker')`, `AdvancedMarkerElement` + `PinElement` verde
  (`google.maps.Marker` este depreciat), `mapId: 'DEMO_MAP_ID'`, `InfoWindow` cu același conținut DOM.
- dacă Leaflet nu s-a încărcat (CDN indisponibil): mesaj în locul hărții; lista de sub hartă rămâne.

`.harta-mare` are `isolation: isolate`, ca straturile Leaflet (z-index până la 1000) să nu acopere
meniul. `includes/antet.php` acceptă `$stiluri` (CSS de pe CDN cu SRI), `includes/subsol.php`
acceptă scripturi `async` fără SRI.

### Progresul călătoriilor și turul locurilor

Pagina hărții are un panou în stil de joc, calculat pe server din locurile din `points`
(`includes/progres.php`), deci apare și fără JavaScript:

- **Acasă** este locul cu cel mai mic `ID` (primul adăugat); distanțele se calculează de acolo, cu
  formula haversine (raza Pământului 6371 km).
- **XP:** 100 pentru fiecare loc + 50 pentru fiecare realizare deblocată. **Nivel:** ⌊XP / 250⌋ + 1;
  bara de progres (`<progress>`) arată XP-ul din nivelul curent.
- **Realizări:**

| Realizare | Condiție |
|---|---|
| 👣 Primul pas | cel puțin un loc |
| 🧭 Explorator | cel puțin 5 locuri |
| 🎒 Călător | cel puțin 10 locuri |
| 🚗 Drum lung | un loc la peste 100 km de casă |
| ✈️ Departe de casă | un loc la peste 500 km de casă |
| 🌐 Roza vânturilor | locuri la nord, sud, est și vest de casă (fiecare la cel puțin 0,1°) |

  Realizările blocate sunt estompate și au textul „🔒 blocată”, nu doar altă culoare.

**Turul locurilor** (`js/harta.js`, obiectul `explorare`): bara ◀ ▶ de sub hartă trece prin locuri în
ordinea adăugării, ca prin nivelurile unui joc. Harta zboară la loc (`flyTo` în Leaflet, `panTo` în
Google; fără animație cu `prefers-reduced-motion`) și îi deschide fereastra; textul arată „Locul 2 din 7”,
numele și distanța de casă (`distanta_km`, trimisă din PHP în JSON). Merge și cu săgețile stânga / dreapta,
iar un click pe un marcaj continuă turul de acolo. Fiecare furnizor de hărți își dă propria funcție
`mergiLa(i)`, deci turul funcționează în modul demo, în modul Google și în harta de rezervă. Bara este
ascunsă (`hidden`) până o pornește JavaScript.

### Panoul de administrare

**Cine are acces:** numele din `config.php` → `'admini' => ['seba']`, comparate fără diferență de
majuscule (`esteAdmin()`). Lista stă în configurare, nu într-o coloană nouă, ca tabelul `users` să
rămână exact cel din enunț. Ceilalți utilizatori autentificați primesc 403, iar vizitatorii
neautentificați sunt trimiși la `login.php`.

**Două conturi de bază de date:**

| Cont | Drepturi | Folosit de |
|---|---|---|
| `pai_app` | `SELECT`, `INSERT` pe `pai_proiect` | toate paginile publice și aplicația |
| `pai_admin` | `points`: `SELECT`, `INSERT`, `UPDATE`, `DELETE`; `users`: `SELECT`, `DELETE` | doar `admin.php` (`includes/db-admin.php`) |

Astfel, o greșeală în paginile publice tot nu poate șterge nimic, iar panoul nu poate crea conturi și
nu poate schimba parole.

**Ce face:** statistici (locuri, conturi, administratori); formular pentru un loc nou sau pentru
modificarea unuia (`admin.php?loc=ID`), cu o hartă Leaflet: click sau tragerea marcajului completează
coordonatele, iar scrierea lor mută marcajul; tabel cu locurile (modifică / șterge); tabel cu conturile
(șterge, cu excepția administratorilor).

**Reguli:** token CSRF în fiecare formular; confirmare în browser înainte de ștergere (`data-confirmare`,
`js/admin.js`); validare pe server (latitudine ±90, longitudine ±180, virgula acceptată ca separator
zecimal, descriere de 1–255 caractere); după fiecare modificare, redirecționare 303 cu un mesaj păstrat
o singură dată în sesiune. Un cont șters este deconectat la următoarea cerere: `includes/auth.php`
verifică la fiecare pagină protejată dacă numele mai există.

**Căutarea unui loc (v0.13.0):** cu Google Maps (`harta_furnizor` = `google` și o cheie), deasupra
coordonatelor apare o bară de căutare Google Places (`PlaceAutocompleteElement`, din biblioteca `places`).
Când alegi un rezultat, `js/admin.js` cere detaliile locului (`fetchFields`: `displayName`, `location`),
completează latitudinea, longitudinea (6 zecimale) și descrierea (maximum 255 de caractere) și mută
marcajul pe harta Leaflet. Salvarea trece prin același formular și aceeași validare pe server ca înainte:
căutarea doar completează câmpurile. Containerul (`#cautare-loc`) este `hidden` până când bara Google s-a
creat; dacă scriptul e blocat, cheia e refuzată (`gm_authFailure`) sau o cerere e respinsă (`gmp-error`),
bara rămâne ascunsă și formularul merge mai departe completat de mână. Încărcătorul Google vine după
`js/admin.js`, care definește funcția apelată la final (`callback=pornesteCautarea`). Cheia trebuie să
aibă activat și *Places API (New)*.

### Harta publică (comutator, v0.13.0)

Pentru proiect, harta rămâne pagina protejată. Site-ul pus online, în schimb, trebuie să-i arate harta
oricui (angajatori, colaboratori), iar autentificarea să rămână doar pentru administrare. Două setări din
`config.php` schimbă asta, fără alt cod pe server:

| Setare | Implicit (proiectul) | Site-ul public | Efect |
|---|---|---|---|
| `harta_publica` | `false` | `true` | `harta.php` se deschide și fără cont: titlul este „Harta călătoriilor”, fără butoanele de ieșire și de administrare |
| `inregistrare_deschisa` | `true` | `false` | `login.php` nu mai are formularul de cont nou, un POST trimis direct primește 403, iar autocomplete-ul întoarce mereu o listă goală |

Funcțiile `hartaPublica()` și `inregistrareDeschisa()` (`includes/db.php`) citesc setările.
`harta.php` setează `$accesFaraCont` înainte de `includes/auth.php`, care atunci nu mai trimite vizitatorul
la autentificare. Fără cele două rânduri în `config.php`, comportamentul este cel cerut în enunț.

### Site privat și site-ul fiecărui utilizator (10.12.2026)

**Autentificarea întâi.** Cu `'site_privat' => true` în `config.php`, orice pagină îl trimite pe vizitator la
`login.php`. Poarta este `includes/poarta.php`, cerută de `antet.php` înainte de orice ieșire: o pagină nouă
este protejată automat. Doar `login.php`, `403.php` și `404.php` o deschid (`$paginaDeschisa = true`).
Pe site-ul de curs (implicit), un vizitator fără cookie de sesiune nu primește sesiune, ca înainte.

**Cine ce vede.**

| Cine | Site de curs (implicit) | Site privat |
|---|---|---|
| Vizitator | portofoliul, ca până acum | doar `login.php` |
| Administratorul (`seba`) | portofoliul, harta, panoul de administrare | la fel, după autentificare |
| Alt cont | pagina proprie, harta cu locurile lui Seba și cu locurile proprii, profilul | doar pagina proprie, harta cu locurile proprii și profilul |

**Profilul (`profil.php`).** Contul își alege numele afișat, titlul, descrierea, informațiile, una dintre
8 teme gata făcute (mint, cyber, ocean, apus, pădure, roz, noapte, hârtie), culoarea principală și a doua
culoare (`<input type="color">`, o temă nouă propune perechea ei), fontul (sans / mono / serif), colțurile
(rotunjite / drepte), fundalul (grilă / puncte / simplu / degradeu) și mărimea textului (normală / mare /
foarte mare, ca clasă pe `<html>`, deci cresc și dimensiunile în `rem`). `js/profil.js` arată alegerile pe
loc, înainte de salvare; ce se păstrează hotărăsc doar verificările de pe server. Fiecare câmp are o listă de valori permise sau o lungime maximă, iar baza de date
repetă regulile (`CHECK` pe culoare, `ENUM`-uri). Textul se afișează cu `e()` și `nl2br`, niciodată ca HTML.
Designul ajunge pe `<body>` prin clase (`tema-noapte`, `font-mono`, `colturi-drepte`, `fundal-puncte`).
Temele noi folosesc `body:not(.tema-cyber).tema-…`, deci butonul de temă din meniu trece în continuare la cyber
și înapoi. Culorile vin din `tema.php`, o foaie de stil cu `--accent` și `--accent-2` validate din nou
(`#rrggbb`), deci CSP-ul nu are nevoie de stiluri inline. MariaDB din XAMPP nu e în modul strict, așa că o
valoare din afara unui `ENUM` ar deveni `''` fără eroare: `CHECK`-urile din `profiluri` o refuză.

**Locurile proprii.** Pe `harta.php`, un cont adaugă locuri (un click pe hartă completează coordonatele) și le
șterge. ID-ul contului vine din sesiune, verificat de `auth.php`, niciodată din formular. Ștergerea are
proprietarul în `WHERE`, deci ID-ul locului altcuiva nu șterge nimic. Un cont are cel mult 100 de locuri
(numărarea și inserarea sunt o singură instrucțiune).

**Tabelele noi.** `profiluri` (un rând pe cont) și `locuri_utilizatori`, ambele cu `FOREIGN KEY` spre
`users(ID)` și `ON DELETE CASCADE`: când administratorul șterge un cont, dispar și profilul, și locurile lui.
Tabelele din enunț (`users`, `points`) rămân neschimbate.

**Toate paginile portofoliului, pentru fiecare cont.** Un cont obișnuit are aceleași pagini ca Seba: Acasă,
Despre, Proiecte (cu pagina fiecărui proiect), CV, Contact, plus harta. Fiecare pagină (`despre.php` etc.)
verifică `$siteUtilizator` și include varianta din `includes/site-utilizator/`, cu aceleași clase CSS, dar cu
datele contului. Conținutul se scrie în `continut.php`: secțiuni Despre, experiență, educație, grupuri de
competențe și proiecte (tabelele `sectiuni_utilizatori` și `proiecte_utilizatori`, cel mult 20 pe tip).
Fiecare modificare e un POST cu token CSRF, apoi redirect; proprietarul este în `WHERE`, deci ID-ul intrării
altcuiva nu schimbă nimic, iar `proiect.php?id=` al altcuiva dă 404. Linkurile acceptă doar `http(s)://`
(verificat în PHP și cu `CHECK` în bază), deci un `javascript:` nu ajunge niciodată într-un `href`.

**Contact, culori, fotografie.** `profil.php` mai primește email, telefon, locație, GitHub, LinkedIn și site,
plus culoarea fundalului și a cardurilor. `tema.php` alege singur textul închis sau deschis, după contrastul
WCAG cu ambele culori, deci nicio alegere nu face site-ul ilizibil. Fotografia (JPEG, PNG sau WebP, cel mult
2 MB) e verificată după conținut (`finfo`, `getimagesize`), redesenată cu GD într-un JPEG nou de 320 × 320
(dispar codul ascuns și datele EXIF, de exemplu locația GPS) și salvată cu un nume aleator în `incarcari/`,
în afara `www/`. Doar `poza.php` o servește, doar proprietarului. Când administratorul șterge contul, se
șterge și fișierul pozei. GD vine oprit în XAMPP (`;extension=gd` în `php.ini`): fără el, încărcarea apare ca indisponibilă.

---

## 9. Securitate

| Amenințare | Măsură | Unde |
|---|---|---|
| **XSS** (cod injectat în pagină) | `e()` = `htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')` pe orice valoare afișată | toate paginile |
| XSS din date externe | `textContent`, nu `innerHTML`, pentru datele din API-ul GitHub | `js/proiecte.js` |
| XSS în JSON-ul din `<script>` | `json_encode` cu `JSON_HEX_*`: `<` devine `\u003C`, deci nu poate închide tag-ul | `includes/antet.php` |
| **Local File Inclusion** (`?lang=../../fisier`) | Lista permisă `['ro', 'en']`; numele fișierelor sunt fixe în cod | `includes/limba.php` |
| Intrări invalide în adresă | `filter_input(..., FILTER_VALIDATE_INT, min_range 1)`, altfel 404 | `proiect.php` |
| Furtul / folosirea cookie-ului | `HttpOnly`, `SameSite=Lax`, `Secure` pe HTTPS | `includes/limba.php` |
| Listarea fișierelor din foldere | `Options -Indexes` | `www/.htaccess` |
| Accesul direct la codul comun | `Require all denied` | `www/includes/.htaccess` |
| Expunerea `.git`, documentelor, SQL | Rădăcina web este doar `www/` (junction) | structura proiectului |
| Pagina deschisă controlează site-ul (*tabnabbing*) | `rel="noopener noreferrer"` pe linkurile cu `target="_blank"` | toate paginile |
| Parole în depozitul git | `www/includes/config.php` în `.gitignore` | `.gitignore` |
| **SQL injection** | Interogări pregătite pentru orice valoare de la utilizator | `includes/db.php` |
| Drepturi excesive în baza de date | Contul `pai_app`: doar `SELECT`, `INSERT` pe `pai_proiect` (plus `DELETE` pe `incercari_login`) | `sql/utilizator.sql` |
| Detalii tehnice în erori | `error_log` + mesaj general, HTTP 503 | `includes/db.php` |
| Date invalide în tabele | `NOT NULL`, `UNIQUE`, `CHECK` pe coordonate | `sql/schema.sql` |
| **Parole furate din baza de date** | `password_hash` (bcrypt, sare aleatorie), `password_verify` | `login.php` |
| Ghicirea numelor de utilizator | Același mesaj și același timp de răspuns pentru nume sau parolă greșită | `login.php` |
| **Ghicirea parolei (brute force)** | 5 greșeli pe nume / 20 pe adresă în 15 minute → HTTP 429; nume și adrese doar ca HMAC-SHA-256 cu cheie secretă | `includes/limitare.php` |
| **Session fixation** | `session_regenerate_id(true)` după autentificare; `use_strict_mode` | `includes/sesiune.php` |
| Furtul cookie-ului de sesiune | `HttpOnly`, `SameSite=Lax`, `Secure` pe HTTPS, expirare la 30 de minute | `includes/sesiune.php` |
| **CSRF** | Token aleatoriu în sesiune, `hash_equals`, în formulare și în linkul de ieșire | `login.php`, `logout.php` |
| Listarea tuturor utilizatorilor prin autocomplete | Minimum 2 caractere, „începe cu”, `LIMIT 10`, `%` refuzat, `_` escapat | `api/utilizatori.php` |
| JSON interpretat ca HTML | `application/json`, `nosniff`, `JSON_HEX_*` | `api/utilizatori.php` |
| Bibliotecă modificată pe CDN | Versiuni fixe + `integrity` (SRI) | `login.php`, `includes/subsol.php` |
| XSS prin descrierile de pe hartă | JSON cu `JSON_HEX_*`, apoi elemente DOM cu `textContent` în etichete și ferestre | `harta.php`, `js/harta.js` |
| Cheia Google Maps | În `config.php`; restricționată la adresa site-ului în Google Cloud | `includes/config.php` |
| Acces la panou fără drept | `esteAdmin()` după autentificare; 403 pentru ceilalți, inclusiv pentru cereri POST | `admin.php` |
| Drepturi de modificare în paginile publice | Cont separat `pai_admin`, folosit doar de panou | `sql/admin.sql`, `includes/db-admin.php` |
| Ștergerea propriului cont de administrator | Conturile de administrator nu au buton și sunt refuzate și pe server | `admin.php` |
| Sesiunea unui cont șters | `auth.php` verifică existența contului la fiecare cerere | `includes/auth.php` |
| Pagina protejată în cache / istoric | `Cache-Control: no-store`, redirecționare fără sesiune | `includes/auth.php` |
| **XSS care ar scăpa de escapare** | `Content-Security-Policy`: scripturi doar din `'self'`, `code.jquery.com`, `unpkg.com` și domeniile Google Maps; fără `unsafe-inline` / `unsafe-eval` | `www/.htaccess` |
| **Clickjacking** | `frame-ancestors 'none'` și `X-Frame-Options: DENY` | `www/.htaccess` |
| Tipuri de fișiere ghicite | `X-Content-Type-Options: nosniff` pe orice răspuns (o singură dată) | `www/.htaccess` |
| Informații despre server | `X-Powered-By` eliminat; `Permissions-Policy` oprește camera, microfonul, locația | `www/.htaccess` |
| Conturi străine pe site-ul public | `inregistrare_deschisa` = `false`: fără formular, POST refuzat cu 403 | `login.php` |
| Numele administratorului aflat prin autocomplete | Pe site-ul public, API-ul întoarce mereu `[]` | `api/utilizatori.php` |

### Content Security Policy (v0.12.0)
Revizuirea codului (M8–M9) a arătat că site-ul nu are JavaScript inline (`<script>` cu cod, `onclick=`,
`javascript:`) și nici `innerHTML`. De aceea politica poate interzice complet scripturile inline: chiar dacă un
text ar scăpa vreodată de `e()`, browserul nu l-ar executa. Singura excepție este `style-src 'unsafe-inline'`,
fiindcă Google Maps și Leaflet își adaugă singure stilurile. Domeniile Google sunt cele din ghidul oficial
(*Maps JavaScript API – Content Security Policy Guide*). Blocul `<script type="application/json">` cu
textele pentru JavaScript nu este afectat: browserul nu execută date JSON.

Verificare în browser (Chrome DevTools): un script inline injectat de test este blocat, iar paginile reale nu
au nicio eroare în consolă: Acasă, Despre, Proiecte (cu datele live din GitHub), Proiect, CV, Contact,
autentificarea cu autocomplete și harta, atât în modul demo (Leaflet și imaginile OpenStreetMap), cât și cu
Google Maps (harta desenată, marcajele, fereastra la click și turul ◀ ▶).

---

## 10. Accesibilitate

- HTML semantic: `header`, `nav`, `main`, `section`, `article`, `aside`, `footer`.
- Pagina activă din meniu are `aria-current="page"`; butoanele și linkurile doar cu iconiță au `aria-label`
  (GitHub, LinkedIn, Email), iar iconițele SVG sunt `aria-hidden`.
- Salutul scris literă cu literă are o copie completă pentru cititoarele de ecran.
- Cardurile de proiect rămân `article`; titlul fiecăruia este un `<button>` real, deci fereastra se
  deschide cu Tab + Enter sau Space, fără `role="button"` pe tot cardul; fereastra se închide cu Esc.
- Titlurile coboară fără salturi (`h1` → `h2` → `h3`), inclusiv pe Contact.
- Audit Lighthouse (13.11.2026, simulare de telefon): 100 la accesibilitate, bune practici și SEO pe
  Acasă, Despre, Proiecte, CV și Contact.
- Fiecare imagine are text `alt`; contrastul textului respectă nivelul WCAG AA (4,5:1).
- Animațiile se opresc cu `prefers-reduced-motion`.
- Layout-ul se adaptează la telefon (o coloană sub 760 px).
- Focusul de la tastatură are un contur vizibil, în culoarea site-ului, pe orice link, buton sau câmp
  (`:focus-visible`, deci nu apare la click cu mouse-ul).

---

## 11. Testare

### Teste automate
`bash teste/verificare.sh` (Apache și MySQL pornite). Rezultat pe 11.12.2026: **376 / 376 trecute**, iar `php teste/verificare-bd.php` **48 / 48**. Cu `ADMIN_USER` și `ADMIN_PASS` se adaugă 18 verificări: **394 / 394** pe 11.12.2026.
Scriptul presupune setările proiectului (harta protejată, înregistrare deschisă): dacă `config.php` are
setările site-ului public, se oprește cu o explicație.

| Grup | Ce verifică |
|---|---|
| Sintaxă PHP | `php -l` pe toate fișierele PHP |
| Dicționare | `ro.php` și `en.php` au exact aceleași chei |
| Pagini | Fiecare pagină răspunde cu 200 |
| 404 | Pagini inexistente și `id`-uri invalide (`0`, `-1`, `999`, `abc`, `<script>`, lipsă) |
| 403 | `includes/`, dicționarele, `.htaccess` și folderele fără index |
| Limbă | Redirecționare 303, cookie `HttpOnly` și `SameSite=Lax`, păstrarea `?id=` |
| Atacuri | `?lang=../../...`, `en%00`, `EN`, `fr`, `<script>`, cookie falsificat → rămâne română |
| Escapare | Un `<script>` trimis în adresă nu apare neescapat în pagină |
| Conturi și sesiuni | Prin formularele reale: fără token CSRF, nume `<b>x</b>`, parolă scurtă, parole diferite, cont nou, hash `$2y$` în baza de date, nume dublat (și cu majuscule), cookie `HttpOnly` / `SameSite`, identificator nou după autentificare, `no-store`, ieșire fără și cu token, parolă greșită, nume inexistent, `x' OR '1'='1`. Conturile `zz_test_*` sunt șterse la final. |
| Hartă | Pagina protejată are harta și datele ei, biblioteca (Leaflet cu SRI sau Google); descrierea `<img src=x onerror=alert(1)>` introdusă în baza de date apare escapată în listă, ca `\u003C` în JSON și nicăieri ca etichetă reală |
| Progres (`teste/verificare-progres.php`) | Distanțe (Brașov–Codlea ≈ 12,6 km, Brașov–București ≈ 141 km), fără locuri, 2 / 5 / 10 locuri, „acasă” = cel mai mic `ID`, drum lung, departe de casă, roza vânturilor (4 direcții da, 3 nu), calculul XP și al nivelului |
| Aspect | Salutul complet în HTML (RO și EN), `js/acasa.js` doar pe pagina de start, fără bento grid, 4 informații, fotografia și cronologia pe Despre, carduri-link spre Proiecte și Hartă, `avatar.jpg` și `profil-rotund.jpg` servite, meniul din subsol (6 linkuri) pe 6 pagini și în engleză, nicio paranteză `[EMAIL]` / `[LINKEDIN]` pe Acasă, Contact și CV, câte un card de contact pentru fiecare link completat |
| Pagina hărții | Nivelul, bara XP, cele 6 realizări, bara de explorare ascunsă până la pornirea JavaScript, `distanta_km` în JSON |
| Anteturi de securitate | Pe 5 tipuri de răspuns (pagină, autentificare, 404, CSS, API): CSP prezent, fără `unsafe-inline` / `unsafe-eval` la scripturi, `nosniff` o singură dată; CSP cu `default-src`, `object-src 'none'`, `base-uri`, `form-action`, `frame-ancestors 'none'`; `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, fără `X-Powered-By`; iconița paginii |
| Limita de autentificare | 2 greșeli numărate pentru nume, o autentificare corectă le șterge; după 5 greșeli, a 6-a încercare (chiar cu parola bună) → 429, `Retry-After: 900`, fără autentificare; un nume inexistent blocat la fel; alt nume de pe aceeași adresă merge până la 20 de greșeli; tabelul conține doar hash-uri de 64 de caractere hexazecimale |
| Panou de administrare | Fără autentificare → `login.php`; utilizator obișnuit → 403 (și pentru POST), fără link în pagină; `403.php`. Cu un cont de administrator: CSRF, latitudine 100, descriere goală, adăugare (virgula ca separator), escapare în panou, modificare, ștergere, contul de administrator nu poate fi șters, ștergerea unui cont îl deconectează; bara de căutare Google Places apare doar cu Google Maps, ascunsă până se încarcă, iar încărcătorul vine după `js/admin.js` |
| Conținut și accesibilitate | Nicio paranteză `[...]` rămasă pe Acasă, Despre, Proiecte, CV și Contact (RO și EN); pe Contact, titlurile cardurilor sunt `h2`, LinkedIn și emailul apar; pe Proiecte, niciun `role="button"` și câte un buton pentru fiecare card; paginile proiectelor noi (9, 10); `config.example.php` are harta protejată și înregistrarea deschisă implicit, iar harta cere în continuare cont |
| Autocomplete | JSON cu `nosniff`, un nume găsit după început (și cu majuscule), maximum 10, nimic pentru o literă, `%%`, `__`, `x' OR '1'='1`, `<script>`, gol sau tablou; `_` nu este wildcard (`zzXtest_ac` nu apare pentru `zz_test_ac`); jQuery UI cu SRI |
| Baza de date (`pai_admin`) | Poate `UPDATE` / `DELETE` pe `points` și `DELETE` pe `users` (în tranzacție anulată); nu poate schimba sau crea conturi, nu poate `DROP`, nu poate citi `mysql.user` |
| Baza de date | `teste/verificare-bd.php`: conectarea ca `pai_app`, `utf8mb4`, coloanele, diacriticele, `x' OR '1'='1` nu găsește pe nimeni, `UNIQUE` (1062), `CHECK` (4025), `pai_app` nu poate `DELETE` / `UPDATE` / `DROP` / citi `mysql.user` (1142); coloanele `incercari_login`, `pai_app` poate `DELETE` din el, dar nu `UPDATE` |

Rândurile de test sunt adăugate într-o tranzacție anulată la final (`mysqli_rollback`), deci
baza de date rămâne neschimbată.

### Teste manuale
- Fiecare pagină verificată în Edge, pe desktop și cu emulatorul de telefon (F12, Ctrl+Shift+M).
- CV-ul exportat ca PDF: o singură pagină A4.
- Consola browserului: fără erori JavaScript pe paginile principale.
- Fereastra de proiect: date live pentru depozitele publice, mesaj pentru cele private.

---

## 12. Limitări și pași următori

- Toate informațiile personale sunt completate (v0.13.0): emailul și LinkedIn în
  `www/includes/contacte.php`, limbile, anii din parcurs și rolul în CodeStorm în dicționare.
- Emailul apare în clar pe site; pe site-ul public merită o protecție contra roboților care adună adrese.
- Datele live din GitHub depind de conexiunea la internet și de limita API-ului
  (60 de cereri pe oră, fără autentificare).
- Limita de autentificare poate fi folosită pentru a bloca temporar contul altcuiva (cineva greșește
  intenționat parola de 5 ori). Pentru un site personal, 15 minute de blocare sunt un compromis acceptabil.
- Site-ul rulează local pe HTTP; pe HTTPS, cookie-urile primesc automat `Secure`.
- Modul `google` a fost verificat pe 24.10.2026 cu o cheie reală (cont Google Cloud de probă, credit
  valabil până pe 22.01.2027), restricționată la `http://localhost/*`, `http://127.0.0.1/*` și la
  Maps JavaScript API. După expirarea creditului, pagina trece singură pe harta demo.
- Orașele vizitate se adaugă din panoul de administrare, cu bara de căutare Google Places (sau de mână);
  `sql/date-initiale.sql` are doar locurile de pornire (Brașov, Codlea).
- Culorile marcajelor (vizitat / de vizitat) și fotografiile au nevoie de coloane în plus în
  `points`; se adaugă în M7, după acordul cadrului didactic.
- **M4–M7:** înregistrare, autentificare și sesiuni, autocomplete jQuery, harta cu marcaje colorate.
