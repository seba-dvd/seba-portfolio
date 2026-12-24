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
    'cv_rol'      => 'Student în anul IV, Telecomunicații · Securitate cibernetică',
    'cv_sectiuni' => [
        'profil'     => 'Profil',
        'experienta' => 'Experiență',
        'educatie'   => 'Educație',
        'proiecte'   => 'Proiecte',
        'competente' => 'Competențe',
        'interese'   => 'Interese',
    ],
    'cv_profil' => 'Student în ultimul an la Telecomunicații, cu interes pentru securitatea rețelelor, a protocoalelor radio și a dispozitivelor IoT. Lucrez la o platformă portabilă de pentesting pe Raspberry Pi și caut un stagiu sau un post de junior ca pentester sau security engineer într-un SOC, ideal într-o echipă internațională.',
    'cv_experienta' => [
        [
            'titlu'    => 'Stagiu de practică – Dräxlmaier, Codlea',
            'perioada' => 'Vara 2026',
            'sub'      => 'Departamentul Electrics & Applied Engineering',
            'puncte'   => [
                'Programare PLC și automatizări (CODESYS, Ladder, Structured Text)',
                'Citirea și realizarea schemelor electrice',
                'Testarea echipamentelor',
            ],
        ],
        [
            'titlu'    => 'Barista; vânzător la un magazin de cartier',
            'perioada' => '2023 – prezent',
            'sub'      => 'Lucru cu clienții, comunicare, lucru în echipă',
            'puncte'   => [],
        ],
    ],
    'cv_educatie' => [
        ['titlu' => 'Licență în Telecomunicații', 'perioada' => '2023 – 2027', 'sub' => 'Universitatea Transilvania din Brașov, Facultatea de Inginerie Electrică și Știința Calculatoarelor'],
        ['titlu' => 'Colegiul Național „Emil Racoviță”, Brașov', 'perioada' => '2019 – 2023', 'sub' => 'Profil Științe'],
    ],
    'cv_proiecte' => [
        ['nume' => 'Multi-Tool Pentesting Platform', 'text' => '(lucrare de licență, 2026–2027): dispozitiv portabil pe Raspberry Pi pentru securitatea protocoalelor radio și IoT.'],
        ['nume' => 'Straja', 'text' => ': platformă proprie de monitorizare și securitate a rețelei (Java, Spring Boot, Docker).'],
        ['nume' => 'Live Auction App', 'text' => '(echipă de 5, Agile/Scrum, în lucru): platformă de licitații live din microservicii (Spring Boot, React, MySQL, WebSocket, Docker); rol: Project Manager, user-service și api-gateway (JWT).'],
        ['nume' => 'KubiDoIt', 'text' => '(echipă de 4): aplicație to-do web și mobil; rol: dezvoltator backend (Supabase, securitate).'],
        ['nume' => 'IP Tracker', 'text' => '(echipă de 3): informații despre un IP sau un domeniu, pe web (React) și mobil (React Native); rol: istoricul, cardurile, design responsive, documentația.'],
        ['nume' => 'EduDocSync', 'text' => '(hackathonul Transilvania CodeStorm @ MI, ediția a 2-a, echipă de 4): procesarea documentelor academice; rol: agentul AI cu Ollama, backend și Docker.'],
        ['nume' => 'SimpleScanner', 'text' => ': scanner de porturi TCP în Python, cu thread-uri.'],
    ],
    'cv_competente' => [
        ['Programare', 'C, C++, Java, PHP, JavaScript, React, React Native, HTML/CSS, Python (bază)'],
        ['Rețelistică', 'TCP/IP, subnetare, rutare, Wireshark, Cisco Packet Tracer, Wi-Fi (802.11), DNS, FTP, Profinet'],
        ['Securitate', 'Kali Linux, Nmap, TryHackMe, HackTheBox, protocoale radio și IoT (Sub-1 GHz, NFC, RFID)'],
        ['Instrumente', 'Linux, Git/GitHub, VS Code, Docker/WSL, MATLAB, Raspberry Pi, CODESYS / PLC'],
        ['Limbi', 'Română (nativ), Engleză (B2)'],
    ],
    'cv_interese' => 'Călătorii și culturi noi, securitate în practică (TryHackMe, HackTheBox), radio și IoT, minifotbal.',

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
