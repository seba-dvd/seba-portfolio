# Seba. – portofoliul lui David Sebastian Pilat

Site personal în română și engleză: cine sunt, la ce lucrez, CV-ul și datele de contact.
Student în ultimul an la Telecomunicații (Universitatea Transilvania din Brașov), în căutarea unui
stagiu sau a unui post de junior în securitate cibernetică.

Paginile personale folosesc tema **mint**, iar proiectele tema **cyber**, cu tranziții animate între ele.

| Pagină | Română | Engleză |
|---|---|---|
| Acasă | `/` | `/en` |
| Despre | `/despre` | `/en/about` |
| Proiecte | `/proiecte` | `/en/projects` |
| Un proiect | `/proiecte/straja` | `/en/projects/straja` |
| CV (se poate salva ca PDF) | `/cv` | `/en/cv` |
| Contact | `/contact` | `/en/contact` |

## Cum funcționează

Paginile sunt scrise ca șabloane PHP în `www/`. `construieste.php` le rulează o dată și scrie HTML
simplu în `public/`. Vercel publică folderul `public/` exact așa cum este: site-ul online nu are
nevoie de PHP, de bază de date sau de conturi.

```
www/                  șabloanele: paginile, includes/ (antet, subsol, texte RO/EN, proiecte), css/, js/, img/
construieste.php      www/ → public/
public/               site-ul final, generat; nu se modifică de mână
previzualizare.php    arată public/ local, cu aceleași anteturi ca Vercel
teste/verificare.php  verificările dinainte de publicare
vercel.json           folderul publicat și anteturile de securitate
docs/                 documentele proiectului de curs
```

## Cum modific site-ul

Este nevoie doar de PHP 8.2 sau mai nou (cel din XAMPP: `C:\xampp\php\php.exe`).

1. Modifică textele în `www/includes/lang/ro.php` și `en.php`, proiectele în
   `www/includes/proiecte-date.php`, linkurile de contact în `www/includes/contacte.php`.
2. Construiește și verifică:
   ```bash
   php construieste.php
   php teste/verificare.php
   ```
3. Vezi rezultatul la http://localhost:8000:
   ```bash
   php -S localhost:8000 previzualizare.php
   ```
4. Fă commit și la `public/`. După merge în `main`, Vercel publică singur versiunea nouă.

Adresa site-ului (`SITE_URL`, pentru motoarele de căutare și previzualizarea linkurilor) este în `construieste.php`.

## Securitate

- `Content-Security-Policy` strictă: doar scripturi și stiluri proprii, nimic inline; singura conexiune externă este API-ul public GitHub.
- `frame-ancestors 'none'`, `nosniff`, `Referrer-Policy`, `Permissions-Policy` (`vercel.json`).
- Orice text trece prin `e()` (`htmlspecialchars`); datele de la GitHub ajung în pagină doar cu `textContent`.
- Fără cookie-uri, formulare sau conturi.

## Versiunea de curs

Site-ul a început ca proiect la **Programarea Aplicațiilor Internet** (UNITBV, 2026–2027), cu PHP și
MariaDB: conturi, hartă, panou de administrare și câte un site pentru fiecare utilizator. Versiunea aceea este
la tag-ul [`v0.15.0`](https://github.com/seba-dvd/seba-portfolio/tree/v0.15.0), cu instrucțiunile ei de instalare; documentele din `docs/` o descriu pe ea.

## Autor

**David Sebastian Pilat** – [github.com/seba-dvd](https://github.com/seba-dvd)

Am folosit Claude (asistent AI) ca să mă ajute cu sarcinile complexe, ca să termin proiectul așa cum
mi l-am imaginat: a scris, la cererea mea, o parte din cod, mi-a explicat conceptele noi și mi-a
revizuit codul. Detaliile sunt în jurnal.
