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
