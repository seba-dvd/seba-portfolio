<?php
/**
 * The projects shown on the projects page, each with a page of its own.
 * One place for the data: the pages only display it.
 *
 * Every text exists in Romanian and English: ['ro' => ..., 'en' => ...].
 * tr() (includes/functii.php) picks the current language.
 *
 *   slug        short name, in the project's address (/proiecte/straja) and in the terminal
 *   tip         'solo' (individual) or 'echipa' (team)
 *   repo        "owner/name" on GitHub, or null when the code is not on GitHub
 *   privat      true when the GitHub repository is private
 */
return [
    [
        'slug' => 'rpi-pentest',
        'icon' => '📡',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · licență · în lucru', 'en' => 'solo · thesis · in progress'],
        'titlu' => ['ro' => 'Multi-Tool Pentesting Platform', 'en' => 'Multi-Tool Pentesting Platform'],
        'scurt' => [
            'ro' => 'Lucrarea mea de licență: un dispozitiv portabil și modular pe Raspberry Pi 4 pentru auditul securității protocoalelor radio (Sub-GHz, NFC/RFID, infraroșu) și IoT (Wi-Fi, Bluetooth LE). Doar pe echipamente proprii sau cu acordul scris al proprietarului.',
            'en' => 'My bachelor\'s thesis: a portable, modular Raspberry Pi 4 device for auditing the security of radio (Sub-GHz, NFC/RFID, infrared) and IoT (Wi-Fi, Bluetooth LE) protocols. Only on my own equipment or with the owner\'s written permission.',
        ],
        'functii' => [
            'ro' => [
                'Module Sub-GHz (CC1101, 433 MHz), NFC (PN532) și infraroșu',
                'Un strat de abstractizare hardware, ca restul codului să poată fi testat pe PC',
                'Integrează unelte open-source consacrate (libnfc, rtl_433) în loc să le rescrie',
                'Audit Wi-Fi prin scanare pasivă (criptare, WPS, PMF) și inspecție Bluetooth LE, doar citire',
                'În lucru: testele pe hardware (la primul test pe 433 MHz, 4 din 4 transmisii recepționate), ecranul TFT și alimentarea portabilă',
            ],
            'en' => [
                'Sub-GHz (CC1101, 433 MHz), NFC (PN532) and infrared modules',
                'A hardware abstraction layer, so the rest of the code can be tested on a PC',
                'Integrates established open-source tools (libnfc, rtl_433) instead of rewriting them',
                'Wi-Fi auditing from a passive scan (encryption, WPS, PMF) and read-only Bluetooth LE inspection',
                'In progress: hardware tests (4 of 4 transmissions received in the first 433 MHz test), the TFT screen and portable power',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['Python', 'Raspberry Pi', 'Kali Linux', 'SPI / I²C', 'NFC', 'Sub-GHz'],
        'repo' => 'seba-dvd/rpi-multitool-pentest',
        'privat' => true,
    ],
    [
        'slug' => 'straja',
        'icon' => '🛡️',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · în lucru', 'en' => 'solo · in progress'],
        'titlu' => ['ro' => 'Straja – mini-SOC', 'en' => 'Straja – mini-SOC'],
        'scurt' => [
            'ro' => 'Platformă proprie de monitorizare și securitate a rețelei: verifică disponibilitatea serviciilor, deschide incidente și păstrează un jurnal de audit. Detectarea atacurilor este în lucru.',
            'en' => 'My own network monitoring and security platform: it checks that services are up, opens incidents and keeps an audit log. Attack detection is in progress.',
        ],
        'functii' => [
            'ro' => [
                'Verificări TCP, HTTP și TLS programate, cu istoric și disponibilitate',
                'Microservicii Spring Boot: gateway, monitorizare, incidente; alerte pe Telegram',
                'Autentificare cu Keycloak (OIDC) și roluri ADMIN / ANALYST / VIEWER',
                'În lucru: reputația adreselor IP, detectarea atacurilor și un honeypot Cowrie',
            ],
            'en' => [
                'Scheduled TCP, HTTP and TLS checks, with history and uptime',
                'Spring Boot microservices: gateway, monitoring, incidents; Telegram alerts',
                'Keycloak sign-in (OIDC) with ADMIN / ANALYST / VIEWER roles',
                'In progress: IP reputation, attack detection and a Cowrie honeypot',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['Java 21', 'Spring Boot', 'Keycloak', 'MySQL', 'Redis', 'Docker'],
        'repo' => 'seba-dvd/Straja',
        'privat' => false,
    ],
    [
        'slug' => 'portfolio',
        'icon' => '🌿',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · acest site', 'en' => 'solo · this site'],
        'titlu' => ['ro' => 'Acest site', 'en' => 'This site'],
        'scurt' => [
            'ro' => 'Portofoliul meu bilingv. A început ca proiect universitar la Programarea Aplicațiilor Internet, cu conturi, bază de date și panou de administrare; versiunea publică este formată din pagini statice rapide, generate cu PHP.',
            'en' => 'My bilingual portfolio. It started as a university project for the Internet Applications Programming course, with accounts, a database and an admin panel; the public version is a set of fast static pages generated with PHP.',
        ],
        'functii' => [
            'ro' => [
                'Două teme (mint și cyber) construite cu variabile CSS, cu tranziții animate între pagini',
                'Site bilingv RO/EN, cu adrese proprii pentru fiecare limbă',
                'Fereastră de previzualizare cu date live din API-ul GitHub',
                'Content Security Policy strictă: niciun script sau stil inline',
                'Versiunea de curs, în istoricul Git: autentificare, limită de încercări, protecție CSRF, interogări pregătite',
            ],
            'en' => [
                'Two themes (mint and cyber) built with CSS variables, with animated page transitions',
                'Bilingual RO/EN, with separate addresses for each language',
                'A preview window with live data from the GitHub API',
                'A strict Content Security Policy: no inline scripts or styles',
                'The course version, in the Git history: login, rate limiting, CSRF protection, prepared statements',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['PHP', 'JavaScript', 'HTML', 'CSS', 'MySQL', 'Vercel'],
        'repo' => 'seba-dvd/seba-portfolio',
        'privat' => false,
    ],
    [
        'slug' => 'nutritrack',
        'icon' => '🥗',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · personal', 'en' => 'solo · personal'],
        'titlu' => ['ro' => 'NutriTrack', 'en' => 'NutriTrack'],
        'scurt' => [
            'ro' => 'Aplicație mobilă bilingvă pentru urmărirea macronutrienților și a greutății: 262 de alimente, jurnal pe mese, grafic de evoluție și ajustare automată a caloriilor.',
            'en' => 'A bilingual mobile app for tracking macronutrients and weight: 262 foods, a meal log, a progress chart and automatic calorie adjustment.',
        ],
        'functii' => [
            'ro' => [
                'Panou zilnic: consumat, țintă, rămas, pe 6 mese',
                'Jurnal cu selecție categorie → aliment → grame și calcul live',
                'Grafic al greutății și recomandare automată de calorii',
                'Date în Supabase, cu Row-Level Security',
            ],
            'en' => [
                'A daily dashboard: eaten, target and remaining, across 6 meals',
                'A log with category → food → grams selection and live totals',
                'A weight chart and an automatic calorie recommendation',
                'Data in Supabase, with Row-Level Security',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['React Native', 'Expo', 'TypeScript', 'Supabase'],
        'repo' => 'seba-dvd/NutriTrack',
        'privat' => true,
    ],
    [
        'slug' => 'port-scanner',
        'icon' => '🔍',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · cyber', 'en' => 'solo · cyber'],
        'titlu' => ['ro' => 'SimpleScanner', 'en' => 'SimpleScanner'],
        'scurt' => [
            'ro' => 'Scanner de porturi TCP: rezolvă DNS-ul, scanează în paralel porturile 1–1024 cu thread-uri și identifică serviciile. Doar pe sisteme autorizate.',
            'en' => 'A TCP port scanner: it resolves DNS, scans ports 1–1024 in parallel threads and identifies services. Only on systems I am authorised to test.',
        ],
        'functii' => [
            'ro' => [
                'Rezolvare DNS automată',
                'Scanare paralelă a porturilor 1–1024',
                'Identificarea serviciilor TCP',
                'Export al rezultatelor în fișiere .txt',
            ],
            'en' => [
                'Automatic DNS resolution',
                'Parallel scan of ports 1–1024',
                'TCP service identification',
                'Results exported to .txt files',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['Python', 'Socket', 'Threading'],
        'repo' => 'seba-dvd/PortScanner',
        'privat' => false,
    ],
    [
        'slug' => 'contact-book',
        'icon' => '📒',
        'tip' => 'solo',
        'eticheta' => ['ro' => 'solo · facultate', 'en' => 'solo · university'],
        'titlu' => ['ro' => 'Agenda de contacte', 'en' => 'Contact book'],
        'scurt' => [
            'ro' => 'Aplicație în linia de comandă pentru gestiunea contactelor: validare, căutare, sortare cronologică, export CSV și salvare automată în fișier.',
            'en' => 'A command-line contact manager: validation, search, newest-first sorting, CSV export and automatic saving to a file.',
        ],
        'functii' => [
            'ro' => [
                'Adăugare, modificare și ștergere de contacte, cu validare',
                'Căutare după nume, prenume sau telefon',
                'Verificarea duplicatelor (telefon și email unice)',
                'Export CSV compatibil cu Excel',
            ],
            'en' => [
                'Add, edit and delete contacts, with validation',
                'Search by first name, last name or phone',
                'Duplicate checks (phone and email must be unique)',
                'Excel-compatible CSV export',
            ],
        ],
        'rol' => null,
        'tehnologii' => ['C++', 'STL', 'CSV'],
        'repo' => 'seba-dvd/ContactBook',
        'privat' => false,
    ],
    [
        'slug' => 'live-auction',
        'icon' => '🔨',
        'tip' => 'echipa',
        'eticheta' => ['ro' => 'echipă · 5 membri · în lucru', 'en' => 'team · 5 members · in progress'],
        'titlu' => ['ro' => 'Live Auction App', 'en' => 'Live Auction App'],
        'scurt' => [
            'ro' => 'Platformă de licitații live cu monede virtuale, construită din microservicii. Conturile, portofelul și API gateway-ul sunt gata; licitarea live este în lucru. Proiect în echipă, după Agile/Scrum.',
            'en' => 'A live auction platform with virtual coins, built from microservices. Accounts, wallets and the API gateway are done; live bidding is in progress. A team project run with Agile/Scrum.',
        ],
        'functii' => [
            'ro' => [
                'Conturi cu JWT și portofel de monede virtuale',
                'Rezervarea fondurilor și decontări idempotente, testate la cereri concurente pe MySQL',
                'API gateway și o bază de date separată pentru fiecare serviciu',
                'În lucru: licitarea live prin WebSocket (STOMP) și anti-sniping (prelungire la ofertele din ultimele 30 de secunde)',
            ],
            'en' => [
                'JWT accounts and a virtual-coin wallet',
                'Fund reservations and idempotent settlements, tested under concurrent requests on MySQL',
                'An API gateway and a separate database for each service',
                'In progress: live bidding over WebSocket (STOMP) and anti-sniping (bids in the last 30 seconds extend the auction)',
            ],
        ],
        'rol' => [
            'ro' => 'Project Manager; user-service și api-gateway (autentificare JWT)',
            'en' => 'Project Manager; user-service and api-gateway (JWT authentication)',
        ],
        'tehnologii' => ['Java 21', 'Spring Boot', 'React', 'MySQL', 'WebSocket', 'Docker'],
        'repo' => 'seba-dvd/live-auction-app',
        'privat' => false,
    ],
    [
        'slug' => 'ip-tracker',
        'icon' => '🌐',
        'tip' => 'echipa',
        'eticheta' => ['ro' => 'echipă · 3 membri', 'en' => 'team · 3 members'],
        'titlu' => ['ro' => 'IP Tracker', 'en' => 'IP Tracker'],
        'scurt' => [
            'ro' => 'Aplicație care arată informații despre o adresă IP sau un domeniu: locația aproximativă, furnizorul de internet, fusul orar și poziția pe hartă. Există ca pagină web simplă, aplicație React și aplicație mobilă React Native.',
            'en' => 'An app that shows information about an IP address or a domain: approximate location, internet provider, time zone and position on a map. It exists as a plain web page, a React app and a React Native mobile app.',
        ],
        'functii' => [
            'ro' => [
                'Căutare după IPv4, IPv6 sau domeniu; la pornire, IP-ul propriu',
                'Hartă cu locația: OpenStreetMap pe web, Google Maps / Apple Maps pe telefon',
                'Istoricul ultimelor 5 căutări și tema luminoasă / întunecată, păstrate între vizite',
                'Cod comun pentru web și mobil, testat cu Vitest',
            ],
            'en' => [
                'Search by IPv4, IPv6 or domain; your own IP on start',
                'A location map: OpenStreetMap on the web, Google Maps / Apple Maps on the phone',
                'The last 5 searches and a light / dark theme, kept between visits',
                'Shared code for web and mobile, tested with Vitest',
            ],
        ],
        'rol' => [
            'ro' => 'istoricul căutărilor, cardurile și așezarea în pagină (web și mobil), design responsive, documentația',
            'en' => 'search history, cards and page layout (web and mobile), responsive design, documentation',
        ],
        'tehnologii' => ['JavaScript', 'React', 'React Native', 'Expo', 'Leaflet', 'Vitest'],
        'repo' => 'seba-dvd/IP_Tracker',
        'privat' => false,
    ],
    [
        'slug' => 'kubidoit',
        'icon' => '✅',
        'tip' => 'echipa',
        'eticheta' => ['ro' => 'echipă · 4 membri', 'en' => 'team · 4 members'],
        'titlu' => ['ro' => 'KubiDoIt', 'en' => 'KubiDoIt'],
        'scurt' => [
            'ro' => 'Aplicație de tip to-do, web și mobil, pentru persoane și grupuri care împart sarcini. Datele se sincronizează între web, Android și iOS. Proiect SOPM.',
            'en' => 'A web and mobile to-do app for people and groups who share tasks. Data syncs across web, Android and iOS. A SOPM course project.',
        ],
        'functii' => [
            'ro' => [
                'Liste de activități personale și de grup',
                'Sincronizare în timp real între web și mobil',
                'Securitate la nivel de rând (Row Level Security) în PostgreSQL',
            ],
            'en' => [
                'Personal and group task lists',
                'Real-time sync between web and mobile',
                'Row Level Security in PostgreSQL',
            ],
        ],
        'rol' => [
            'ro' => 'dezvoltator backend – Supabase, securitate, sincronizare',
            'en' => 'backend developer – Supabase, security, sync',
        ],
        'tehnologii' => ['React', 'React Native', 'TypeScript', 'Supabase', 'PostgreSQL'],
        'repo' => 'seba-dvd/KubiDoIt',
        'privat' => false,
    ],
    [
        'slug' => 'edudocsync',
        'icon' => '📚',
        'tip' => 'echipa',
        'eticheta' => ['ro' => 'echipă · hackathon', 'en' => 'team · hackathon'],
        'titlu' => ['ro' => 'EduDocSync (CodeStorm)', 'en' => 'EduDocSync (CodeStorm)'],
        'scurt' => [
            'ro' => 'Realizat la hackathonul Transilvania CodeStorm @ MI (ediția a 2-a), într-o echipă de 4: aplicație client-server care procesează documente academice în PDF (planuri de învățământ, fișe de disciplină): extragere de text, OCR și dashboard.',
            'en' => 'Built at the Transilvania CodeStorm @ MI hackathon (2nd edition) in a team of 4: a client-server app that processes academic PDF documents (curricula, course sheets): text extraction, OCR and a dashboard.',
        ],
        'functii' => [
            'ro' => [
                'Încărcare de PDF-uri și imagini',
                'Extragere de text, cu OCR pentru documente scanate',
                'Extragerea automată a câmpurilor academice',
                'Dashboard React și vederi printabile',
            ],
            'en' => [
                'PDF and image upload',
                'Text extraction, with OCR for scanned documents',
                'Automatic extraction of academic fields',
                'A React dashboard and printable views',
            ],
        ],
        'rol' => [
            'ro' => 'agentul AI cu Ollama, backend și Docker',
            'en' => 'the AI agent with Ollama, backend and Docker',
        ],
        'tehnologii' => ['Python', 'Ollama', 'PostgreSQL', 'OCR', 'Docker', 'React'],
        'repo' => 'hsilviu05/CodeStorm',
        'privat' => false,
    ],
];
