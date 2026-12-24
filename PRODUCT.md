# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Confirmed by David on 2026-12-24: both audiences below, recruiter first when their needs conflict.

1. **Recruiters and HR** hiring for internships and junior cybersecurity roles. Their job: understand who David is, what role he wants and whether he fits, then open the CV or get in touch.
2. **Technical security leads** (SOC, pentesting). Their job: find depth and proof in the projects, meaning what was built, how, David's own role in team work, and the source code where it is public.

## Product Purpose

The public portfolio of David Sebastian Pilat, a final-year Telecommunications student at Transilvania University of Brașov. It exists so that future employers get to know him.

Success: a visitor understands who he is and what he is looking for (an internship or a junior role as a pentester or a security engineer in a SOC), and contacts him.

## Positioning

Security for radio and IoT, understood down to the signal: a telecommunications background plus a portable Raspberry Pi pentesting tool he is building himself as his bachelor's thesis. Confirmed as the one thing a visitor should remember.

## Operating Context

- Read next to a CV or a LinkedIn profile; links are shared directly, so any page can be the first one seen.
- The CV page is also a document: it prints to a clean A4 sheet or a PDF.
- David edits the content himself, in PHP text files.

## Capabilities and Constraints

- Pages: Home, About, Projects, one page per project (10), CV, Contact, 404.
- Every page exists in Romanian and English with the same content, each language at its own address (`/cv`, `/en/cv`).
- Static HTML: templates in `www/`, built into `public/` by `construieste.php`. No server code, database, forms, accounts or cookies online.
- Strict Content Security Policy (`vercel.json`): only the site's own scripts, styles and images; nothing inline; the only outside connection is the public GitHub API. No web fonts from other sites.
- After any change: rebuild, then run `teste/verificare.php`.
- The course version (accounts, map, admin panel) is retired and stays at the tag `v0.15.0`.
- Host: Vercel, free plan. Not published yet; the intended address is `seba-pilat.vercel.app`.
- The two themes stay: mint for personal pages, cyber for projects. David decided on 2026-12-24: keep the design from the course presentation, small improvements only.

**Undecided**
- Whether the Live Auction, IP Tracker and KubiDoIt projects may link to their code: the repositories are public, but the site calls them private.

## Brand Commitments

Confirmed as fixed:
- The short name **Seba.** (with the dot) in the menu, together with the full name David Sebastian Pilat.
- Romanian and English, with equal content.
- David's photo stays visible in the menu and on the About page.

## Evidence on Hand

- Texts in both languages: `www/includes/lang/ro.php`, `www/includes/lang/en.php`.
- 10 projects with features, technologies, role and status: `www/includes/proiecte-date.php`. The thesis tool is **in progress** (phase 1: CC1101, PN532 and infrared modules); never present it as finished.
- Work: internship at Dräxlmaier, summer 2026. Transilvania CodeStorm @ MI hackathon, 2nd edition.
- Photos: `www/img/profil.jpeg` (full size), `www/img/profil-rotund.jpg`, `www/img/avatar.jpg`.
- Contact links: `www/includes/contacte.php`.
- **Absent, never to be invented:** testimonials, certifications, competition rankings, usage numbers, and photos or screenshots of the projects or of the thesis hardware.

## Product Principles

1. The recruiter's quick understanding comes first; technical depth is one step further, never in the way.
2. Radio and IoT security is the thread: other projects support it, they don't compete with it.
3. Say only what can be shown. Work in progress is called work in progress, and team work names David's own part.
4. Any page can be the first page: each one makes clear whose site it is and how to get in touch.
5. Romanian and English are equals: no fact exists in only one language.

## Accessibility & Inclusion

No formal standard has been chosen. Existing behaviour to preserve: full keyboard use with visible focus, screen-reader labels, respect for reduced motion, and pages that stay readable without JavaScript.
