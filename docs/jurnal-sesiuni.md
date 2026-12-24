# Jurnal – Seba. (sesiuni de lucru)

Jurnalul de dezvoltare pentru curs rămâne `docs/jurnal.md`; aici sunt doar sesiunile de lucru cu Claude.

## 2026-11-24 — Primul context salvat și evaluarea înainte de M10
**Obiectiv:** să notez starea după M9 și ce trebuie corectat înainte de prezentare.
**Făcut:**
- Am creat `CLAUDE.md` cu scopul, deciziile, mediul și capcanele proiectului.
- Am comparat setările cu enunțul → enunțul cere Google Maps, iar implicit e Leaflet.
- Am verificat testele și datele → `verificare.sh` scrie în baza reală; `date-initiale.sql` are 2 locuri.

**A picat / abandonat:** —
**Decizii:** niciuna nouă; M7 așteaptă acordul profesorului.
**Următorul pas:** cererea scrisă către profesor despre hartă.
**Conversație:** —

## 2026-12-08 — Context: sesiunea v0.12.0–v0.13.0 (lucru 11–13.11.2026)
**Obiectiv:** cerințele de curs încheiate, căutare Google Places în admin, conținut profesional pentru angajatori.
**Făcut:**
- Anteturi de securitate (CSP strictă), iconiță, focus vizibil, harta locală pe Google Maps → v0.12.0
- Căutare Places în admin (pașii 1a–1b scriși de David), comutatoarele pentru site public, texte profesionale, 2 proiecte noi → v0.13.0
- Lighthouse: Contact 98 → 100 la accesibilitate (titluri `h2`); cardurile de proiect au un buton real în loc de `role="button"`
- Teste: 232 → 251 / 251 trecute; raport Word regenerat cu capturi noi și validat
- Repo redenumit `seba-portfolio`; tag-uri v0.12.0 și v0.13.0; închise #5, #7, #8, #9, #11
- Agentul critic (08.12): testele pe baza reală, autoratul declarat în jurnal / raport, adminul recunoscut după nume, locurile reale lipsă din `date-initiale.sql`
**A picat / abandonat:**
- Vercel pentru găzduire: nu suportă PHP + MySQL + sesiuni în fișiere + `.htaccess`
- Platforma pentru alți oameni: David a renunțat
- Capturile DevTools pe `despre.php` (timeout) → Edge headless; Pillow lipsă → `System.Drawing`
**Decizii:** comutator în config (cursul păstrează harta protejată); fără înregistrare pe site-ul public.
**Următorul pas:** pregătirea prezentării M10 (#10) și alinierea textelor despre autorat înainte de predare.
**Conversație:** —

## 2026-12-24 — Portofoliu public, CV nou și v1.0.0
**Obiectiv:** site-ul de curs transformat într-un portofoliu public pentru angajatori și proiectul încheiat.
**Făcut:**
- Harta, conturile și baza de date scoase; pagini statice RO / EN generate din PHP, publicate pe Vercel (PR #18, #19)
- CV rescris: proiectele primele, cu rol și rezultate; o pagină A4 în ambele limbi (PR #20); separat, un PDF în engleză și un document editabil în Claude Docs
- v1.0.0 (PR #22, tag, release): linkuri spre codul public, link „Sari la conținut”, GitHub Actions, testarea celor 5 anteturi → 1347 / 1347; 42 / 42 de fișiere online identice cu repo-ul
- Descrierea repo-ului actualizată; închise #1–#4 (harta) și #10 (prezentarea)
- Live Auction: PR #234 deschis în repo-ul echipei, cu secțiunea „Stadiu” în README
**A picat / abandonat:**
- Direcția vizuală „Frequency chart” — David a păstrat designul de la prezentare
- Proiectul Vercel prin conector — eroare 403; importat din browser, cu David autentificat
- Textele inițiale Straja și Live Auction spuneau mai mult decât face codul (honeypot, licitare live, anti-sniping) — corectate după verificarea repo-urilor
- CV-ul ieșea pe 2 pagini, iar pe telefon rolurile lungi depășeau ecranul — spațiere mai strânsă la tipărire, rolurile se rup pe rânduri
**Decizii:** în `CLAUDE.md`, la 2026-12-24.
**Întrebări deschise:** CV-ul spune că urmează testele hardware ale celorlalte module, dar dashboard-ul notează rulări Wi-Fi și BLE din 23.12 (de confirmat; jurnalele nu sunt comise); README-ul KubiDoIt (r. 79) spune că aplicațiile folosesc „date mock”; CI-ul Straja pica pe `main` (`mvnw` fără drept de execuție).
**Următorul pas:** merge la seba-dvd/live-auction-app#234 (CI verde din 24.12).
**Conversație:** sesiunea Claude Code 5fff50c5-b0e1-4dd1-9a5f-f3d9bb87f45f
