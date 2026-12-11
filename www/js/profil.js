// "My profile" (profil.php): shows the design choices on the page right away, before saving.
// Only the look of this page changes here; what is stored is decided by the server's checks.

const formular = document.querySelector('.formular-profil');

if (formular) {
    const corp = document.body;
    const radacina = document.documentElement;
    const campCuloare = document.getElementById('profil-culoare');
    const campCuloare2 = document.getElementById('profil-culoare2');
    const bifaProprii = document.getElementById('culori-proprii');
    const campFundal = document.getElementById('profil-culoare-fundal');
    const campCard = document.getElementById('profil-culoare-card');
    const grupFundal = document.getElementById('culori-fundal');

    // Removes the classes that start with prefix, then adds the new one (if any)
    function schimbaClasa(element, prefix, clasaNoua) {
        [...element.classList].filter((c) => c.startsWith(prefix)).forEach((c) => element.classList.remove(c));
        if (clasaNoua) element.classList.add(clasaNoua);
    }

    // #rrggbb → "r, g, b", for the soft glow behind the background
    function rgb(hex) {
        const n = parseInt(hex.slice(1), 16);
        return `${(n >> 16) & 255}, ${(n >> 8) & 255}, ${n & 255}`;
    }

    function aplicaCulori() {
        // An inline custom property beats the one from tema.php until the page is saved and reloaded
        corp.style.setProperty('--accent', campCuloare.value);
        corp.style.setProperty('--accent-2', campCuloare2.value);
        corp.style.setProperty('--stralucire', `rgba(${rgb(campCuloare.value)}, 0.09)`);
    }

    // Same rule as tema.php: dark or light text, whichever reads better on both colours
    function luminanta(hex) {
        const n = parseInt(hex.slice(1), 16);
        const canal = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; };
        return 0.2126 * canal((n >> 16) & 255) + 0.7152 * canal((n >> 8) & 255) + 0.0722 * canal(n & 255);
    }
    function contrast(a, b) {
        const [x, y] = [luminanta(a), luminanta(b)];
        return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
    }
    const VARIABILE_PROPRII = ['--fundal', '--card', '--text', '--text-slab', '--linie', '--bordura', '--chip'];
    function aplicaFundal() {
        grupFundal.hidden = !bifaProprii.checked;
        corp.classList.toggle('culori-proprii', bifaProprii.checked);
        if (!bifaProprii.checked) {
            VARIABILE_PROPRII.forEach((v) => corp.style.removeProperty(v));
            return;
        }
        const fundal = campFundal.value;
        const card = campCard.value;
        const inchis = '#1c1d1f';
        const deschis = '#f3f4f6';
        const text = Math.min(contrast(inchis, fundal), contrast(inchis, card))
            >= Math.min(contrast(deschis, fundal), contrast(deschis, card)) ? inchis : deschis;
        corp.style.setProperty('--fundal', fundal);
        corp.style.setProperty('--card', card);
        corp.style.setProperty('--text', text);
        corp.style.setProperty('--text-slab', `color-mix(in srgb, ${text} 68%, ${card})`);
        corp.style.setProperty('--linie', `color-mix(in srgb, ${text} 6%, transparent)`);
        corp.style.setProperty('--bordura', `color-mix(in srgb, ${text} 12%, transparent)`);
        corp.style.setProperty('--chip', `color-mix(in srgb, ${card} 88%, ${text})`);
    }

    // Same class names as includes/antet.php
    const reguli = {
        tema:    (v) => schimbaClasa(corp, 'tema-', v === 'mint' ? null : `tema-${v}`),
        font:    (v) => schimbaClasa(corp, 'font-', `font-${v}`),
        colturi: (v) => schimbaClasa(corp, 'colturi-', `colturi-${v}`),
        fundal:  (v) => schimbaClasa(corp, 'fundal-', v === 'grila' ? null : `fundal-${v}`),
        text:    (v) => schimbaClasa(radacina, 'text-', v === 'normal' ? null : `text-${v}`),
    };

    formular.addEventListener('change', (e) => {
        const camp = e.target;
        if (camp.type === 'radio' && reguli[camp.name]) {
            reguli[camp.name](camp.value);
            // A theme comes with its own two colours; the pickers can still change them after
            if (camp.name === 'tema') {
                campCuloare.value = camp.dataset.culoare;
                campCuloare2.value = camp.dataset.culoare2;
                aplicaCulori();
                // Own page colours not chosen yet: start them from the new theme's
                if (!bifaProprii.checked) {
                    campFundal.value = camp.dataset.fundal;
                    campCard.value = camp.dataset.card;
                }
            }
        }
    });
    // "input" fires while the colour picker is still open, so the page follows the mouse
    campCuloare.addEventListener('input', aplicaCulori);
    campCuloare2.addEventListener('input', aplicaCulori);
    bifaProprii.addEventListener('change', aplicaFundal);
    campFundal.addEventListener('input', aplicaFundal);
    campCard.addEventListener('input', aplicaFundal);
    grupFundal.hidden = !bifaProprii.checked;      // the two pickers show only when they apply
}

// "Delete the photo": ask first (the question comes from the page)
document.querySelectorAll('form[data-confirmare]').forEach((f) => {
    f.addEventListener('submit', (e) => {
        if (!window.confirm(f.dataset.confirmare)) e.preventDefault();
    });
});
