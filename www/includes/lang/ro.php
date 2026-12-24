<?php
/**
 * Romanian texts. en.php has exactly the same keys.
 * Placeholders in [SQUARE BRACKETS] are facts still to be filled in.
 */
return [
    // ===== Shared: menu, titles, buttons =====
    'meniu' => [
        'acasa'    => 'Acasă',
        'despre'   => 'Despre',
        'proiecte' => 'Proiecte',
        'cv'       => 'CV',
        'contact'  => 'Contact',
    ],
    'titluri' => [
        'acasa'    => 'Acasă',
        'despre'   => 'Despre',
        'proiecte' => 'Proiecte',
        'cv'       => 'CV',
        'contact'  => 'Contact',
        '404'      => 'Pagina nu există',
    ],
    'meniu_eticheta' => 'Meniu principal',
    'limba_eticheta' => 'Limba site-ului',
    'schimba_tema'   => 'Schimbă tema',
    'sari' => 'Sari la conținut',
    'titlu_site'     => 'securitate cibernetică, rețele și IoT',
    'descriere_site' => 'David Sebastian Pilat, student în ultimul an la Telecomunicații în Brașov. Caut un stagiu sau un post de junior în securitate cibernetică.',
    // For search engines and link previews (pages not listed here use descriere_site)
    'descrieri'      => [
        'despre'   => 'Cine sunt, ce studiez și ce știu să fac: securitate cibernetică, rețele, comunicații radio și IoT. David Sebastian Pilat, Brașov.',
        'proiecte' => 'Proiectele lui David Sebastian Pilat: platformă de pentesting pe Raspberry Pi, monitorizare de rețea, licitații live și altele.',
        'cv'       => 'CV-ul lui David Sebastian Pilat: experiență, educație, proiecte și competențe în securitate cibernetică și rețelistică.',
        'contact'  => 'Contactează-l pe David Sebastian Pilat pentru un stagiu sau un post de junior în securitate cibernetică: email, LinkedIn, GitHub.',
    ],
    'subsol_tagline' => 'Semnale, rețele și securitate.',
    'subsol_meniu'   => 'Meniu în subsol',

    // ===== Home =====
    'hero_titlu'        => 'Salut, sunt Seba!',
    'hero_text_inainte' => 'Student în ultimul an la Telecomunicații. Construiesc un multi-tool de pentesting pe Raspberry Pi și țintesc o carieră în',
    'hero_accent'       => 'securitate cibernetică',
    'locatie'           => 'Brașov, România',
    'acasa_disponibil'  => 'Caut un stagiu sau un post de junior în securitate cibernetică.',
    'acasa_cv'          => 'Vezi CV-ul',
    'acasa_contact'     => 'Contactează-mă',
    'acasa_link'        => 'Explorează parcursul meu',
    'social_eticheta'   => 'Mă găsești pe',
    'poza_alt'          => 'Fotografia lui David Sebastian Pilat',
    'acasa_despre'      => 'Mă atrage partea invizibilă a tehnologiei: semnalele radio și pachetele care traversează rețelele în fiecare secundă. Vreau să înțeleg cum funcționează și, mai ales, cum pot fi protejate.',
    'titlu_despre'      => 'Despre mine',
    'titlu_hobby'       => 'Interese',
    'titlu_parcurs'     => 'Parcurs',
    'titlu_competente'  => 'Competențe',
    'proiecte_link'     => './deschide.sh →',
    'cv_card'           => 'Experiența, educația și competențele mele, pe o singură pagină.',
    'cv_link'           => 'Vezi CV-ul →',

    // ===== About =====
    'profil_salut' => 'Salut, sunt David',
    // The four tiles under the profile card (icons: includes/iconite.php)
    'despre_info' => [
        ['icon' => 'locatie', 'eticheta' => 'Locație', 'valoare' => 'Brașov, România'],
        ['icon' => 'studii',  'eticheta' => 'Studii',  'valoare' => 'Telecomunicații, anul IV'],
        ['icon' => 'limbi',   'eticheta' => 'Limbi',   'valoare' => 'Română · Engleză (B2)'],
        ['icon' => 'focus',   'eticheta' => 'Focus',   'valoare' => 'Cyber · Radio · IoT'],
    ],
    'titlu_poveste'     => 'Povestea mea',
    'titlu_mai_departe' => 'Mai departe',
    'despre_paragrafe' => [
        'Sunt David, student în ultimul an la Telecomunicații, la Universitatea Transilvania din Brașov. Lucrez la lucrarea de licență: un multi-tool portabil de pentesting, construit pe Raspberry Pi, care testează securitatea dispozitivelor radio și IoT. Îmi place să înțeleg un sistem până la nivelul semnalului, apoi să-i găsesc punctele slabe înaintea altcuiva.',
        'Curiozitatea a pornit de la gadgeturile din filmele cu spioni și m-a adus la Telecomunicații, unde am descoperit partea invizibilă a tehnologiei: semnale și pachete care circulă în fiecare secundă fără să le observe nimeni. Stagiul de la Dräxlmaier mi-a arătat cum funcționează sistemele industriale, iar laboratoarele, hackathonul CodeStorm și proiectele în echipă m-au apropiat tot mai mult de securitate.',
        'Pe termen scurt îmi doresc un stagiu sau un post de junior ca pentester sau security engineer într-un SOC. Pe termen lung vreau să devin specialist în securitatea comunicațiilor radio și IoT, să-mi confirm cunoștințele prin certificări și să lucrez la proiecte care contează, inclusiv în domeniul apărării și al securității naționale.',
        'Visez să lucrez în echipe internaționale și să călătoresc cât mai mult: să văd cât mai multe țări, să descopăr culturi noi și să învăț de la oameni care gândesc altfel decât mine. Cred că perspectivele diferite fac dintr-un inginer un om mai bun la rezolvat probleme.',
    ],
    'acum_eticheta' => 'Acum lucrez la',
    'acum_titlu'    => 'Multi-Tool Pentesting Platform',
    'acum_text'     => 'Lucrarea de licență: un dispozitiv portabil pe Raspberry Pi pentru testarea securității protocoalelor radio și IoT.',
    'acum_taguri'   => ['Raspberry Pi', 'Sub-1 GHz', 'NFC', 'RFID'],

    'hobby' => [
        ['icon' => 'limbi', 'titlu' => 'Călătorii și culturi', 'text' => 'Vreau să văd cât mai multe țări și să descopăr culturi noi. Fiecare loc nou mă învață să privesc lucrurile din alt unghi.'],
        ['icon' => 'focus', 'titlu' => 'Securitate în practică', 'text' => 'Învăț activ pe TryHackMe și HackTheBox, unde exersez tehnici de atac și de apărare pe sisteme construite pentru asta.'],
        ['icon' => 'radio', 'titlu' => 'Radio și IoT', 'text' => 'Experimentez cu Raspberry Pi și cu protocoale precum Sub-1 GHz, NFC și RFID, ca să înțeleg cum comunică dispozitivele din jurul nostru.'],
        ['icon' => 'minge', 'titlu' => 'Sport', 'text' => 'Joc minifotbal și urmăresc motorsportul românesc. Sportul de echipă m-a învățat disciplină și cum să lucrez cu ceilalți.'],
    ],

    'competente' => [
        ['titlu' => 'Programare', 'taguri' => ['C', 'C++', 'Java', 'PHP', 'Python (bază)', 'JavaScript', 'React', 'React Native', 'HTML/CSS']],
        ['titlu' => 'Rețelistică', 'taguri' => ['TCP/IP', 'Subnetare', 'Rutare', 'Wireshark', 'Cisco Packet Tracer', 'Wi-Fi (802.11)', 'DNS', 'FTP', 'Profinet']],
        ['titlu' => 'Securitate cibernetică', 'taguri' => ['Kali Linux', 'Nmap', 'TryHackMe', 'HackTheBox', 'Sub-1 GHz', 'NFC', 'RFID']],
        ['titlu' => 'Instrumente', 'taguri' => ['Linux', 'Git/GitHub', 'VS Code', 'Docker/WSL', 'MATLAB', 'Raspberry Pi', 'CODESYS / PLC', 'Ladder, Structured Text']],
    ],
    'competente_scurt' => ['C / C++', 'Java', 'PHP', 'React', 'TCP/IP', 'Wireshark', 'Kali Linux', 'Nmap', 'NFC / RFID'],

    // Newest first. The home page shows the first 4.
    'parcurs' => [
        ['an' => '2026 – 2027', 'text' => 'Lucrare de licență: Multi-Tool Pentesting Platform pe Raspberry Pi, pentru securitatea protocoalelor radio și IoT'],
        ['an' => 'Vara 2026', 'text' => 'Stagiu de practică la Dräxlmaier (Codlea), departamentul Electrics & Applied Engineering: programare PLC, automatizări, scheme electrice, testare echipamente'],
        ['an' => '2026', 'text' => 'Hackathonul Transilvania CodeStorm @ MI (ediția a 2-a)'],
        ['an' => '2023 – 2027', 'text' => 'Licență în Telecomunicații, Universitatea Transilvania din Brașov'],
        ['an' => '2023 – prezent', 'text' => 'Barista; vânzător la un magazin de cartier'],
        ['an' => '2019 – 2023', 'text' => 'Colegiul Național „Emil Racoviță” Brașov, profil Științe'],
    ],

    // ===== Projects =====
    'whoami'          => 'seba – student, cyber security & networking',
    // Folder names in the fake terminal
    'folder_proiecte' => 'proiecte',
    'folder_solo'     => 'individuale',
    'folder_echipa'   => 'echipa',
    'sectiune_solo'   => 'Proiecte individuale',
    'sectiune_echipa' => 'Proiecte în echipă',
    'rolul_meu'       => 'rolul meu:',
    'detalii'         => './detalii →',
    'titlu_realizari' => 'Realizări',
    'realizari'       => [
        'TryHackMe și HackTheBox – învăț activ, cu exerciții de atac și de apărare',
        'Transilvania CodeStorm @ MI – ediția a 2-a',
    ],
    'inchide_fereastra' => 'Închide fereastra',

    // ===== One project =====
    'inapoi_proiecte' => 'cd ../proiecte',
    'ce_face'         => 'Ce face',
    'tehnologii'      => 'Tehnologii',
    'cod_sursa'       => 'Cod sursă',
    'cod_nepublicat'  => 'Codul nu este publicat pe GitHub.',
    'cod_privat'      => '🔒 Depozit privat: codul este disponibil la cerere.',
    'deschide_github' => 'Deschide pe GitHub ↗',

    // ===== CV =====
    'cv_pdf'      => 'Descarcă PDF',
    'cv_pdf_nota' => 'Butonul deschide fereastra de printare: alege „Salvează ca PDF”.',
    'cv_rol'      => 'Junior în securitate cibernetică: SOC · pentesting · securitate radio și IoT',
    'cv_sectiuni' => [
        'profil'     => 'Profil',
        'experienta' => 'Experiență',
        'educatie'   => 'Educație',
        'proiecte'   => 'Proiecte',
        'competente' => 'Competențe',
    ],
    'cv_profil' => 'Student în ultimul an la Telecomunicații; lucrez la securitate de la semnalul radio până la aplicație. Construiesc, ca lucrare de licență, o platformă pe Raspberry Pi pentru auditul protocoalelor radio și IoT și, separat, un mini-SOC propriu în Java. Project manager și dezvoltator backend în două echipe universitare. Caut un stagiu sau un post de junior într-un SOC sau în pentesting.',
    'cv_experienta' => [
        [
            'titlu'    => 'Stagiu de practică, Electrics & Applied Engineering',
            'perioada' => 'Vara 2026',
            'sub'      => 'Dräxlmaier, Codlea',
            'puncte'   => [
                'Am programat PLC-uri în CODESYS, în Ladder și Structured Text.',
                'Am citit și realizat scheme electrice și am testat echipamente.',
            ],
        ],
        [
            'titlu'    => 'Barista și vânzător la un magazin de cartier',
            'perioada' => '2023 – prezent',
            'sub'      => 'Lucru cu clienții, în paralel cu facultatea',
            'puncte'   => [],
        ],
    ],
    'cv_educatie' => [
        ['titlu' => 'Licență în Telecomunicații', 'perioada' => '2023 – 2027', 'sub' => 'Universitatea Transilvania din Brașov, Facultatea de Inginerie Electrică și Știința Calculatoarelor'],
        ['titlu' => 'Colegiul Național „Emil Racoviță”, Brașov', 'perioada' => '2019 – 2023', 'sub' => 'Profil Științe'],
    ],
    // The project names link to the project pages; 'puncte' says what I did
    'cv_proiecte' => [
        [
            'slug'   => 'rpi-pentest',
            'nume'   => 'Multi-Tool Pentesting Platform',
            'rol'    => 'Lucrare de licență, în lucru',
            'teh'    => 'Python, Raspberry Pi 4, Kali Linux',
            'puncte' => [
                'Am scris module de audit pentru Sub-GHz (CC1101), NFC (PN532), infraroșu, Wi-Fi și Bluetooth LE, peste un strat comun de abstractizare hardware, deci codul se poate testa pe PC, fără hardware.',
                'La primul test hardware pe 433 MHz, 4 din 4 transmisii au fost recepționate corect; urmează testele hardware ale celorlalte module.',
                'Gândită pentru testare autorizată: implicit doar recepție, iar identificatorii dispozitivelor sunt pseudonimizați în rapoarte.',
            ],
        ],
        [
            'slug'   => 'straja',
            'nume'   => 'Straja, un mini-SOC propriu',
            'rol'    => 'Individual, în lucru',
            'teh'    => 'Java 21, Spring Boot, Keycloak, Redis, Docker',
            'puncte' => [
                'Am construit serviciile de monitorizare și de incidente: verificări TCP, HTTP și TLS, deduplicarea incidentelor și jurnal de audit.',
                'Am securizat API gateway-ul cu validare JWT, verificarea rolurilor și limitarea cererilor.',
                'Într-un test local complet, o întrerupere a deschis un incident în 38 de secunde.',
            ],
        ],
        [
            'slug'   => 'live-auction',
            'nume'   => 'Live Auction App',
            'rol'    => 'Project manager și dezvoltator backend, echipă de 5, în lucru',
            'teh'    => 'Spring Boot, MySQL, Docker',
            'puncte' => [
                'Am construit user-service și API gateway: înregistrare, autentificare JWT, portofele și rezervarea fondurilor.',
                'Am făcut decontările idempotente și am testat soldul portofelului la cereri concurente pe MySQL.',
            ],
        ],
        [
            'slug'   => 'kubidoit',
            'nume'   => 'KubiDoIt',
            'rol'    => 'Project manager și dezvoltator backend, echipă de 4',
            'teh'    => 'Supabase, PostgreSQL, TypeScript',
            'puncte' => [
                'Am proiectat baza de date cu Row Level Security și am scris teste SQL pentru regulile de acces.',
                'În testele echipei, modificările s-au sincronizat între web și mobil în 3–5 secunde.',
            ],
        ],
    ],
    'cv_alte' => ['În plus:', 'rețeaua unei bănci în Cisco Packet Tracer, cu 19 VLAN-uri și adresare VLSM (proiect de curs, în lucru); EduDocSync, aplicație de procesare a documentelor, realizată la hackathonul Transilvania CodeStorm, 2026; un scanner de porturi TCP în Python, cu thread-uri.'],
    'cv_competente' => [
        ['Securitate', 'Kali Linux, Nmap, Wireshark; practică pe TryHackMe și HackTheBox'],
        ['Radio și IoT', 'Sub-GHz, NFC/RFID, infraroșu, Bluetooth LE, Raspberry Pi, SPI, I²C'],
        ['Rețelistică', 'TCP/IP, subnetare, VLAN-uri, rutare, DNS, Wi-Fi (802.11), Profinet, Cisco Packet Tracer'],
        ['Programare', 'Java, Python, C, C++, PHP, JavaScript, TypeScript, SQL'],
        ['Instrumente', 'Linux, Docker, Git, GitHub Actions, Spring Boot, React, MySQL, PostgreSQL, MATLAB, CODESYS'],
        ['Limbi', 'Română (nativ), Engleză (B2)'],
    ],

    // ===== Contact =====
    'contact_text'    => 'Caut un stagiu sau un post de junior în securitate cibernetică și sunt deschis la proiecte în rețelistică, radio și IoT. Cel mai rapid răspund pe email.',
    'contact_locatie' => 'Locație',

    // ===== 404 =====
    'e404_comanda' => 'cat pagina-ceruta',
    'e404_titlu'   => '404: pagina nu există',
    'e404_text'    => 'Adresa este greșită sau pagina a fost mutată.',
    'e404_acasa'   => '~/acasa',

    'js' => [
        'locale'        => 'ro-RO',
        'acces'         => '> acces permis_',
        'nepublicat'    => '> Codul nu este publicat pe GitHub.',
        'privat'        => '🔒 Depozit privat: codul este disponibil la cerere.',
        'incarca'       => '> se încarcă datele de pe GitHub...',
        'deschide'      => 'Deschide pe GitHub ↗',
        'limbaje'       => 'limbaje',
        'actualizare'   => 'ultima actualizare',
        'stele'         => 'stele',
        'forkuri'       => 'fork-uri',
        'eroare'        => '> nu am putut citi datele de pe GitHub',
        'pagina'        => 'Pagina proiectului →',
    ],
];
