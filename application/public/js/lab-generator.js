/*
 * ÉMET Lab v2 : le générateur élite « votre application à vos couleurs en 30 secondes ».
 *
 * Règles de sécurité et de confidentialité :
 * - rien n'est envoyé au serveur ni enregistré dans le navigateur : le nom, les couleurs, le thème et le secteur
 *   vivent dans la page et, pour le partage, après le « # » de l'adresse (jamais transmis au serveur) ;
 * - le logo éventuel est lu et redimensionné uniquement dans le navigateur (Image + canvas PNG),
 *   n'est jamais envoyé à un serveur et n'est jamais inclus dans le lien de partage ;
 * - le nom est filtré (NFKC, lettres, chiffres, espaces et ponctuation simple, 40 signes au plus)
 *   et toujours inséré en texte pur (textContent) ;
 * - les couleurs sont des codes hexadécimaux vérifiés, sinon la couleur d'origine ;
 * - « Démonstration · données fictives · réalisée avec l'ÉMET Lab » reste visible, et un lien partagé
 *   l'annonce clairement : ce n'est pas l'application de l'entreprise nommée.
 */
(function () {
    'use strict';

    const root = document.querySelector('[data-lab-generator]');
    const core = window.EmetLabCore;
    if (!root || !core) {
        return;
    }

    const DEFAULT_MAIN = '#a86d1d';
    const DEFAULT_ACCENT = '#e8b84f';
    const DEFAULT_NAME = 'Votre marque';
    const MAX_NAME = 40;
    const MAX_LOGO_BYTES = 2 * 1024 * 1024;
    const ALLOWED_LOGO_TYPES = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'];
    const VALID_SECTORS = ['services', 'batiment', 'conseil', 'atelier'];

    const gallery = document.querySelector('[data-lab-examples]');
    const stage = document.querySelector('[data-martha-studio]');
    const form = root.querySelector('[data-generator-form]');
    const nameInput = form.querySelector('[name="generator_name"]');
    const sectorInput = form.querySelector('[name="generator_sector"]');
    const mainInput = form.querySelector('[name="generator_main"]');
    const accentInput = form.querySelector('[name="generator_accent"]');
    const logoInput = form.querySelector('[name="generator_logo"]');
    const logoThumb = root.querySelector('[data-generator-logo-thumb]');
    const logoClear = root.querySelector('[data-generator-logo-clear]');
    const themeButtons = Array.from(root.querySelectorAll('[data-generator-theme]'));
    const shareInput = root.querySelector('[data-generator-link]');
    const status = root.querySelector('[data-generator-status]');
    const hint = root.querySelector('[data-generator-hint]');
    const sharedNotice = document.querySelector('[data-generator-shared]');
    const sharedName = document.querySelector('[data-generator-shared-name]');

    let accentTouched = false;
    let currentTheme = 'clair';
    let currentLogoDataUrl = '';

    /* Le nom : lettres (toutes langues), chiffres, espaces et ponctuation simple. Tout le reste est retiré. */
    function cleanName(value) {
        const text = core.cleanBrandName(value)
            .normalize('NFKC')
            .replace(/[\u115F\u1160\u3164\uFFA0]/g, '')
            .replace(/[^\p{L}\p{M}\p{N} &'’.,()\-]/gu, '')
            .replace(/(\p{M}{2})\p{M}+/gu, '$1')
            .replace(/\s+/g, ' ')
            .trim();
        return Array.from(text).slice(0, MAX_NAME).join('').trim();
    }

    function hex(value, fallback) {
        return core.normalizeHexColor(value, fallback);
    }

    function lighten(color, amount) {
        const c = hex(color, DEFAULT_MAIN);
        const parts = [1, 3, 5].map((i) => parseInt(c.slice(i, i + 2), 16));
        return '#' + parts.map((v) => Math.round(v + (255 - v) * amount).toString(16).padStart(2, '0')).join('');
    }

    function luminance(color) {
        const c = hex(color, DEFAULT_MAIN);
        return [1, 3, 5].map((i) => parseInt(c.slice(i, i + 2), 16) / 255)
            .map((v) => (v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4)))
            .reduce((sum, v, i) => sum + v * [0.2126, 0.7152, 0.0722][i], 0);
    }

    function contrast(a, b) {
        const la = luminance(a);
        const lb = luminance(b);
        return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05);
    }

    /* Mémorise le texte d'origine de chaque en-tête d'écran de la galerie (« Votre marque · Module »). */
    const titlebars = gallery ? Array.from(gallery.querySelectorAll('.ls-titlebar-text')) : [];
    titlebars.forEach((node) => {
        node.dataset.module = node.textContent.split('·').slice(1).join('·').trim();
    });
    const brandNames = gallery ? Array.from(gallery.querySelectorAll('.ls-brand-name')) : [];
    const brandMarks = gallery ? Array.from(gallery.querySelectorAll('.ls-brand')) : [];

    function state() {
        const sectorVal = sectorInput && VALID_SECTORS.includes(sectorInput.value) ? sectorInput.value : 'services';
        return {
            name: cleanName(nameInput.value),
            main: hex(mainInput.value, DEFAULT_MAIN),
            accent: hex(accentInput.value, DEFAULT_ACCENT),
            theme: currentTheme === 'sombre' ? 'sombre' : 'clair',
            sector: sectorVal,
        };
    }

    function shareLink(s) {
        const params = new URLSearchParams();
        if (s.name) {
            params.set('nom', s.name);
        }
        params.set('couleur', s.main.slice(1));
        params.set('accent', s.accent.slice(1));
        if (s.theme !== 'clair') {
            params.set('theme', s.theme);
        }
        if (s.sector !== 'services') {
            params.set('secteur', s.sector);
        }
        return window.location.origin + window.location.pathname + '#' + params.toString();
    }

    function syncLogoThumb(label) {
        if (!logoThumb) {
            return;
        }
        logoThumb.replaceChildren();
        if (currentLogoDataUrl) {
            const img = document.createElement('img');
            img.src = currentLogoDataUrl;
            img.alt = '';
            logoThumb.append(img);
        } else {
            logoThumb.textContent = (label.trim()[0] || 'V').toUpperCase();
        }
        if (logoClear) {
            logoClear.hidden = !currentLogoDataUrl;
        }
    }

    function syncGalleryLogos() {
        brandMarks.forEach((wrap) => {
            const existing = wrap.querySelector('.ls-brand-custom-logo');
            const svg = wrap.querySelector('.ls-brand-mark');
            if (currentLogoDataUrl) {
                if (svg) {
                    svg.hidden = true;
                }
                const img = existing || document.createElement('img');
                img.className = 'ls-brand-custom-logo';
                img.src = currentLogoDataUrl;
                img.alt = '';
                img.width = 28;
                img.height = 28;
                if (!existing) {
                    wrap.prepend(img);
                }
            } else {
                if (existing) {
                    existing.remove();
                }
                if (svg) {
                    svg.hidden = false;
                }
            }
        });
    }

    function apply() {
        const s = state();
        const label = s.name || DEFAULT_NAME;
        const onMain = core.readableTextColor(s.main);
        const onAccent = core.readableTextColor(s.accent);

        if (stage) {
            stage.style.setProperty('--generator-main', s.main);
            stage.style.setProperty('--generator-accent', s.accent);
            stage.style.setProperty('--generator-on-main', onMain);
            stage.style.setProperty('--generator-on-accent', onAccent);
        }

        if (gallery) {
            gallery.setAttribute('data-gallery-theme', s.theme);
            gallery.style.setProperty('--generator-main', s.main);
            gallery.style.setProperty('--generator-accent', s.accent);
            gallery.style.setProperty('--generator-on-main', onMain);
            gallery.style.setProperty('--generator-on-accent', onAccent);
            gallery.classList.toggle('is-long-name', Array.from(label).length > 22);
        }

        brandNames.forEach((node) => { node.textContent = label; });
        titlebars.forEach((node) => { node.textContent = label + (node.dataset.module ? ' · ' + node.dataset.module : ''); });
        syncLogoThumb(label);
        syncGalleryLogos();

        themeButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(btn.getAttribute('data-generator-theme') === s.theme));
        });

        shareInput.value = shareLink(s);
        const surface = s.theme === 'sombre' ? '#141618' : '#FBFAF7';
        hint.hidden = contrast(s.main, surface) >= 2.6;

        if (window.EmetMarthaStudio && typeof window.EmetMarthaStudio.setBrand === 'function') {
            window.EmetMarthaStudio.setBrand({
                name: s.name,
                main: s.main,
                accent: s.accent,
                onMain,
                onAccent,
                logoDataUrl: currentLogoDataUrl,
                theme: s.theme,
                sector: s.sector,
            });
        }
    }

    function fromHash() {
        if (!window.location.hash || window.location.hash.length < 2) {
            return false;
        }
        let params;
        try {
            params = new URLSearchParams(window.location.hash.slice(1));
        } catch (error) {
            return false;
        }
        if (!['nom', 'couleur', 'accent'].some((key) => params.has(key))) {
            return false;
        }
        const name = cleanName(params.get('nom') || '');
        const main = hex('#' + String(params.get('couleur') || '').replace(/^#/, ''), DEFAULT_MAIN);
        const accent = hex('#' + String(params.get('accent') || '').replace(/^#/, ''), lighten(main, 0.35));
        const theme = params.get('theme') === 'sombre' ? 'sombre' : 'clair';
        const sector = VALID_SECTORS.includes(params.get('secteur') || '') ? params.get('secteur') : 'services';

        nameInput.value = name;
        mainInput.value = main;
        accentInput.value = accent;
        currentTheme = theme;
        if (sectorInput) {
            sectorInput.value = sector;
        }
        accentTouched = true;
        if (sharedNotice) {
            sharedName.textContent = name ? '« ' + name + ' »' : 'cette entreprise';
            sharedNotice.hidden = false;
        }
        return true;
    }

    /* Lecture et conversion locale du logo en PNG (128x128 max) : jamais envoyé, jamais exécuté en SVG brut. */
    function handleLogoFile(file) {
        if (!file) {
            return;
        }
        if (!ALLOWED_LOGO_TYPES.includes(file.type)) {
            status.textContent = 'Format accepté : PNG, JPG, WebP ou SVG.';
            logoInput.value = '';
            return;
        }
        if (file.size > MAX_LOGO_BYTES) {
            status.textContent = 'Image trop lourde : choisissez un logo de 2 Mo au plus.';
            logoInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const rawUrl = typeof reader.result === 'string' ? reader.result : '';
            if (!rawUrl.startsWith('data:image/')) {
                status.textContent = 'Impossible de lire cette image.';
                return;
            }
            const img = new Image();
            img.onload = () => {
                const maxSide = 128;
                const scale = Math.min(1, maxSide / Math.max(img.naturalWidth || maxSide, img.naturalHeight || maxSide));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round((img.naturalWidth || maxSide) * scale));
                canvas.height = Math.max(1, Math.round((img.naturalHeight || maxSide) * scale));
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    return;
                }
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                try {
                    currentLogoDataUrl = canvas.toDataURL('image/png');
                    status.textContent = 'Logo appliqué localement. Il reste dans votre navigateur et n’est jamais envoyé ni inclus dans le lien.';
                    apply();
                } catch (err) {
                    status.textContent = 'Impossible de convertir ce logo dans le navigateur.';
                }
            };
            img.onerror = () => {
                status.textContent = 'Ce fichier image n’a pas pu être affiché.';
            };
            img.src = rawUrl;
        };
        reader.readAsDataURL(file);
    }

    nameInput.addEventListener('input', () => {
        const cleaned = cleanName(nameInput.value);
        const typed = nameInput.value.trim().replace(/\s+/g, ' ');
        if (typed !== cleaned && typed.slice(0, MAX_NAME) !== cleaned) {
            status.textContent = 'Seuls les lettres, les chiffres, les espaces et la ponctuation simple sont gardés.';
        } else {
            status.textContent = '';
        }
        apply();
    });

    if (sectorInput) {
        sectorInput.addEventListener('change', () => {
            status.textContent = 'Exemples fictifs adaptés au secteur choisi.';
            apply();
        });
    }

    mainInput.addEventListener('input', () => {
        if (!accentTouched) {
            accentInput.value = lighten(mainInput.value, 0.35);
        }
        apply();
    });

    accentInput.addEventListener('input', () => {
        accentTouched = true;
        apply();
    });

    root.querySelectorAll('[data-generator-preset]').forEach((button) => {
        button.addEventListener('click', () => {
            mainInput.value = hex(button.getAttribute('data-generator-preset'), DEFAULT_MAIN);
            accentInput.value = lighten(mainInput.value, 0.35);
            accentTouched = false;
            root.querySelectorAll('[data-generator-preset]').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
            apply();
        });
    });

    themeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            currentTheme = button.getAttribute('data-generator-theme') === 'sombre' ? 'sombre' : 'clair';
            apply();
        });
    });

    if (logoInput) {
        logoInput.addEventListener('change', () => {
            if (logoInput.files && logoInput.files[0]) {
                handleLogoFile(logoInput.files[0]);
            }
        });
    }

    if (logoClear) {
        logoClear.addEventListener('click', () => {
            currentLogoDataUrl = '';
            if (logoInput) {
                logoInput.value = '';
            }
            status.textContent = 'Logo retiré.';
            apply();
        });
    }

    root.querySelector('[data-generator-copy]').addEventListener('click', () => {
        const link = shareInput.value;
        const done = () => { status.textContent = 'Lien copié. Il garde seulement le nom, le secteur et les couleurs, jamais de logo.'; };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(link).then(done, () => { shareInput.select(); status.textContent = 'Copiez le lien sélectionné.'; });
        } else {
            shareInput.select();
            status.textContent = 'Copiez le lien sélectionné.';
        }
    });

    root.querySelector('[data-generator-reset]').addEventListener('click', () => {
        nameInput.value = '';
        mainInput.value = DEFAULT_MAIN;
        accentInput.value = DEFAULT_ACCENT;
        currentTheme = 'clair';
        currentLogoDataUrl = '';
        if (sectorInput) {
            sectorInput.value = 'services';
        }
        if (logoInput) {
            logoInput.value = '';
        }
        accentTouched = false;
        root.querySelectorAll('[data-generator-preset]').forEach((b) => b.setAttribute('aria-pressed', 'false'));
        if (sharedNotice) {
            sharedNotice.hidden = true;
        }
        status.textContent = 'Tout est remis à zéro.';
        apply();
        if (window.EmetMarthaStudio && typeof window.EmetMarthaStudio.resetDemo === 'function') {
            window.EmetMarthaStudio.resetDemo();
        }
        nameInput.focus();
    });

    form.addEventListener('submit', (event) => { event.preventDefault(); });

    /* Un autre lien collé dans la même page : on relit l'adresse. */
    window.addEventListener('hashchange', () => {
        if (fromHash()) {
            apply();
        }
    });

    fromHash();
    apply();
}());
