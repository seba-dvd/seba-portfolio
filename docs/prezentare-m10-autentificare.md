# Prezentarea M10 – explicarea autentificării

Fișe pentru susținere: `login.php`, `includes/limitare.php`, `includes/auth.php` (și `includes/sesiune.php`, de care depind toate trei). Numerele de rând sunt cele din v0.13.0.

---

## 1. Drumul unei cereri, în 30 de secunde

1. Vizitatorul deschide `harta.php`. Primul rând cere `includes/auth.php`.
2. `auth.php` întreabă sesiunea cine e conectat. Dacă nimeni → redirecționare 303 spre `login.php`.
3. În `login.php` trimite formularul (POST). Verific pe rând: tokenul CSRF → limita de încercări → numele și parola.
4. Parola e bună → `conecteaza()` schimbă ID-ul sesiunii și salvează numele → redirecționare 303 spre `harta.php`.
5. De data asta `auth.php` găsește utilizatorul în sesiune, verifică în bază că, între timp, contul nu a fost șters, și lasă pagina să se încarce, cu `Cache-Control: no-store`.

**Fraza de reținut:** „Fiecare pagină protejată verifică dreptul pe server, la fiecare cerere. Nu mă bazez pe ce ascund în interfață.”

---

## 2. `includes/sesiune.php` – baza

| Rând | Ce face | De ce |
|---|---|---|
| 20 | `session.use_strict_mode = 1` | Serverul refuză un ID de sesiune pe care nu l-a creat el. |
| 22–28 | cookie `httponly`, `samesite=Lax`, `secure` pe HTTPS | JavaScript nu poate citi cookie-ul, deci un XSS nu-l poate fura. Un POST pornit de pe alt site nu primește cookie-ul; la un clic pe un link (navigare GET) cookie-ul se trimite totuși, de aceea tokenul CSRF rămâne protecția principală. |
| 39–43 | expirare după 30 de minute fără activitate | O sesiune uitată deschisă nu rămâne valabilă la nesfârșit. |
| 53 | `session_regenerate_id(true)` la autentificare | Previne **session fixation**: un ID cunoscut de atacator dinainte nu mai valorează nimic după login. |
| 82–93 | token CSRF: `random_bytes(32)`, comparat cu `hash_equals` | Alt site poate face browserul să trimită formularul, dar nu poate citi pagina, deci nu știe tokenul. `hash_equals` compară în timp constant. |

**Față de laboratorul 3:** acolo `session_id("mainID")` dădea **aceeași** sesiune tuturor vizitatorilor. La mine ID-ul e aleator și se schimbă la login.

---

## 3. `login.php`

**Structura:** două formulare (login și cont nou) pe aceeași pagină. Ambele trimit spre același fișier, iar câmpul ascuns `actiune` spune care dintre ele a fost trimis.

| Rând | Ce face | De ce |
|---|---|---|
| 18 | `HASH_FALS`, un hash bcrypt fără nicio parolă în spate | Pentru un nume inexistent rulez totuși `password_verify`. Răspunsul durează la fel de mult, deci timpul nu arată ce nume există (**timing attack** / enumerarea conturilor). |
| 27–30 | deja conectat → du-te la hartă | |
| 40 | verific întâi tokenul CSRF | Abia apoi fac orice altceva. |
| 50 | `REMOTE_ADDR`, nu `X-Forwarded-For` | Antetul `X-Forwarded-For` îl poate scrie oricine. Adresa conexiunii nu poate fi falsificată. |
| 52–57 | blocat → HTTP **429** + `Retry-After` | Refuz fără să mai verific parola. Același răspuns pentru nume reale și inexistente. |
| 25 + 61 | caut contul **doar** dacă numele respectă regula `MODEL_NUME` | Baza de date compară numele „larg” („seba”, „sebá”, „seba” + spațiu fără întrerupere găsesc același cont), dar limita numără fiecare scriere separat. Fără verificare, cineva ar ocoli limita de 5 cu variante ale numelui. Acum un cont = un contor. |
| 61–62 | caut contul cu interogare pregătită, apoi `password_verify` | Parola nu e niciodată comparată în clar. În bază stă doar hash-ul bcrypt. |
| 64–68 | succes → șterg eșecurile numelui, `conecteaza()`, **303** | Post/Redirect/Get: un refresh pe hartă nu retrimite formularul. |
| 70–72 | eșec → notez, **un singur mesaj** pentru ambele cazuri | Nu spun dacă greșit e numele sau parola. |
| 74–77 | înregistrare închisă (site public) → **403** | Formularul nu apare deloc, dar o cerere trimisă manual e refuzată tot pe server. |
| 25, 83 | nume: `MODEL_NUME`, `^[A-Za-z0-9._-]{3,30}$` | Numele apare pe pagini și în autocomplete, deci accept doar caractere sigure. |
| 86–91 | parola: minimum 8, maximum 72 de octeți | bcrypt ignoră tot ce trece de 72 de octeți. Prefer să refuz decât să tai parola pe ascuns. |
| 98 | `password_hash(..., PASSWORD_DEFAULT)` | bcrypt cu sare aleatoare, inclusă în hash. |
| 102–106 | eroarea MySQL **1062** → „nume ocupat” | Unicitatea o garantează baza de date (cheia `UNIQUE`), nu un `SELECT` făcut înainte, deci nici două cereri simultane nu creează două conturi cu același nume. |
| 153, 175 | `e(...)` la orice afișare | Escapare HTML: textul introdus de utilizator nu devine cod. |
| 183, 188 | `pattern`, `minlength`, `maxlength` în HTML | Doar ajută utilizatorul. Regula adevărată e cea de pe server (rândurile 83–91). |

---

## 4. `includes/limitare.php` – limita de încercări

**Ideea:** fiecare login greșit adaugă **două** rânduri în `incercari_login`, unul pentru nume și unul pentru IP.

- **5 greșeli pe nume** în 15 minute → protejez **un cont** de cineva care încearcă multe parole.
- **20 de greșeli pe IP** în 15 minute → opresc **un vizitator** care încearcă multe nume.

| Rând | Ce face | De ce |
|---|---|---|
| 24–44 | cheile sunt `hash_hmac('sha256', 'nume:' . strtolower($nume), $secret)` și `hash_hmac('sha256', 'ip:' . $ip, $secret)` (în PHP, concatenarea e cu punct), cu cheia secretă `cheie_limitare` din `config.php` | În tabel nu stă nici numele, nici adresa. Cheia secretă contează: există doar ~4 miliarde de adrese IPv4, deci un SHA-256 simplu s-ar inversa în câteva minute încercându-le pe toate. Fără cheie, asta e imposibil. Prefixele `nume:` / `ip:` despart cele două feluri de chei, iar `strtolower` face ca „Seba” și „seba” să aibă același contor. |
| 41 | `strtolower` | Tabelul `users` compară numele fără diferență între litere mari și mici, deci „Seba” și „seba” trebuie să numere împreună. |
| 52–53 | `COUNT(*) ... moment > NOW() - INTERVAL ? MINUTE` | **Fereastră glisantă:** contează doar eșecurile din ultimele 15 minute. Blocarea se ridică singură, fără cron. |
| 67–68 | blocat dacă numele **sau** IP-ul a depășit limita | |
| 88–96 | la login reușit șterg doar eșecurile **numelui** și rândurile mai vechi de o zi | IP-ul își păstrează contorul: cineva nu poate „reseta” limita intrând în propriul cont între încercări pe alte nume. Rândurile vechi se curăță singure. |

**De ce în bază, nu în sesiune?** Atacatorul poate șterge cookie-ul și primește o sesiune nouă. Contorul din bază nu-l poate șterge.

---

## 5. `includes/auth.php` – paza paginilor protejate

| Rând | Ce face | De ce |
|---|---|---|
| 11 | `utilizatorConectat()` | Citește numele din sesiune și verifică expirarea. |
| 12–21 | contul trebuie să existe **și** să aibă același ID ca în sesiune → altfel deconectare | Dacă adminul șterge un cont, utilizatorul e scos **la următoarea cerere**. Compar ID-ul, nu numele: dacă cineva își face un cont nou cu numele șters, sesiunea veche nu intră în contul nou. |
| 22–25 | neconectat → 303 spre `login.php` + **`exit`** | Fără `exit`, PHP ar continua să trimită pagina după antetul de redirecționare. |
| 22 | `$accesFaraCont` | O pagină poate permite și vizitatori (comutatorul `harta_publica`). Implicit, nu permite. |
| 29 | `Cache-Control: no-store` | După deconectare, butonul Înapoi nu mai poate arăta pagina din cache. |

---

## 6. Întrebări probabile și răspunsuri scurte

- **De ce bcrypt și nu SHA-256 pentru parole?** SHA-256 e făcut să fie rapid, deci un atacator încearcă miliarde de parole pe secundă. bcrypt e lent intenționat și are sare, deci două parole identice au hash-uri diferite.
- **De ce HMAC-SHA-256 la limitare, și nu bcrypt?** Nu ascund un secret, doar evit să stochez numele și IP-ul, iar căutarea trebuie să fie exactă și rapidă: bcrypt are sare aleatoare, deci aceeași adresă ar da alt hash de fiecare dată. Cheia secretă din HMAC împiedică inversarea prin încercarea tuturor adreselor IPv4. Fără ea ar fi doar pseudonimizare.
- **Ce e CSRF?** Un site străin face browserul tău, care e deja autentificat, să trimită o cerere aici. Tokenul secret din formular blochează asta.
- **De ce 303 și nu 302?** 303 spune explicit „continuă cu GET”, adică exact ce trebuie după un POST.
- **De ce 429?** E codul standard „Too Many Requests”, iar `Retry-After` spune cât trebuie să aștepte clientul.
- **Cum previi SQL injection?** Interogări pregătite `mysqli_prepare` + `bind_param` peste tot. În plus, contul `pai_app` are doar drepturi de citire și adăugare.
- **Ce se întâmplă dacă cineva ghicește ID-ul sesiunii?** ID-ul are destulă entropie ca să nu poată fi ghicit, cookie-ul e `HttpOnly`, iar `use_strict_mode` refuză ID-urile inventate.

---

## 7. Puncte slabe – spune-le tu înainte să le găsească profesorul

1. **Verificarea limitei nu e atomică.** `loginBlocat()` numără, apoi `noteazaEsec()` inserează. Câteva cereri trimise exact simultan pot trece de 5 încercări. Remediu: o tranzacție sau un contor actualizat cu `INSERT ... ON DUPLICATE KEY UPDATE`.
2. **Blocarea pe nume poate fi folosită împotriva unui utilizator.** Cineva greșește intenționat de 5 ori parola contului „seba” și îl blochează 15 minute. E compromisul obișnuit. Alternativa ar fi un CAPTCHA după câteva greșeli.
3. **Adminul e recunoscut după nume** (`'admini' => ['seba']` în `config.php`). Sesiunile sunt legate de ID (din 08.12), deci un cont recreat nu moștenește sesiunea veche. Rămâne cazul instalării noi cu înregistrarea deschisă: primul care își face contul „seba” devine admin. Remediu: o coloană `rol` sau lista `admini` goală în `config.example.php`.
4. **În spatele unui proxy**, `REMOTE_ADDR` ar fi adresa proxy-ului, deci toți vizitatorii ar împărți limita de 20. Pe XAMPP nu e cazul.

---

## 8. Demonstrația live (ordinea sugerată)

1. `harta.php` fără cont → redirecționat la login (Rețea: 303).
2. Parolă greșită de 5 ori → al 6-lea răspuns e 429 (DevTools → Rețea).
3. În phpMyAdmin: `incercari_login` conține doar hash-uri.
4. Login corect → harta. DevTools → Aplicație → Cookies: `pai_sesiune` are `HttpOnly` și `SameSite=Lax`.
5. Ieșire → butonul Înapoi nu mai arată harta.

> Înainte de demonstrație: în `config.php` fără `'harta_publica' => true`, și golește `incercari_login` după pasul 2.
