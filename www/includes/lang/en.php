<?php
/**
 * English texts. ro.php has exactly the same keys.
 * Placeholders in [SQUARE BRACKETS] are facts still to be filled in.
 */
return [
    // ===== Shared: menu, titles, buttons =====
    'meniu' => [
        'acasa'    => 'Home',
        'despre'   => 'About',
        'proiecte' => 'Projects',
        'cv'       => 'CV',
        'contact'  => 'Contact',
    ],
    'titluri' => [
        'acasa'    => 'Home',
        'despre'   => 'About',
        'proiecte' => 'Projects',
        'cv'       => 'CV',
        'contact'  => 'Contact',
        '404'      => 'Page not found',
    ],
    'meniu_eticheta' => 'Main menu',
    'limba_eticheta' => 'Site language',
    'schimba_tema'   => 'Switch theme',
    'sari' => 'Skip to content',
    'titlu_site'     => 'cybersecurity, networks and IoT',
    'descriere_site' => 'David Sebastian Pilat, a final-year Telecommunications student in Brașov, Romania, looking for an internship or a junior role in cybersecurity.',
    // For search engines and link previews (pages not listed here use descriere_site)
    'descrieri'      => [
        'despre'   => 'Who I am, what I study and what I can do: cybersecurity, networks, radio communications and IoT. David Sebastian Pilat, Brașov, Romania.',
        'proiecte' => 'Projects by David Sebastian Pilat: a Raspberry Pi pentesting platform, network monitoring, live auctions and more.',
        'cv'       => 'The CV of David Sebastian Pilat: experience, education, projects and skills in cybersecurity and networking.',
        'contact'  => 'Contact David Sebastian Pilat about an internship or a junior role in cybersecurity: email, LinkedIn, GitHub.',
    ],
    'subsol_tagline' => 'Signals, networks and security.',
    'subsol_meniu'   => 'Footer menu',

    // ===== Home =====
    'hero_titlu'        => 'Hi, I\'m Seba!',
    'hero_text_inainte' => 'A final-year Telecommunications student. I am building a pentesting multi-tool on a Raspberry Pi and aiming for a career in',
    'hero_accent'       => 'cybersecurity',
    'locatie'           => 'Brașov, Romania',
    'acasa_disponibil'  => 'I am looking for an internship or a junior role in cybersecurity.',
    'acasa_cv'          => 'See my CV',
    'acasa_contact'     => 'Contact me',
    'acasa_link'        => 'Explore my journey',
    'social_eticheta'   => 'Find me on',
    'poza_alt'          => 'Photo of David Sebastian Pilat',
    'acasa_despre'      => 'I\'m drawn to the invisible side of tech: the radio signals and packets that cross our networks every second. I want to understand how they work and, above all, how to protect them.',
    'titlu_despre'      => 'About me',
    'titlu_hobby'       => 'Interests',
    'titlu_parcurs'     => 'Timeline',
    'titlu_competente'  => 'Skills',
    'proiecte_link'     => './open.sh →',
    'cv_card'           => 'My experience, education and skills, on a single page.',
    'cv_link'           => 'See my CV →',

    // ===== About =====
    'profil_salut' => 'Hey, I\'m David',
    // The four tiles under the profile card (icons: includes/iconite.php)
    'despre_info' => [
        ['icon' => 'locatie', 'eticheta' => 'Location',  'valoare' => 'Brașov, Romania'],
        ['icon' => 'studii',  'eticheta' => 'Studies',   'valoare' => 'Telecommunications, 4th year'],
        ['icon' => 'limbi',   'eticheta' => 'Languages', 'valoare' => 'Romanian · English (B2)'],
        ['icon' => 'focus',   'eticheta' => 'Focus',     'valoare' => 'Cyber · Radio · IoT'],
    ],
    'titlu_poveste'     => 'My story',
    'titlu_mai_departe' => 'Keep exploring',
    'despre_paragrafe' => [
        'I\'m David, a final-year Telecommunications student at Transilvania University of Brașov. I\'m building my bachelor\'s thesis: a portable pentesting multi-tool on a Raspberry Pi that tests the security of radio and IoT devices. I like to understand a system down to the signal level, then find its weak spots before anyone else does.',
        'My curiosity started with the gadgets in spy movies and led me to Telecommunications, where I found the invisible side of tech: signals and packets that move every second without anyone noticing. My internship at Dräxlmaier showed me how industrial systems run, and the labs, the CodeStorm hackathon and my team projects pulled me ever closer to security.',
        'In the short term, I\'m looking for an internship or a junior role as a pentester or a security engineer in a SOC. In the long term, I want to become a specialist in radio and IoT security, back my skills with certifications and work on projects that matter, including in defence and national security.',
        'I dream of working in international teams and travelling as much as I can: seeing as many countries as possible, discovering new cultures and learning from people who think differently from me. I believe different perspectives make an engineer a better problem solver.',
    ],
    'acum_eticheta' => 'Now working on',
    'acum_titlu'    => 'Multi-Tool Pentesting Platform',
    'acum_text'     => 'My bachelor\'s thesis: a portable Raspberry Pi device for testing the security of radio and IoT protocols.',
    'acum_taguri'   => ['Raspberry Pi', 'Sub-1 GHz', 'NFC', 'RFID'],

    'hobby' => [
        ['icon' => 'limbi', 'titlu' => 'Travel & cultures', 'text' => 'I want to see as many countries as I can and discover new cultures. Every new place teaches me to look at things from another angle.'],
        ['icon' => 'focus', 'titlu' => 'Hands-on security', 'text' => 'I learn actively on TryHackMe and HackTheBox, practising attack and defence techniques on systems built for it.'],
        ['icon' => 'radio', 'titlu' => 'Radio & IoT', 'text' => 'I experiment with the Raspberry Pi and protocols such as Sub-1 GHz, NFC and RFID to understand how the devices around us communicate.'],
        ['icon' => 'minge', 'titlu' => 'Sport', 'text' => 'I play minifootball and follow Romanian motorsport. Team sport taught me discipline and how to work with others.'],
    ],

    'competente' => [
        ['titlu' => 'Programming', 'taguri' => ['C', 'C++', 'Java', 'PHP', 'Python (basic)', 'JavaScript', 'React', 'React Native', 'HTML/CSS']],
        ['titlu' => 'Networking', 'taguri' => ['TCP/IP', 'Subnetting', 'Routing', 'Wireshark', 'Cisco Packet Tracer', 'Wi-Fi (802.11)', 'DNS', 'FTP', 'Profinet']],
        ['titlu' => 'Cyber security', 'taguri' => ['Kali Linux', 'Nmap', 'TryHackMe', 'HackTheBox', 'Sub-1 GHz', 'NFC', 'RFID']],
        ['titlu' => 'Tools', 'taguri' => ['Linux', 'Git/GitHub', 'VS Code', 'Docker/WSL', 'MATLAB', 'Raspberry Pi', 'CODESYS / PLC', 'Ladder, Structured Text']],
    ],
    'competente_scurt' => ['C / C++', 'Java', 'PHP', 'React', 'TCP/IP', 'Wireshark', 'Kali Linux', 'Nmap', 'NFC / RFID'],

    // Newest first. The home page shows the first 4.
    'parcurs' => [
        ['an' => '2026 – 2027', 'text' => 'Bachelor\'s thesis: Raspberry Pi Multi-Tool Pentesting Platform for radio & IoT security'],
        ['an' => 'Summer 2026', 'text' => 'Internship at Dräxlmaier (Codlea), Electrics & Applied Engineering: PLC programming, automation, electrical schematics, equipment testing'],
        ['an' => '2026', 'text' => 'Transilvania CodeStorm @ MI hackathon (2nd edition)'],
        ['an' => '2023 – 2027', 'text' => 'Bachelor\'s in Telecommunications, Transilvania University of Brașov'],
        ['an' => '2023 – present', 'text' => 'Barista; sales assistant at a local shop'],
        ['an' => '2019 – 2023', 'text' => '"Emil Racoviță" National College, Brașov, Sciences profile'],
    ],

    // ===== Projects =====
    'whoami'          => 'seba – student, cyber security & networking',
    // Folder names in the fake terminal
    'folder_proiecte' => 'projects',
    'folder_solo'     => 'individual',
    'folder_echipa'   => 'team',
    'sectiune_solo'   => 'Individual projects',
    'sectiune_echipa' => 'Team projects',
    'rolul_meu'       => 'my role:',
    'detalii'         => './details →',
    'titlu_realizari' => 'Achievements',
    'realizari'       => [
        'TryHackMe & HackTheBox – learning actively, with attack and defence exercises',
        'Transilvania CodeStorm @ MI – 2nd edition',
    ],
    'inchide_fereastra' => 'Close the window',

    // ===== One project =====
    'inapoi_proiecte' => 'cd ../projects',
    'ce_face'         => 'What it does',
    'tehnologii'      => 'Technologies',
    'cod_sursa'       => 'Source code',
    'cod_nepublicat'  => 'The code is not published on GitHub.',
    'cod_privat'      => '🔒 Private repository: the code is available on request.',
    'deschide_github' => 'Open on GitHub ↗',

    // ===== CV =====
    'cv_pdf'      => 'Download PDF',
    'cv_pdf_nota' => 'The button opens the print dialog: choose "Save as PDF".',
    'cv_rol'      => 'Junior cybersecurity: SOC · penetration testing · radio and IoT security',
    'cv_sectiuni' => [
        'profil'     => 'Profile',
        'experienta' => 'Experience',
        'educatie'   => 'Education',
        'proiecte'   => 'Projects',
        'competente' => 'Skills',
    ],
    'cv_profil' => 'Final-year Telecommunications student who works on security from the radio signal up to the application. Building a Raspberry Pi platform for auditing radio and IoT protocols as a bachelor\'s thesis, and a self-hosted mini-SOC in Java. Project manager and backend developer in two university teams. Looking for an internship or junior role in a SOC or in penetration testing.',
    'cv_experienta' => [
        [
            'titlu'    => 'Intern, Electrics & Applied Engineering',
            'perioada' => 'Summer 2026',
            'sub'      => 'Dräxlmaier, Codlea',
            'puncte'   => [
                'Programmed PLCs in CODESYS, using Ladder and Structured Text.',
                'Read and drew electrical schematics, and tested equipment.',
            ],
        ],
        [
            'titlu'    => 'Barista and shop sales assistant',
            'perioada' => '2023 – present',
            'sub'      => 'Customer-facing work alongside university studies',
            'puncte'   => [],
        ],
    ],
    'cv_educatie' => [
        ['titlu' => 'Bachelor\'s in Telecommunications', 'perioada' => '2023 – 2027', 'sub' => 'Transilvania University of Brașov, Faculty of Electrical Engineering and Computer Science'],
        ['titlu' => '"Emil Racoviță" National College, Brașov', 'perioada' => '2019 – 2023', 'sub' => 'Sciences profile'],
    ],
    // The project names link to the project pages; 'puncte' says what I did
    'cv_proiecte' => [
        [
            'slug'   => 'rpi-pentest',
            'nume'   => 'Multi-Tool Pentesting Platform',
            'rol'    => 'Bachelor\'s thesis, in progress',
            'teh'    => 'Python, Raspberry Pi 4, Kali Linux',
            'puncte' => [
                'Wrote audit modules for Sub-GHz (CC1101), NFC (PN532), infrared, Wi-Fi and Bluetooth LE behind one hardware abstraction layer, so the code can be tested on a PC without the hardware.',
                'Received 4 of 4 test transmissions correctly in the first 433 MHz hardware test; hardware tests of the other modules come next.',
                'Designed for authorised testing: receive-only by default, with device identifiers pseudonymised in reports.',
            ],
        ],
        [
            'slug'   => 'straja',
            'nume'   => 'Straja, a self-hosted mini-SOC',
            'rol'    => 'Individual, in progress',
            'teh'    => 'Java 21, Spring Boot, Keycloak, Redis, Docker',
            'puncte' => [
                'Built monitoring and incident services with TCP, HTTP and TLS checks, incident deduplication and an audit log.',
                'Secured the API gateway with JWT validation, role checks and rate limiting.',
                'In a local end-to-end test, an outage opened an incident in 38 seconds.',
            ],
        ],
        [
            'slug'   => 'live-auction',
            'nume'   => 'Live Auction App',
            'rol'    => 'Project manager and backend developer, team of 5, in progress',
            'teh'    => 'Spring Boot, MySQL, Docker',
            'puncte' => [
                'Built the user service and API gateway: registration, JWT login, wallets and fund reservations.',
                'Made wallet settlements idempotent and tested the wallet balance under concurrent requests on MySQL.',
            ],
        ],
        [
            'slug'   => 'kubidoit',
            'nume'   => 'KubiDoIt',
            'rol'    => 'Project manager and backend developer, team of 4',
            'teh'    => 'Supabase, PostgreSQL, TypeScript',
            'puncte' => [
                'Designed the database with Row Level Security and wrote SQL tests for the access rules.',
                'Changes synced between web and mobile in 3–5 seconds in team tests.',
            ],
        ],
    ],
    'cv_alte' => ['Also:', 'a bank network design in Cisco Packet Tracer with 19 VLANs and VLSM addressing (course project, in progress); EduDocSync, a document-processing app built at the Transilvania CodeStorm hackathon, 2026; a multithreaded TCP port scanner in Python.'],
    'cv_competente' => [
        ['Security', 'Kali Linux, Nmap, Wireshark; hands-on practice on TryHackMe and HackTheBox'],
        ['Radio and IoT', 'Sub-GHz, NFC/RFID, infrared, Bluetooth LE, Raspberry Pi, SPI, I²C'],
        ['Networking', 'TCP/IP, subnetting, VLANs, routing, DNS, Wi-Fi (802.11), Profinet, Cisco Packet Tracer'],
        ['Programming', 'Java, Python, C, C++, PHP, JavaScript, TypeScript, SQL'],
        ['Tools', 'Linux, Docker, Git, GitHub Actions, Spring Boot, React, MySQL, PostgreSQL, MATLAB, CODESYS'],
        ['Languages', 'Romanian (native), English (B2)'],
    ],

    // ===== Contact =====
    'contact_text'    => 'I am looking for an internship or a junior role in cybersecurity, and I am open to networking, radio and IoT projects. Email is the fastest way to reach me.',
    'contact_locatie' => 'Location',

    // ===== 404 =====
    'e404_comanda' => 'cat requested-page',
    'e404_titlu'   => '404: page not found',
    'e404_text'    => 'The address is wrong or the page has moved.',
    'e404_acasa'   => '~/home',

    'js' => [
        'locale'        => 'en-GB',
        'acces'         => '> access granted_',
        'nepublicat'    => '> The code is not published on GitHub.',
        'privat'        => '🔒 Private repository: the code is available on request.',
        'incarca'       => '> loading data from GitHub...',
        'deschide'      => 'Open on GitHub ↗',
        'limbaje'       => 'languages',
        'actualizare'   => 'last update',
        'stele'         => 'stars',
        'forkuri'       => 'forks',
        'eroare'        => '> could not read the data from GitHub',
        'pagina'        => 'Project page →',
    ],
];
