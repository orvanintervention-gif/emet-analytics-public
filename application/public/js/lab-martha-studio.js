/*
 * ÉMET Lab v2 — Studio interactif Martha (Générateur élite)
 *
 * Reproduit les quatre écrans opérationnels clés de Martha dans le navigateur :
 *   1. Tableau de bord (briefing, 4 KPIs dynamiques, À traiter, Journal récent)
 *   2. Clients & Fiche 360 (recherche, filtres, création, onglets, étiquettes)
 *   3. Devis (catalogue rapide, lignes éditables, remise, TVA/franchise, aperçu imprimable)
 *   4. Calendrier / Planning (Semaine / Mois / Jour, détail du jour, ajout d'événement)
 *
 * Règles de sécurité strictes :
 * - 100 % navigateur : aucun appel réseau, aucun stockage persistant, aucune balise <form>.
 * - Construction DOM pure (createElement / textContent) : zéro injection HTML.
 * - Données entièrement fictives, aucune marque ÉMET dans l'application de démonstration.
 */
(function () {
    'use strict';

    const core = window.EmetLabCore;
    const root = document.querySelector('[data-martha-studio]');
    if (!root || !core) {
        return;
    }

    const euros = (amount) => core.formatEuros(amount);

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    }

    function svgIcon(paths, size) {
        const ns = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(ns, 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('width', String(size || 18));
        svg.setAttribute('height', String(size || 18));
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '1.8');
        svg.setAttribute('stroke-linecap', 'round');
        svg.setAttribute('stroke-linejoin', 'round');
        svg.setAttribute('aria-hidden', 'true');
        paths.forEach((def) => {
            const shape = document.createElementNS(ns, def[0]);
            Object.entries(def[1]).forEach(([k, v]) => shape.setAttribute(k, v));
            svg.appendChild(shape);
        });
        return svg;
    }

    const ICONS = {
        dashboard: () => svgIcon([['rect', { x: '3', y: '3', width: '7', height: '9', rx: '1.5' }], ['rect', { x: '14', y: '3', width: '7', height: '5', rx: '1.5' }], ['rect', { x: '14', y: '12', width: '7', height: '9', rx: '1.5' }], ['rect', { x: '3', y: '16', width: '7', height: '5', rx: '1.5' }]]),
        clients: () => svgIcon([['circle', { cx: '9', cy: '8', r: '3.5' }], ['path', { d: 'M3 19.5c.6-3.2 2.9-5 6-5s5.4 1.8 6 5' }], ['circle', { cx: '17.5', cy: '9', r: '2.5' }], ['path', { d: 'M16 19.5c.3-2 1.7-3.4 3.8-3.8' }]]),
        quotes: () => svgIcon([['path', { d: 'M6 3h9l4 4v14H6z' }], ['path', { d: 'M15 3v4h4' }], ['path', { d: 'M9 12h6' }], ['path', { d: 'M9 16h4' }]]),
        calendar: () => svgIcon([['rect', { x: '3', y: '5', width: '18', height: '16', rx: '2' }], ['path', { d: 'M3 10h18' }], ['path', { d: 'M8 3v4' }], ['path', { d: 'M16 3v4' }]]),
        search: () => svgIcon([['circle', { cx: '11', cy: '11', r: '7' }], ['path', { d: 'm20 20-3.5-3.5' }]], 15),
        plus: () => svgIcon([['path', { d: 'M12 5v14' }], ['path', { d: 'M5 12h14' }]], 15),
    };

    const SECTORS = {
        services: {
            label: 'Services & entretien',
            defaultBrand: 'Maison Solène',
            catalog: [
                { label: 'Entretien hebdomadaire bureaux (h)', unit_price: 42 },
                { label: 'Remise en état complète', unit_price: 290 },
                { label: 'Nettoyage vitrerie façade', unit_price: 115 },
                { label: 'Déplacement et matériel', unit_price: 35 },
            ],
            clients: [
                { id: 'c1', name: 'Résidence Les Tilleuls', kind: 'Entreprise', status: 'Client actif', email: 'syndic@tilleuls-exemple.test', phone: '04 00 00 11 20', city: 'Aix-en-Provence', tags: ['Contrat mensuel', 'Prioritaire'], history: ['Devis D-2026-041 préparé pour la remise en état', 'Passage équipe A confirmé mardi matin'] },
                { id: 'c2', name: 'Cabinet Moreau & Associés', kind: 'Entreprise', status: 'Prospect', email: 'accueil@moreau-exemple.test', phone: '04 00 00 22 45', city: 'Toulon', tags: ['Demande site'], history: ['Fiche créée suite à une demande de devis', 'Visite de repérage proposée jeudi à 10 h'] },
                { id: 'c3', name: 'Boulangerie Valmont', kind: 'Entreprise', status: 'Client actif', email: 'contact@valmont-exemple.test', phone: '04 00 00 33 18', city: 'Hyères', tags: ['Vitrerie'], history: ['Devis D-2026-039 accepté par le client', 'Intervention vitrerie terminée sans réserve'] },
                { id: 'c4', name: 'Camille Laurent', kind: 'Particulier', status: 'Prospect', email: 'camille.laurent@exemple.test', phone: '06 00 00 44 12', city: 'Sanary', tags: ['Remise en état'], history: ['Demande reçue pour un logement T3'] },
            ],
            quotes: [
                {
                    id: 'q1', ref: 'D-2026-041', clientId: 'c1', title: 'Entretien trimestriel et vitrerie', status: 'Brouillon chiffré', discount: 5, vatMode: 'standard',
                    lines: [
                        { label: 'Entretien hebdomadaire bureaux (h)', quantity: 8, unit_price: 42 },
                        { label: 'Nettoyage vitrerie façade', quantity: 2, unit_price: 115 },
                        { label: 'Déplacement et matériel', quantity: 1, unit_price: 35 },
                    ],
                },
                {
                    id: 'q2', ref: 'D-2026-039', clientId: 'c3', title: 'Forfait vitrerie boutique', status: 'Accepté', discount: 0, vatMode: 'standard',
                    lines: [
                        { label: 'Nettoyage vitrerie façade', quantity: 3, unit_price: 115 },
                        { label: 'Déplacement et matériel', quantity: 1, unit_price: 35 },
                    ],
                },
            ],
            events: [
                { id: 'e1', dayIndex: 0, time: '09:00', title: 'Entretien parties communes', client: 'Résidence Les Tilleuls', team: 'Équipe A', type: 'Intervention', status: 'Confirmé' },
                { id: 'e2', dayIndex: 1, time: '14:30', title: 'Vitrerie vitrine principale', client: 'Boulangerie Valmont', team: 'Équipe B', type: 'Intervention', status: 'Confirmé' },
                { id: 'e3', dayIndex: 2, time: '10:00', title: 'Visite de chiffrage locaux', client: 'Cabinet Moreau & Associés', team: 'Direction', type: 'Rendez-vous', status: 'À confirmer' },
                { id: 'e4', dayIndex: 3, time: '11:00', title: 'Relance devis D-2026-041', client: 'Résidence Les Tilleuls', team: 'Bureau', type: 'Relance', status: 'À faire' },
                { id: 'e5', dayIndex: 4, time: '08:30', title: 'Remise en état T3', client: 'Camille Laurent', team: 'Équipe A', type: 'Intervention', status: 'Confirmé' },
            ],
        },
        batiment: {
            label: 'Artisanat & dépannage',
            defaultBrand: 'Atelier Vermeer',
            catalog: [
                { label: 'Diagnostic et recherche de panne', unit_price: 75 },
                { label: 'Main-d’œuvre qualifiée (h)', unit_price: 62 },
                { label: 'Fourniture pièce standard', unit_price: 145 },
                { label: 'Forfait déplacement chantier', unit_price: 45 },
            ],
            clients: [
                { id: 'c1', name: 'Copropriété Beauregard', kind: 'Entreprise', status: 'Client actif', email: 'gestion@beauregard-exemple.test', phone: '04 00 00 51 10', city: 'Marseille', tags: ['Chauffage', 'Contrat annuel'], history: ['Devis D-2026-041 préparé pour le remplacement circulateur', 'Diagnostic effectué sur chaufferie'] },
                { id: 'c2', name: 'Restaurant Le Belvédère', kind: 'Entreprise', status: 'Prospect', email: 'direction@belvedere-exemple.test', phone: '04 00 00 62 24', city: 'Cassis', tags: ['Urgence 48 h'], history: ['Demande de vérification électrique en cuisine'] },
                { id: 'c3', name: 'Famille Mercier', kind: 'Particulier', status: 'Client actif', email: 'mercier.famille@exemple.test', phone: '06 00 00 73 19', city: 'Bandol', tags: ['Sanitaire'], history: ['Devis D-2026-039 accepté pour remplacement ballon'] },
                { id: 'c4', name: 'Pharmacie du Parc', kind: 'Entreprise', status: 'Prospect', email: 'contact@pharmaparc-exemple.test', phone: '04 00 00 84 30', city: 'La Seyne', tags: ['Climatisation'], history: ['Demande d’entretien saisonnier enregistrée'] },
            ],
            quotes: [
                {
                    id: 'q1', ref: 'D-2026-041', clientId: 'c1', title: 'Remplacement circulateur chaufferie', status: 'Brouillon chiffré', discount: 0, vatMode: 'standard',
                    lines: [
                        { label: 'Diagnostic et recherche de panne', quantity: 1, unit_price: 75 },
                        { label: 'Main-d’œuvre qualifiée (h)', quantity: 4, unit_price: 62 },
                        { label: 'Fourniture pièce standard', quantity: 2, unit_price: 145 },
                    ],
                },
                {
                    id: 'q2', ref: 'D-2026-039', clientId: 'c3', title: 'Pose chauffe-eau 200 L', status: 'Accepté', discount: 5, vatMode: 'standard',
                    lines: [
                        { label: 'Main-d’œuvre qualifiée (h)', quantity: 5, unit_price: 62 },
                        { label: 'Fourniture pièce standard', quantity: 3, unit_price: 145 },
                        { label: 'Forfait déplacement chantier', quantity: 1, unit_price: 45 },
                    ],
                },
            ],
            events: [
                { id: 'e1', dayIndex: 0, time: '08:30', title: 'Pose chauffe-eau', client: 'Famille Mercier', team: 'Équipe 1', type: 'Intervention', status: 'Confirmé' },
                { id: 'e2', dayIndex: 1, time: '10:30', title: 'Visite tableau cuisine', client: 'Restaurant Le Belvédère', team: 'Chef chantier', type: 'Rendez-vous', status: 'À confirmer' },
                { id: 'e3', dayIndex: 2, time: '14:00', title: 'Contrôle chaufferie', client: 'Copropriété Beauregard', team: 'Équipe 2', type: 'Intervention', status: 'Confirmé' },
                { id: 'e4', dayIndex: 3, time: '09:30', title: 'Relance devis circulateur', client: 'Copropriété Beauregard', team: 'Bureau', type: 'Relance', status: 'À faire' },
                { id: 'e5', dayIndex: 4, time: '09:00', title: 'Entretien climatisation', client: 'Pharmacie du Parc', team: 'Équipe 1', type: 'Intervention', status: 'Confirmé' },
            ],
        },
        conseil: {
            label: 'Conseil & bureau',
            defaultBrand: 'Cabinet Nord',
            catalog: [
                { label: 'Atelier de cadrage (demi-journée)', unit_price: 480 },
                { label: 'Journée d’accompagnement', unit_price: 890 },
                { label: 'Audit de dossier et synthèse écrite', unit_price: 620 },
                { label: 'Session de suivi mensuel', unit_price: 240 },
            ],
            clients: [
                { id: 'c1', name: 'Maison Delacroix', kind: 'Entreprise', status: 'Client actif', email: 'direction@delacroix-exemple.test', phone: '01 00 00 12 80', city: 'Lyon', tags: ['Accompagnement', 'Trimestriel'], history: ['Devis D-2026-041 envoyé en relecture', 'Point mensuel réalisé mardi'] },
                { id: 'c2', name: 'Coopérative Vermeer', kind: 'Entreprise', status: 'Prospect', email: 'projets@vermeer-exemple.test', phone: '01 00 00 23 90', city: 'Bordeaux', tags: ['Cadrage'], history: ['Premier échange téléphonique noté', 'Atelier découverte proposé mercredi'] },
                { id: 'c3', name: 'Librairie Nord', kind: 'Entreprise', status: 'Client actif', email: 'gestion@librairienord-exemple.test', phone: '03 00 00 34 71', city: 'Lille', tags: ['Audit'], history: ['Audit livré et validé par la direction'] },
                { id: 'c4', name: 'Thomas Garnier', kind: 'Particulier', status: 'Prospect', email: 't.garnier@exemple.test', phone: '06 00 00 45 60', city: 'Nantes', tags: ['Création'], history: ['Demande de cadrage reçue'] },
            ],
            quotes: [
                {
                    id: 'q1', ref: 'D-2026-041', clientId: 'c1', title: 'Accompagnement organisation Q1', status: 'Brouillon chiffré', discount: 0, vatMode: 'franchise',
                    lines: [
                        { label: 'Atelier de cadrage (demi-journée)', quantity: 1, unit_price: 480 },
                        { label: 'Journée d’accompagnement', quantity: 2, unit_price: 890 },
                        { label: 'Session de suivi mensuel', quantity: 2, unit_price: 240 },
                    ],
                },
                {
                    id: 'q2', ref: 'D-2026-039', clientId: 'c3', title: 'Audit de dossier complet', status: 'Accepté', discount: 0, vatMode: 'franchise',
                    lines: [
                        { label: 'Audit de dossier et synthèse écrite', quantity: 1, unit_price: 620 },
                        { label: 'Atelier de cadrage (demi-journée)', quantity: 1, unit_price: 480 },
                    ],
                },
            ],
            events: [
                { id: 'e1', dayIndex: 0, time: '10:00', title: 'Point d’avancement Q1', client: 'Maison Delacroix', team: 'Consultant', type: 'Rendez-vous', status: 'Confirmé' },
                { id: 'e2', dayIndex: 2, time: '14:00', title: 'Atelier découverte besoin', client: 'Coopérative Vermeer', team: 'Direction', type: 'Rendez-vous', status: 'À confirmer' },
                { id: 'e3', dayIndex: 3, time: '09:30', title: 'Restitution synthèse écrite', client: 'Librairie Nord', team: 'Consultant', type: 'Intervention', status: 'Confirmé' },
                { id: 'e4', dayIndex: 3, time: '16:00', title: 'Relance proposition D-2026-041', client: 'Maison Delacroix', team: 'Bureau', type: 'Relance', status: 'À faire' },
                { id: 'e5', dayIndex: 4, time: '10:30', title: 'Appel de cadrage initial', client: 'Thomas Garnier', team: 'Direction', type: 'Rendez-vous', status: 'Confirmé' },
            ],
        },
        atelier: {
            label: 'Commerce & atelier',
            defaultBrand: 'Atelier Rivage',
            catalog: [
                { label: 'Fabrication sur mesure (lot)', unit_price: 340 },
                { label: 'Finition et contrôle qualité', unit_price: 95 },
                { label: 'Conditionnement et préparation', unit_price: 45 },
                { label: 'Livraison locale dédiée', unit_price: 60 },
            ],
            clients: [
                { id: 'c1', name: 'Hôtel Rivage', kind: 'Entreprise', status: 'Client actif', email: 'achats@hotelrivage-exemple.test', phone: '04 00 00 91 12', city: 'Nice', tags: ['Hôtellerie', 'Récurrent'], history: ['Devis D-2026-041 en attente de validation', 'Livraison précédente signée sans réserve'] },
                { id: 'c2', name: 'Épicerie des Halles', kind: 'Entreprise', status: 'Prospect', email: 'bonjour@halles-exemple.test', phone: '04 00 00 82 33', city: 'Avignon', tags: ['Nouveau point de vente'], history: ['Échantillons préparés à l’atelier'] },
                { id: 'c3', name: 'Café Lumières', kind: 'Entreprise', status: 'Client actif', email: 'commande@lumieres-exemple.test', phone: '04 00 00 73 41', city: 'Cannes', tags: ['Livraison mardi'], history: ['Commande mensuelle validée'] },
                { id: 'c4', name: 'Claire Fabre', kind: 'Particulier', status: 'Prospect', email: 'claire.fabre@exemple.test', phone: '06 00 00 64 55', city: 'Antibes', tags: ['Sur mesure'], history: ['Demande de personnalisation enregistrée'] },
            ],
            quotes: [
                {
                    id: 'q1', ref: 'D-2026-041', clientId: 'c1', title: 'Lot équipements chambres', status: 'Brouillon chiffré', discount: 10, vatMode: 'standard',
                    lines: [
                        { label: 'Fabrication sur mesure (lot)', quantity: 4, unit_price: 340 },
                        { label: 'Finition et contrôle qualité', quantity: 2, unit_price: 95 },
                        { label: 'Livraison locale dédiée', quantity: 1, unit_price: 60 },
                    ],
                },
                {
                    id: 'q2', ref: 'D-2026-039', clientId: 'c3', title: 'Réassort comptoir', status: 'Accepté', discount: 0, vatMode: 'standard',
                    lines: [
                        { label: 'Fabrication sur mesure (lot)', quantity: 2, unit_price: 340 },
                        { label: 'Conditionnement et préparation', quantity: 2, unit_price: 45 },
                    ],
                },
            ],
            events: [
                { id: 'e1', dayIndex: 0, time: '09:30', title: 'Préparation lot comptoir', client: 'Café Lumières', team: 'Atelier', type: 'Intervention', status: 'Confirmé' },
                { id: 'e2', dayIndex: 1, time: '11:00', title: 'Présentation échantillons', client: 'Épicerie des Halles', team: 'Commercial', type: 'Rendez-vous', status: 'À confirmer' },
                { id: 'e3', dayIndex: 2, time: '15:00', title: 'Contrôle qualité avant départ', client: 'Hôtel Rivage', team: 'Atelier', type: 'Intervention', status: 'Confirmé' },
                { id: 'e4', dayIndex: 3, time: '10:00', title: 'Relance devis D-2026-041', client: 'Hôtel Rivage', team: 'Bureau', type: 'Relance', status: 'À faire' },
                { id: 'e5', dayIndex: 4, time: '08:30', title: 'Livraison locale', client: 'Café Lumières', team: 'Tournée', type: 'Intervention', status: 'Confirmé' },
            ],
        },
    };

    const WEEK_DAYS = [
        { short: 'Lun', full: 'Lundi 1er déc.', num: '1' },
        { short: 'Mar', full: 'Mardi 2 déc.', num: '2' },
        { short: 'Mer', full: 'Mercredi 3 déc.', num: '3' },
        { short: 'Jeu', full: 'Jeudi 4 déc.', num: '4' },
        { short: 'Ven', full: 'Vendredi 5 déc.', num: '5' },
    ];

    const MONTH_DAYS = [
        '30', '1', '2', '3', '4', '5', '6',
        '7', '8', '9', '10', '11', '12', '13',
        '14', '15', '16', '17', '18', '19', '20',
        '21', '22', '23', '24', '25', '26', '27',
    ];

    function clone(obj) {
        return JSON.parse(JSON.stringify(obj));
    }

    function initialsOf(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        return (parts.slice(0, 2).map((p) => p[0]).join('') || 'V').toUpperCase();
    }

    function slugOf(name) {
        return String(name || 'votre-entreprise')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '') || 'votre-entreprise';
    }

    const state = {
        brand: {
            name: '',
            main: '#a86d1d',
            accent: '#e8b84f',
            onMain: '#ffffff',
            onAccent: '#171717',
            logoDataUrl: '',
            theme: 'clair',
            sector: 'services',
        },
        viewport: 'desktop',
        activeView: 'dashboard',
        clientSearch: '',
        clientFilter: 'all',
        selectedClientId: 'c1',
        clientTab: 'overview',
        addingClient: false,
        selectedQuoteId: 'q1',
        calendarView: 'week',
        calendarTypeFilter: 'all',
        selectedDayIndex: 0,
        addingEvent: false,
        clients: [],
        quotes: [],
        events: [],
        catalog: [],
        journal: [],
        quoteCounter: 42,
        clientCounter: 5,
        eventCounter: 6,
    };

    function loadSectorData(sectorKey) {
        const key = SECTORS[sectorKey] ? sectorKey : 'services';
        const src = SECTORS[key];
        state.brand.sector = key;
        state.catalog = clone(src.catalog);
        state.clients = clone(src.clients);
        state.quotes = clone(src.quotes);
        state.events = clone(src.events);
        state.selectedClientId = state.clients[0].id;
        state.selectedQuoteId = state.quotes[0].id;
        state.selectedDayIndex = 0;
        state.clientTab = 'overview';
        state.addingClient = false;
        state.addingEvent = false;
        state.journal = [
            { title: 'Devis ' + state.quotes[0].ref + ' préparé', detail: clientNameById(state.quotes[0].clientId) + ' · Brouillon chiffré', time: 'Aujourd’hui, 09:40' },
            { title: 'Rendez-vous ajouté à l’agenda', detail: state.events[2].title + ' · ' + WEEK_DAYS[state.events[2].dayIndex].full, time: 'Aujourd’hui, 09:15' },
            { title: 'Devis ' + state.quotes[1].ref + ' accepté', detail: clientNameById(state.quotes[1].clientId), time: 'Hier, 17:20' },
        ];
    }

    function displayBrandName() {
        return state.brand.name || SECTORS[state.brand.sector].defaultBrand;
    }

    function clientById(id) {
        return state.clients.find((c) => c.id === id) || state.clients[0];
    }

    function clientNameById(id) {
        const c = state.clients.find((item) => item.id === id);
        return c ? c.name : 'Client exemple';
    }

    function quoteById(id) {
        return state.quotes.find((q) => q.id === id) || state.quotes[0];
    }

    function quoteTotal(quote) {
        return core.computeQuote(quote.lines, {
            discount_percent: quote.discount,
            vat_mode: quote.vatMode,
        });
    }

    function addJournal(title, detail) {
        state.journal.unshift({ title, detail, time: 'À l’instant' });
        if (state.journal.length > 12) {
            state.journal.length = 12;
        }
    }

    let toastTimer = null;
    function showToast(message) {
        if (!toastEl) {
            return;
        }
        toastEl.textContent = '✓ ' + message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2400);
    }

    // Construction du châssis statique (1 seule fois)
    const appEl = root.querySelector('[data-mlab-app]');
    const urlTextEl = root.querySelector('[data-mlab-url]');
    const brandNameEls = Array.from(root.querySelectorAll('[data-mlab-brand-name]'));
    const brandLogoEls = Array.from(root.querySelectorAll('[data-mlab-brand-logo]'));
    const topbarTitleEl = root.querySelector('[data-mlab-topbar-title]');
    const viewContainer = root.querySelector('[data-mlab-view]');
    const navButtons = Array.from(root.querySelectorAll('[data-mlab-nav]'));
    const mobileTabButtons = Array.from(root.querySelectorAll('[data-mlab-mobile-nav]'));
    const viewportButtons = Array.from(root.querySelectorAll('[data-studio-viewport]'));
    const resetDemoBtn = root.querySelector('[data-studio-reset-demo]');
    const quickNewBtn = root.querySelector('[data-mlab-quick-new]');
    const searchInput = root.querySelector('[data-mlab-search]');
    const searchResults = root.querySelector('[data-mlab-search-results]');
    const toastEl = root.querySelector('[data-mlab-toast]');

    // Injecte les icônes SVG propres dans la navigation
    navButtons.forEach((btn) => {
        const key = btn.getAttribute('data-mlab-nav');
        if (ICONS[key]) {
            btn.prepend(ICONS[key]());
        }
    });
    mobileTabButtons.forEach((btn) => {
        const key = btn.getAttribute('data-mlab-mobile-nav');
        if (ICONS[key]) {
            btn.prepend(ICONS[key]());
        }
    });
    if (quickNewBtn) {
        quickNewBtn.prepend(ICONS.plus());
    }
    const searchIconSlot = root.querySelector('[data-mlab-search-icon]');
    if (searchIconSlot) {
        const searchSvg = ICONS.search();
        searchSvg.setAttribute('class', 'mlab-search-icon');
        searchIconSlot.replaceWith(searchSvg);
    }

    function renderBrandChrome() {
        const name = displayBrandName();
        appEl.setAttribute('data-mlab-theme', state.brand.theme);
        appEl.setAttribute('data-mlab-viewport', state.viewport);
        appEl.classList.toggle('is-long-brand', Array.from(name).length > 18);
        appEl.style.setProperty('--mlab-brand', state.brand.main);
        appEl.style.setProperty('--mlab-accent', state.brand.accent);
        appEl.style.setProperty('--mlab-on-brand', state.brand.onMain);
        appEl.style.setProperty('--mlab-on-accent', state.brand.onAccent);

        brandNameEls.forEach((node) => {
            node.textContent = name;
        });
        if (urlTextEl) {
            urlTextEl.textContent = 'app.' + slugOf(name) + '.exemple/' + viewUrlSlug(state.activeView);
        }
        brandLogoEls.forEach((box) => {
            box.replaceChildren();
            if (state.brand.logoDataUrl) {
                box.classList.add('has-image');
                const img = document.createElement('img');
                img.src = state.brand.logoDataUrl;
                img.alt = '';
                box.appendChild(img);
            } else {
                box.classList.remove('has-image');
                box.textContent = initialsOf(name).slice(0, 1);
            }
        });
    }

    function viewUrlSlug(view) {
        return { dashboard: 'tableau-de-bord', clients: 'clients', quotes: 'devis', calendar: 'calendrier' }[view] || 'tableau-de-bord';
    }

    function viewTitle(view) {
        return {
            dashboard: 'Tableau de bord',
            clients: 'Clients & fiches 360',
            quotes: 'Devis',
            calendar: 'Calendrier & planning',
        }[view] || 'Tableau de bord';
    }

    function updateNavBadges() {
        const counts = {
            dashboard: pendingTasks().length,
            clients: state.clients.length,
            quotes: state.quotes.length,
            calendar: state.events.length,
        };
        navButtons.forEach((btn) => {
            const key = btn.getAttribute('data-mlab-nav');
            const active = key === state.activeView;
            btn.classList.toggle('is-active', active);
            if (active) {
                btn.setAttribute('aria-current', 'page');
            } else {
                btn.removeAttribute('aria-current');
            }
            const badge = btn.querySelector('[data-mlab-count]');
            if (badge && counts[key] !== undefined) {
                badge.textContent = String(counts[key]);
            }
        });
        mobileTabButtons.forEach((btn) => {
            const active = btn.getAttribute('data-mlab-mobile-nav') === state.activeView;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', String(active));
        });
        if (topbarTitleEl) {
            topbarTitleEl.textContent = viewTitle(state.activeView);
        }
    }

    function pendingTasks() {
        const tasks = [];
        state.quotes.filter((q) => q.status !== 'Accepté').forEach((q) => {
            tasks.push({
                id: 'task-q-' + q.id,
                title: 'Valider le devis ' + q.ref,
                meta: clientNameById(q.clientId) + ' · ' + euros(quoteTotal(q).total),
                cta: q.status === 'Brouillon' ? 'Chiffrer' : 'Marquer accepté',
                run: () => {
                    q.status = q.status === 'Brouillon' ? 'Brouillon chiffré' : 'Accepté';
                    addJournal('Devis ' + q.ref + ' → ' + q.status, clientNameById(q.clientId) + ' · ' + euros(quoteTotal(q).total));
                    showToast('Devis ' + q.ref + ' passé en « ' + q.status + ' »');
                    render();
                },
            });
        });
        state.clients.filter((c) => c.status === 'Prospect').slice(0, 2).forEach((c) => {
            tasks.push({
                id: 'task-c-' + c.id,
                title: 'Passer ' + c.name + ' en client actif',
                meta: c.kind + ' · ' + c.city,
                cta: 'Activer',
                run: () => {
                    c.status = 'Client actif';
                    c.history.unshift('Passé en client actif depuis le tableau de bord');
                    addJournal('Client activé : ' + c.name, c.city);
                    showToast(c.name + ' est maintenant client actif');
                    render();
                },
            });
        });
        state.events.filter((ev) => ev.status === 'À confirmer').slice(0, 1).forEach((ev) => {
            tasks.push({
                id: 'task-e-' + ev.id,
                title: 'Confirmer « ' + ev.title + ' »',
                meta: WEEK_DAYS[ev.dayIndex].full + ' à ' + ev.time + ' · ' + ev.client,
                cta: 'Confirmer',
                run: () => {
                    ev.status = 'Confirmé';
                    addJournal('Rendez-vous confirmé', ev.title + ' · ' + ev.client);
                    showToast('Rendez-vous confirmé dans le planning');
                    render();
                },
            });
        });
        return tasks;
    }

    /* ======================================================================
       VUE 1 : TABLEAU DE BORD MARTHA
       ====================================================================== */

    function renderDashboard() {
        const frag = document.createDocumentFragment();
        const activeClients = state.clients.filter((c) => c.status === 'Client actif').length;
        const pendingQuotes = state.quotes.filter((q) => q.status !== 'Accepté');
        const pendingSum = pendingQuotes.reduce((sum, q) => sum + quoteTotal(q).total, 0);
        const acceptedQuotes = state.quotes.filter((q) => q.status === 'Accepté');
        const acceptedSum = acceptedQuotes.reduce((sum, q) => sum + quoteTotal(q).total, 0);

        // Hero briefing
        const hero = el('div', 'mlab-hero-card');
        const heroText = el('div');
        heroText.append(
            el('p', 'mlab-eyebrow', 'VUE D’ENSEMBLE · ' + SECTORS[state.brand.sector].label.toUpperCase()),
            el('h2', '', displayBrandName() + ', en un regard.'),
            el('p', '', 'Vos clients, vos devis et votre planning réunis dans une seule application à votre marque. Cliquez dans chaque module : tout se met à jour en direct.'),
        );
        const heroActions = el('div', 'mlab-hero-actions');
        const btnNewQuote = el('button', 'mlab-btn mlab-btn--primary', '+ Préparer un devis');
        btnNewQuote.type = 'button';
        btnNewQuote.addEventListener('click', () => {
            createNewQuote(state.clients[0].id);
            switchView('quotes');
        });
        const btnGoClients = el('button', 'mlab-btn', 'Ouvrir les clients');
        btnGoClients.type = 'button';
        btnGoClients.addEventListener('click', () => switchView('clients'));
        heroActions.append(btnNewQuote, btnGoClients);
        hero.append(heroText, heroActions);
        frag.append(hero);

        // 4 KPIs dynamiques
        const kpis = el('div', 'mlab-kpi-grid');
        [
            ['Clients actifs', String(activeClients), 'sur ' + state.clients.length + ' fiches au répertoire'],
            ['Devis en attente', euros(pendingSum), pendingQuotes.length + ' brouillon' + (pendingQuotes.length > 1 ? 's' : '') + ' à suivre'],
            ['Devis acceptés', euros(acceptedSum), acceptedQuotes.length + ' accord' + (acceptedQuotes.length > 1 ? 's' : '') + ' enregistré' + (acceptedQuotes.length > 1 ? 's' : '')],
            ['Agenda semaine', String(state.events.length), state.events.filter((e) => e.status === 'Confirmé').length + ' créneau(x) confirmé(s)'],
        ].forEach(([label, value, hint]) => {
            const card = el('article', 'mlab-kpi');
            card.append(el('span', '', label), el('strong', '', value), el('small', '', hint));
            kpis.append(card);
        });
        frag.append(kpis);

        // Deux colonnes : À traiter & Journal récent
        const cols = el('div', 'mlab-two-col');

        // Colonne gauche : À traiter
        const todoPanel = el('article', 'mlab-panel');
        const tasks = pendingTasks();
        const todoHead = el('div', 'mlab-panel-head');
        const todoTitleWrap = el('div');
        todoTitleWrap.append(el('h3', '', 'À traiter'), el('small', '', 'Actions prioritaires en attente de votre validation'));
        todoHead.append(todoTitleWrap, el('span', 'mlab-pill mlab-pill--brand', String(tasks.length)));
        todoPanel.append(todoHead);

        const todoList = el('div', 'mlab-list');
        if (tasks.length === 0) {
            todoList.append(el('p', 'mlab-item-row-main', 'Tout est à jour pour cette semaine. Créez un nouveau devis ou un client pour continuer l’essai.'));
        } else {
            tasks.forEach((task) => {
                const row = el('div', 'mlab-item-row');
                const main = el('div', 'mlab-item-row-main');
                main.append(el('strong', '', task.title), el('small', '', task.meta));
                const actionBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', task.cta);
                actionBtn.type = 'button';
                actionBtn.addEventListener('click', task.run);
                row.append(main, actionBtn);
                todoList.append(row);
            });
        }
        todoPanel.append(todoList);

        // Colonne droite : Journal récent
        const logPanel = el('article', 'mlab-panel');
        const logHead = el('div', 'mlab-panel-head');
        const logTitleWrap = el('div');
        logTitleWrap.append(el('h3', '', 'Journal d’activité'), el('small', '', 'Chaque modification est tracée en direct'));
        logHead.append(logTitleWrap, el('span', 'mlab-pill', 'En direct'));
        logPanel.append(logHead);

        const timeline = el('ol', 'mlab-timeline');
        state.journal.slice(0, 6).forEach((entry) => {
            const li = el('li');
            li.append(el('strong', '', entry.title), el('small', '', entry.detail + ' · ' + entry.time));
            timeline.append(li);
        });
        logPanel.append(timeline);

        cols.append(todoPanel, logPanel);
        frag.append(cols);
        return frag;
    }

    /* ======================================================================
       VUE 2 : CLIENTS & FICHE 360 MARTHA
       ====================================================================== */

    function renderClients() {
        const frag = document.createDocumentFragment();
        const grid = el('div', 'mlab-crm-grid');

        // Panneau gauche : répertoire
        const dirPanel = el('article', 'mlab-panel');
        const dirHead = el('div', 'mlab-panel-head');
        const dirTitle = el('div');
        dirTitle.append(el('h3', '', 'Répertoire'), el('small', '', state.clients.length + ' fiches fictives'));
        const addBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', state.addingClient ? 'Fermer' : '+ Nouveau');
        addBtn.type = 'button';
        addBtn.addEventListener('click', () => {
            state.addingClient = !state.addingClient;
            render();
        });
        dirHead.append(dirTitle, addBtn);
        dirPanel.append(dirHead);

        // Création rapide d'un client (sans <form>)
        if (state.addingClient) {
            const box = el('div', 'mlab-inline-form');
            const nameIn = el('input', 'mlab-input');
            nameIn.type = 'text';
            nameIn.maxLength = 60;
            nameIn.placeholder = 'Nom du client ou de la société';
            nameIn.setAttribute('aria-label', 'Nom du nouveau client');
            const cityIn = el('input', 'mlab-input');
            cityIn.type = 'text';
            cityIn.maxLength = 40;
            cityIn.placeholder = 'Ville (ex. : Marseille)';
            cityIn.setAttribute('aria-label', 'Ville');
            const emailIn = el('input', 'mlab-input');
            emailIn.type = 'email';
            emailIn.maxLength = 80;
            emailIn.placeholder = 'contact@exemple.test';
            emailIn.setAttribute('aria-label', 'E-mail');
            const saveBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', 'Créer la fiche');
            saveBtn.type = 'button';
            saveBtn.addEventListener('click', () => {
                const name = nameIn.value.trim();
                if (!name) {
                    nameIn.focus();
                    return;
                }
                const id = 'c' + (state.clientCounter++);
                state.clients.unshift({
                    id,
                    name,
                    kind: 'Entreprise',
                    status: 'Prospect',
                    email: emailIn.value.trim() || 'contact@' + slugOf(name) + '.test',
                    phone: '04 00 00 00 00',
                    city: cityIn.value.trim() || 'France',
                    tags: ['Nouveau'],
                    history: ['Fiche créée dans la démonstration'],
                });
                state.selectedClientId = id;
                state.addingClient = false;
                addJournal('Nouvelle fiche client', name);
                showToast('Fiche « ' + name + ' » ajoutée');
                render();
            });
            box.append(nameIn, cityIn, emailIn, saveBtn);
            dirPanel.append(box);
        }

        // Recherche locale
        const searchBox = el('input', 'mlab-input');
        searchBox.type = 'search';
        searchBox.value = state.clientSearch;
        searchBox.placeholder = 'Filtrer par nom, ville, e-mail…';
        searchBox.setAttribute('aria-label', 'Filtrer les fiches clients');
        searchBox.addEventListener('input', () => {
            state.clientSearch = searchBox.value;
            renderClientList(listEl);
        });
        dirPanel.append(searchBox);

        // Filtres de statut
        const filters = el('div', 'mlab-crm-filters');
        [['all', 'Tous'], ['Client actif', 'Actifs'], ['Prospect', 'Prospects']].forEach(([key, label]) => {
            const chip = el('button', 'mlab-chip', label);
            chip.type = 'button';
            chip.setAttribute('aria-pressed', String(state.clientFilter === key));
            chip.addEventListener('click', () => {
                state.clientFilter = key;
                render();
            });
            filters.append(chip);
        });
        dirPanel.append(filters);

        const listEl = el('div', 'mlab-client-list');
        renderClientList(listEl);
        dirPanel.append(listEl);

        // Panneau droit : Fiche client 360
        const client = clientById(state.selectedClientId);
        const profilePanel = el('article', 'mlab-panel');

        const pHead = el('div', 'mlab-profile-head');
        pHead.append(el('span', 'mlab-avatar', initialsOf(client.name)));
        const pInfo = el('div', 'mlab-item-row-main');
        pInfo.append(el('strong', '', client.name), el('small', '', client.kind + ' · ' + client.city));
        const statusPill = el('span', 'mlab-pill ' + (client.status === 'Client actif' ? 'mlab-pill--success' : 'mlab-pill--warn'), client.status);
        pHead.append(pInfo, statusPill);

        if (client.status !== 'Client actif') {
            const promoteBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', 'Passer en client actif');
            promoteBtn.type = 'button';
            promoteBtn.addEventListener('click', () => {
                client.status = 'Client actif';
                client.history.unshift('Statut passé en « Client actif »');
                addJournal('Statut client mis à jour', client.name + ' → Client actif');
                showToast(client.name + ' passé en client actif');
                render();
            });
            pHead.append(promoteBtn);
        }
        profilePanel.append(pHead);

        // Onglets de la fiche 360
        const linkedQuotes = state.quotes.filter((q) => q.clientId === client.id);
        const tabs = el('div', 'mlab-tabs');
        tabs.setAttribute('role', 'tablist');
        [
            ['overview', 'Vue d’ensemble'],
            ['quotes', 'Devis (' + linkedQuotes.length + ')'],
            ['history', 'Historique (' + client.history.length + ')'],
        ].forEach(([tabKey, tabLabel]) => {
            const tb = el('button', 'mlab-tab' + (state.clientTab === tabKey ? ' is-active' : ''), tabLabel);
            tb.type = 'button';
            tb.setAttribute('role', 'tab');
            tb.setAttribute('aria-selected', String(state.clientTab === tabKey));
            tb.addEventListener('click', () => {
                state.clientTab = tabKey;
                render();
            });
            tabs.append(tb);
        });
        profilePanel.append(tabs);

        if (state.clientTab === 'overview') {
            const fields = el('div', 'mlab-fields-grid');
            [
                ['E-mail', 'email', client.email],
                ['Téléphone', 'phone', client.phone],
                ['Ville', 'city', client.city],
                ['Type', 'kind', client.kind],
            ].forEach(([labelText, prop, val]) => {
                const wrap = el('label', 'mlab-field', labelText);
                const inp = el('input', 'mlab-input');
                inp.type = 'text';
                inp.value = val;
                inp.addEventListener('change', () => {
                    const cleaned = inp.value.trim();
                    if (cleaned && cleaned !== client[prop]) {
                        client[prop] = cleaned;
                        client.history.unshift(labelText + ' mis à jour : ' + cleaned);
                        addJournal('Fiche modifiée : ' + client.name, labelText + ' mis à jour');
                        showToast(labelText + ' enregistré');
                        render();
                    }
                });
                wrap.append(inp);
                fields.append(wrap);
            });
            profilePanel.append(fields);

            // Étiquettes
            const tagsWrap = el('div', 'mlab-field', 'Étiquettes');
            const tagsList = el('div', 'mlab-tags');
            client.tags.forEach((tag) => tagsList.append(el('span', 'mlab-tag', tag)));
            const tagRow = el('div', 'mlab-inline-row');
            const tagIn = el('input', 'mlab-input');
            tagIn.type = 'text';
            tagIn.maxLength = 22;
            tagIn.placeholder = 'Ajouter une étiquette…';
            tagIn.setAttribute('aria-label', 'Nouvelle étiquette');
            const tagBtn = el('button', 'mlab-btn mlab-btn--sm', 'Ajouter');
            tagBtn.type = 'button';
            tagBtn.addEventListener('click', () => {
                const next = core.cleanTag(tagIn.value);
                if (!next || client.tags.includes(next) || client.tags.length >= 6) {
                    return;
                }
                client.tags.push(next);
                client.history.unshift('Étiquette « ' + next + ' » ajoutée');
                addJournal('Étiquette ajoutée', client.name + ' · ' + next);
                showToast('Étiquette « ' + next + ' » ajoutée');
                render();
            });
            tagRow.append(tagIn, tagBtn);
            tagsWrap.append(tagsList, tagRow);
            profilePanel.append(tagsWrap);

            // Action rapide reliée au module Devis
            const quickBar = el('div', 'mlab-hero-actions');
            const makeQuoteBtn = el('button', 'mlab-btn mlab-btn--primary', '+ Préparer un devis pour ce client');
            makeQuoteBtn.type = 'button';
            makeQuoteBtn.addEventListener('click', () => {
                createNewQuote(client.id);
                switchView('quotes');
            });
            quickBar.append(makeQuoteBtn);
            profilePanel.append(quickBar);
        } else if (state.clientTab === 'quotes') {
            const qList = el('div', 'mlab-list');
            if (linkedQuotes.length === 0) {
                qList.append(el('p', 'mlab-item-row-main', 'Aucun devis encore préparé pour ce client.'));
            } else {
                linkedQuotes.forEach((q) => {
                    const row = el('div', 'mlab-item-row');
                    const main = el('div', 'mlab-item-row-main');
                    main.append(el('strong', '', q.ref + ' · ' + q.title), el('small', '', euros(quoteTotal(q).total) + ' · ' + q.status));
                    const openBtn = el('button', 'mlab-btn mlab-btn--sm', 'Ouvrir');
                    openBtn.type = 'button';
                    openBtn.addEventListener('click', () => {
                        state.selectedQuoteId = q.id;
                        switchView('quotes');
                    });
                    row.append(main, openBtn);
                    qList.append(row);
                });
            }
            profilePanel.append(qList);
        } else {
            const hist = el('ol', 'mlab-timeline');
            client.history.forEach((entry) => {
                const li = el('li');
                li.append(el('strong', '', entry));
                hist.append(li);
            });
            profilePanel.append(hist);
        }

        grid.append(dirPanel, profilePanel);
        frag.append(grid);
        return frag;
    }

    function renderClientList(container) {
        container.replaceChildren();
        const needle = state.clientSearch.trim().toLowerCase();
        const filtered = state.clients.filter((c) => {
            if (state.clientFilter !== 'all' && c.status !== state.clientFilter) {
                return false;
            }
            if (!needle) {
                return true;
            }
            return [c.name, c.city, c.email, c.phone].join(' ').toLowerCase().includes(needle);
        });
        if (!filtered.length) {
            container.append(el('p', 'mlab-item-row-main', 'Aucune fiche correspondante.'));
            return;
        }
        filtered.forEach((c) => {
            const card = el('button', 'mlab-client-card' + (c.id === state.selectedClientId ? ' is-selected' : ''));
            card.type = 'button';
            card.append(el('span', 'mlab-avatar', initialsOf(c.name)));
            const info = el('span', 'mlab-client-card-info');
            info.append(el('strong', '', c.name), el('small', '', c.status + ' · ' + c.city));
            card.append(info);
            card.addEventListener('click', () => {
                state.selectedClientId = c.id;
                state.clientTab = 'overview';
                render();
            });
            container.append(card);
        });
    }

    /* ======================================================================
       VUE 3 : DEVIS MARTHA (Éditeur + Document en direct aux couleurs & logo)
       ====================================================================== */

    function createNewQuote(clientId) {
        const ref = 'D-2026-0' + (state.quoteCounter++);
        const id = 'q' + state.quoteCounter;
        const firstCatalog = state.catalog[0];
        const nextQuote = {
            id,
            ref,
            clientId: clientId || state.clients[0].id,
            title: 'Nouvelle proposition commerciale',
            status: 'Brouillon',
            discount: 0,
            vatMode: 'standard',
            lines: [{ label: firstCatalog.label, quantity: 2, unit_price: firstCatalog.unit_price }],
        };
        state.quotes.unshift(nextQuote);
        state.selectedQuoteId = id;
        addJournal('Brouillon ' + ref + ' créé', clientNameById(nextQuote.clientId));
        showToast('Brouillon ' + ref + ' créé');
    }

    function renderQuotes() {
        const frag = document.createDocumentFragment();
        const quote = quoteById(state.selectedQuoteId);
        const calc = quoteTotal(quote);

        // Barre de sélection des devis
        const bar = el('div', 'mlab-quote-bar');
        state.quotes.forEach((q) => {
            const btn = el('button', 'mlab-chip', q.ref + ' · ' + clientNameById(q.clientId));
            btn.type = 'button';
            btn.setAttribute('aria-pressed', String(q.id === quote.id));
            btn.addEventListener('click', () => {
                state.selectedQuoteId = q.id;
                render();
            });
            bar.append(btn);
        });
        const newBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', '+ Nouveau devis');
        newBtn.type = 'button';
        newBtn.addEventListener('click', () => {
            createNewQuote(state.selectedClientId);
            render();
        });
        bar.append(newBtn);
        frag.append(bar);

        const split = el('div', 'mlab-quote-split');

        // Panneau gauche : Éditeur
        const editor = el('article', 'mlab-panel');
        const edHead = el('div', 'mlab-panel-head');
        const edTitle = el('div');
        edTitle.append(el('h3', '', 'Éditeur · ' + quote.ref), el('small', '', 'Tout se recalcule instantanément'));
        const pillClass = quote.status === 'Accepté' ? 'mlab-pill--success' : (quote.status === 'Brouillon chiffré' ? 'mlab-pill--brand' : 'mlab-pill--warn');
        edHead.append(edTitle, el('span', 'mlab-pill ' + pillClass, quote.status));
        editor.append(edHead);

        // Sélection client + objet
        const metaGrid = el('div', 'mlab-fields-grid');
        const clientWrap = el('label', 'mlab-field', 'Client');
        const clientSelect = el('select', 'mlab-select');
        state.clients.forEach((c) => {
            const opt = el('option', '', c.name);
            opt.value = c.id;
            opt.selected = c.id === quote.clientId;
            clientSelect.append(opt);
        });
        clientSelect.addEventListener('change', () => {
            quote.clientId = clientSelect.value;
            render();
        });
        clientWrap.append(clientSelect);

        const titleWrap = el('label', 'mlab-field', 'Objet du devis');
        const titleInput = el('input', 'mlab-input');
        titleInput.type = 'text';
        titleInput.maxLength = 70;
        titleInput.value = quote.title;
        titleInput.addEventListener('input', () => {
            quote.title = titleInput.value || 'Proposition commerciale';
            updateQuotePreviewOnly(previewWrap, quote);
        });
        titleWrap.append(titleInput);
        metaGrid.append(clientWrap, titleWrap);
        editor.append(metaGrid);

        // Catalogue rapide en 1 clic
        const catField = el('div', 'mlab-field', 'Ajouter une ligne du catalogue');
        const catChips = el('div', 'mlab-catalog-chips');
        state.catalog.forEach((item) => {
            const chip = el('button', 'mlab-chip', '+ ' + item.label + ' (' + euros(item.unit_price) + ')');
            chip.type = 'button';
            chip.addEventListener('click', () => {
                quote.lines.push({ label: item.label, quantity: 1, unit_price: item.unit_price });
                showToast('Ligne ajoutée au devis');
                render();
            });
            catChips.append(chip);
        });
        catField.append(catChips);
        editor.append(catField);

        // Lignes du devis avec steppers
        const linesList = el('div', 'mlab-quote-lines-list');
        quote.lines.forEach((line, idx) => {
            const row = el('div', 'mlab-quote-line-row');
            const labelIn = el('input', 'mlab-input');
            labelIn.type = 'text';
            labelIn.value = line.label;
            labelIn.maxLength = 60;
            labelIn.setAttribute('aria-label', 'Désignation de la ligne');
            labelIn.addEventListener('input', () => {
                line.label = labelIn.value;
                updateQuotePreviewOnly(previewWrap, quote);
            });

            const stepper = el('div', 'mlab-stepper');
            const minus = el('button', '', '−');
            minus.type = 'button';
            minus.setAttribute('aria-label', 'Diminuer la quantité');
            minus.addEventListener('click', () => {
                line.quantity = Math.max(1, line.quantity - 1);
                render();
            });
            const qtyVal = el('span', '', String(line.quantity));
            const plus = el('button', '', '+');
            plus.type = 'button';
            plus.setAttribute('aria-label', 'Augmenter la quantité');
            plus.addEventListener('click', () => {
                line.quantity = Math.min(999, line.quantity + 1);
                render();
            });
            stepper.append(minus, qtyVal, plus);

            const priceIn = el('input', 'mlab-input');
            priceIn.type = 'number';
            priceIn.min = '0';
            priceIn.step = '1';
            priceIn.value = String(line.unit_price);
            priceIn.setAttribute('aria-label', 'Prix unitaire HT');
            priceIn.addEventListener('input', () => {
                line.unit_price = Math.max(0, Number(priceIn.value) || 0);
                updateQuotePreviewOnly(previewWrap, quote);
            });

            const rm = el('button', 'mlab-icon-rm', '×');
            rm.type = 'button';
            rm.disabled = quote.lines.length <= 1;
            rm.setAttribute('aria-label', 'Retirer la ligne');
            rm.addEventListener('click', () => {
                if (quote.lines.length > 1) {
                    quote.lines.splice(idx, 1);
                    render();
                }
            });

            row.append(labelIn, stepper, priceIn, rm);
            linesList.append(row);
        });
        editor.append(linesList);

        // Remise + TVA
        const optsGrid = el('div', 'mlab-fields-grid');
        const discWrap = el('label', 'mlab-field', 'Remise commerciale (' + quote.discount + ' %)');
        const discRange = document.createElement('input');
        discRange.type = 'range';
        discRange.min = '0';
        discRange.max = '30';
        discRange.step = '1';
        discRange.value = String(quote.discount);
        discRange.addEventListener('input', () => {
            quote.discount = Number(discRange.value) || 0;
            discWrap.firstChild.textContent = 'Remise commerciale (' + quote.discount + ' %)';
            updateQuotePreviewOnly(previewWrap, quote);
        });
        discWrap.append(discRange);

        const vatWrap = el('div', 'mlab-field', 'Régime de TVA');
        const vatSeg = el('div', 'lab-gen-segmented');
        [['standard', 'TVA 20 %'], ['franchise', 'Franchise']].forEach(([mode, label]) => {
            const b = el('button', '', label);
            b.type = 'button';
            b.setAttribute('aria-pressed', String(quote.vatMode === mode));
            b.addEventListener('click', () => {
                quote.vatMode = mode;
                render();
            });
            vatSeg.append(b);
        });
        vatWrap.append(vatSeg);
        optsGrid.append(discWrap, vatWrap);
        editor.append(optsGrid);

        // Boutons de cycle de vie du devis
        const actions = el('div', 'mlab-hero-actions');
        if (quote.status === 'Brouillon') {
            const markBtn = el('button', 'mlab-btn mlab-btn--primary', 'Marquer comme chiffré');
            markBtn.type = 'button';
            markBtn.addEventListener('click', () => {
                quote.status = 'Brouillon chiffré';
                addJournal('Devis ' + quote.ref + ' chiffré', clientNameById(quote.clientId) + ' · ' + euros(calc.total));
                showToast('Devis marqué comme chiffré');
                render();
            });
            actions.append(markBtn);
        } else if (quote.status === 'Brouillon chiffré') {
            const acceptBtn = el('button', 'mlab-btn mlab-btn--primary', 'Simuler l’acceptation client');
            acceptBtn.type = 'button';
            acceptBtn.addEventListener('click', () => {
                quote.status = 'Accepté';
                const c = clientById(quote.clientId);
                if (c) {
                    c.status = 'Client actif';
                    c.history.unshift('Devis ' + quote.ref + ' accepté (' + euros(quoteTotal(quote).total) + ')');
                }
                addJournal('Devis ' + quote.ref + ' accepté', clientNameById(quote.clientId) + ' · ' + euros(quoteTotal(quote).total));
                showToast('Acceptation enregistrée · tableau de bord mis à jour');
                render();
            });
            actions.append(acceptBtn);
        }
        const printBtn = el('button', 'mlab-btn', 'Imprimer / PDF');
        printBtn.type = 'button';
        printBtn.addEventListener('click', () => {
            document.body.classList.add('mlab-printing-quote');
            window.print();
            setTimeout(() => document.body.classList.remove('mlab-printing-quote'), 400);
        });
        actions.append(printBtn);
        editor.append(actions);

        // Panneau droit : Aperçu document devis blanc
        const previewWrap = el('div');
        updateQuotePreviewOnly(previewWrap, quote);

        split.append(editor, previewWrap);
        frag.append(split);
        return frag;
    }

    function updateQuotePreviewOnly(container, quote) {
        container.replaceChildren();
        const calc = quoteTotal(quote);
        const client = clientById(quote.clientId);
        const doc = el('article', 'mlab-quote-doc');
        doc.append(el('p', 'mlab-quote-doc-demo', 'Démonstration · données fictives · aucun envoi'));

        const head = el('div', 'mlab-quote-doc-head');
        const brandSide = el('div', 'mlab-quote-doc-brand');
        const docLogo = el('span', 'mlab-quote-doc-logo');
        if (state.brand.logoDataUrl) {
            docLogo.classList.add('has-image');
            const img = document.createElement('img');
            img.src = state.brand.logoDataUrl;
            img.alt = '';
            docLogo.append(img);
        } else {
            docLogo.textContent = initialsOf(displayBrandName()).slice(0, 1);
        }
        const brandText = el('div');
        brandText.append(el('strong', '', displayBrandName()), document.createElement('br'), el('small', '', 'Devis n° ' + quote.ref));
        brandSide.append(docLogo, brandText);

        const clientSide = el('div');
        clientSide.style.textAlign = 'right';
        clientSide.append(el('small', '', 'Destinataire'), document.createElement('br'), el('strong', '', client.name), document.createElement('br'), el('small', '', client.city + ' · Valable 30 jours'));
        head.append(brandSide, clientSide);
        doc.append(head);

        const subject = el('p');
        subject.style.margin = '0';
        subject.append(el('strong', '', quote.title));
        doc.append(subject);

        const table = el('table', 'mlab-quote-doc-table');
        const thead = document.createElement('thead');
        const htr = document.createElement('tr');
        ['Désignation', 'Qté', 'PU HT', 'Total HT'].forEach((h) => htr.append(el('th', '', h)));
        thead.append(htr);
        const tbody = document.createElement('tbody');
        calc.lines.forEach((l) => {
            const tr = document.createElement('tr');
            tr.append(el('td', '', l.label), el('td', '', String(l.quantity)), el('td', '', euros(l.unit)), el('td', '', euros(l.total)));
            tbody.append(tr);
        });
        table.append(thead, tbody);
        doc.append(table);

        const totals = el('dl', 'mlab-quote-doc-totals');
        const addTot = (label, val, grand) => {
            const row = el('div', grand ? 'is-grand' : '');
            row.append(el('dt', '', label), el('dd', '', val));
            totals.append(row);
        };
        addTot('Sous-total HT', euros(calc.subtotal), false);
        if (calc.discount > 0) {
            addTot('Remise (' + calc.discountPercent + ' %)', '− ' + euros(calc.discount), false);
        }
        addTot(calc.vatRate > 0 ? 'TVA (20 %)' : 'TVA non applicable (franchise)', euros(calc.vat), false);
        addTot(calc.vatRate > 0 ? 'Total TTC' : 'Total net', euros(calc.total), true);
        doc.append(totals);

        const sched = el('div', 'mlab-quote-schedule');
        sched.append(el('strong', '', 'Échéancier indicatif (30 / 40 / 30)'));
        const ol = document.createElement('ol');
        ['à la commande', 'en cours de réalisation', 'à la réception'].forEach((lbl, idx) => {
            const part = calc.installments[idx];
            ol.append(el('li', '', part.percent + ' % ' + lbl + ' : ' + euros(part.amount)));
        });
        sched.append(ol);
        doc.append(sched);

        container.append(doc);
    }

    /* ======================================================================
       VUE 4 : CALENDRIER & PLANNING MARTHA (calendar-v2)
       ====================================================================== */

    function renderCalendar() {
        const frag = document.createDocumentFragment();
        const toolbar = el('div', 'mlab-cal-toolbar');

        const left = el('div', 'mlab-crm-filters');
        [['week', 'Semaine'], ['month', 'Mois'], ['day', 'Jour']].forEach(([v, label]) => {
            const btn = el('button', 'mlab-chip', label);
            btn.type = 'button';
            btn.setAttribute('aria-pressed', String(state.calendarView === v));
            btn.addEventListener('click', () => {
                state.calendarView = v;
                render();
            });
            left.append(btn);
        });

        const right = el('div', 'mlab-hero-actions');
        const typeSelect = el('select', 'mlab-select');
        typeSelect.style.width = 'auto';
        typeSelect.setAttribute('aria-label', 'Filtrer les événements par type');
        [['all', 'Tous les types'], ['Intervention', 'Interventions'], ['Rendez-vous', 'Rendez-vous'], ['Relance', 'Relances']].forEach(([val, lbl]) => {
            const opt = el('option', '', lbl);
            opt.value = val;
            opt.selected = state.calendarTypeFilter === val;
            typeSelect.append(opt);
        });
        typeSelect.addEventListener('change', () => {
            state.calendarTypeFilter = typeSelect.value;
            render();
        });

        const addEvBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', state.addingEvent ? 'Fermer' : '+ Nouvel événement');
        addEvBtn.type = 'button';
        addEvBtn.addEventListener('click', () => {
            state.addingEvent = !state.addingEvent;
            render();
        });
        right.append(typeSelect, addEvBtn);
        toolbar.append(left, right);
        frag.append(toolbar);

        // Création rapide d'un événement local (sans <form>)
        if (state.addingEvent) {
            const formPanel = el('article', 'mlab-panel');
            const fGrid = el('div', 'mlab-fields-grid');

            const titleW = el('label', 'mlab-field', 'Objet de l’événement');
            const titleIn = el('input', 'mlab-input');
            titleIn.type = 'text';
            titleIn.maxLength = 60;
            titleIn.placeholder = 'Ex. : Visite technique ou point client';
            titleW.append(titleIn);

            const dayW = el('label', 'mlab-field', 'Jour');
            const daySel = el('select', 'mlab-select');
            WEEK_DAYS.forEach((d, idx) => {
                const o = el('option', '', d.full);
                o.value = String(idx);
                o.selected = idx === state.selectedDayIndex;
                daySel.append(o);
            });
            dayW.append(daySel);

            const timeW = el('label', 'mlab-field', 'Horaire');
            const timeSel = el('select', 'mlab-select');
            ['08:30', '09:30', '10:30', '11:00', '14:00', '15:30', '16:30'].forEach((t) => {
                const o = el('option', '', t);
                o.value = t;
                timeSel.append(o);
            });
            timeW.append(timeSel);

            const clientW = el('label', 'mlab-field', 'Client associé');
            const clientSel = el('select', 'mlab-select');
            state.clients.forEach((c) => {
                const o = el('option', '', c.name);
                o.value = c.name;
                clientSel.append(o);
            });
            clientW.append(clientSel);

            fGrid.append(titleW, dayW, timeW, clientW);
            const saveEv = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', 'Ajouter à l’agenda');
            saveEv.type = 'button';
            saveEv.style.justifySelf = 'start';
            saveEv.addEventListener('click', () => {
                const title = titleIn.value.trim();
                if (!title) {
                    titleIn.focus();
                    return;
                }
                const dayIndex = Number(daySel.value) || 0;
                state.events.push({
                    id: 'e' + (state.eventCounter++),
                    dayIndex,
                    time: timeSel.value,
                    title,
                    client: clientSel.value,
                    team: 'Équipe A',
                    type: 'Rendez-vous',
                    status: 'À confirmer',
                });
                state.selectedDayIndex = dayIndex;
                state.addingEvent = false;
                addJournal('Événement planifié', title + ' · ' + WEEK_DAYS[dayIndex].full + ' à ' + timeSel.value);
                showToast('Événement ajouté au calendrier');
                render();
            });
            formPanel.append(fGrid, saveEv);
            frag.append(formPanel);
        }

        const visibleEvents = state.events.filter((ev) => state.calendarTypeFilter === 'all' || ev.type === state.calendarTypeFilter);

        // Grille Semaine / Mois / Jour
        const gridClass = state.calendarView === 'month' ? 'mlab-cal-grid mlab-cal-grid--month' : (state.calendarView === 'day' ? 'mlab-cal-grid mlab-cal-grid--day' : 'mlab-cal-grid');
        const grid = el('div', gridClass);

        if (state.calendarView === 'month') {
            MONTH_DAYS.forEach((num, idx) => {
                const mappedDay = (idx >= 1 && idx <= 5) ? idx - 1 : -1;
                const cell = el('button', 'mlab-cal-day' + (mappedDay === state.selectedDayIndex ? ' is-selected' : '') + (idx === 1 ? ' is-today' : ''));
                cell.type = 'button';
                const head = el('div', 'mlab-cal-day-head');
                head.append(el('span', 'mlab-cal-day-num', num));
                cell.append(head);
                if (mappedDay >= 0) {
                    visibleEvents.filter((e) => e.dayIndex === mappedDay).forEach((ev) => {
                        const chip = el('div', 'mlab-cal-event-chip');
                        chip.append(el('strong', '', ev.time + ' · ' + ev.title));
                        cell.append(chip);
                    });
                    cell.addEventListener('click', () => {
                        state.selectedDayIndex = mappedDay;
                        render();
                    });
                }
                grid.append(cell);
            });
        } else {
            const daysToRender = state.calendarView === 'day' ? [state.selectedDayIndex] : [0, 1, 2, 3, 4];
            daysToRender.forEach((dayIdx) => {
                const info = WEEK_DAYS[dayIdx];
                const cell = el('button', 'mlab-cal-day' + (dayIdx === state.selectedDayIndex ? ' is-selected' : '') + (dayIdx === 0 ? ' is-today' : ''));
                cell.type = 'button';
                const head = el('div', 'mlab-cal-day-head');
                head.append(el('span', '', info.short), el('span', 'mlab-cal-day-num', info.num));
                cell.append(head);
                visibleEvents.filter((e) => e.dayIndex === dayIdx).forEach((ev) => {
                    const chip = el('div', 'mlab-cal-event-chip');
                    chip.append(el('strong', '', ev.time + ' · ' + ev.title), el('small', '', ev.client));
                    cell.append(chip);
                });
                cell.addEventListener('click', () => {
                    state.selectedDayIndex = dayIdx;
                    render();
                });
                grid.append(cell);
            });
        }
        frag.append(grid);

        // Panneau « Jour sélectionné » (repris de calendar-v2.css / ensureCalendarSurface)
        const dayPanel = el('article', 'mlab-panel');
        const dayInfo = WEEK_DAYS[state.selectedDayIndex];
        const dayEvents = visibleEvents.filter((e) => e.dayIndex === state.selectedDayIndex);
        const dHead = el('div', 'mlab-panel-head');
        const dTitle = el('div');
        dTitle.append(el('h3', '', 'Jour sélectionné · ' + dayInfo.full), el('small', '', dayEvents.length + ' élément' + (dayEvents.length > 1 ? 's' : '') + ' prévu' + (dayEvents.length > 1 ? 's' : '')));
        dHead.append(dTitle, el('span', 'mlab-pill', 'Agenda interne'));
        dayPanel.append(dHead);

        const dList = el('div', 'mlab-list');
        if (!dayEvents.length) {
            dList.append(el('p', 'mlab-item-row-main', 'Aucun rendez-vous sur cette journée. Cliquez sur « + Nouvel événement » pour en ajouter un.'));
        } else {
            dayEvents.forEach((ev) => {
                const row = el('div', 'mlab-item-row');
                const main = el('div', 'mlab-item-row-main');
                main.append(el('strong', '', ev.time + ' · ' + ev.title), el('small', '', ev.client + ' · ' + ev.team + ' · ' + ev.type));
                const rightWrap = el('div', 'mlab-hero-actions');
                const pill = el('span', 'mlab-pill ' + (ev.status === 'Confirmé' || ev.status === 'Terminé' ? 'mlab-pill--success' : 'mlab-pill--warn'), ev.status);
                rightWrap.append(pill);
                if (ev.status !== 'Confirmé' && ev.status !== 'Terminé') {
                    const confBtn = el('button', 'mlab-btn mlab-btn--primary mlab-btn--sm', 'Confirmer');
                    confBtn.type = 'button';
                    confBtn.addEventListener('click', () => {
                        ev.status = 'Confirmé';
                        addJournal('Créneau confirmé', ev.title + ' · ' + dayInfo.full);
                        showToast('Événement confirmé');
                        render();
                    });
                    rightWrap.append(confBtn);
                }
                row.append(main, rightWrap);
                dList.append(row);
            });
        }
        dayPanel.append(dList);
        frag.append(dayPanel);
        return frag;
    }

    /* ======================================================================
       RECHERCHE RAPIDE GLOBALE (⌘ K)
       ====================================================================== */

    function renderQuickSearch(query) {
        if (!searchResults) {
            return;
        }
        const q = String(query || '').trim().toLowerCase();
        searchResults.replaceChildren();
        if (!q) {
            searchResults.hidden = true;
            return;
        }
        const hits = [];
        state.clients.forEach((c) => {
            if ((c.name + ' ' + c.city + ' ' + c.email).toLowerCase().includes(q)) {
                hits.push({ label: c.name, kind: 'Client · ' + c.status, open: () => { state.selectedClientId = c.id; switchView('clients'); } });
            }
        });
        state.quotes.forEach((qt) => {
            if ((qt.ref + ' ' + qt.title + ' ' + clientNameById(qt.clientId)).toLowerCase().includes(q)) {
                hits.push({ label: qt.ref + ' · ' + qt.title, kind: 'Devis · ' + qt.status, open: () => { state.selectedQuoteId = qt.id; switchView('quotes'); } });
            }
        });
        state.events.forEach((ev) => {
            if ((ev.title + ' ' + ev.client).toLowerCase().includes(q)) {
                hits.push({ label: ev.title, kind: 'Agenda · ' + WEEK_DAYS[ev.dayIndex].short, open: () => { state.selectedDayIndex = ev.dayIndex; switchView('calendar'); } });
            }
        });
        if (!hits.length) {
            searchResults.append(el('div', 'mlab-search-item', 'Aucun résultat dans la démonstration.'));
        } else {
            hits.slice(0, 6).forEach((hit) => {
                const btn = el('button', 'mlab-search-item');
                btn.type = 'button';
                btn.append(el('span', '', hit.label), el('small', '', hit.kind));
                btn.addEventListener('click', () => {
                    searchInput.value = '';
                    searchResults.hidden = true;
                    hit.open();
                });
                searchResults.append(btn);
            });
        }
        searchResults.hidden = false;
    }

    /* ======================================================================
       RENDU PRINCIPAL & API PUBLIQUE POUR lab-generator.js
       ====================================================================== */

    function switchView(viewKey) {
        state.activeView = viewKey;
        render();
    }

    function render() {
        renderBrandChrome();
        updateNavBadges();
        viewContainer.replaceChildren();
        if (state.activeView === 'clients') {
            viewContainer.append(renderClients());
        } else if (state.activeView === 'quotes') {
            viewContainer.append(renderQuotes());
        } else if (state.activeView === 'calendar') {
            viewContainer.append(renderCalendar());
        } else {
            viewContainer.append(renderDashboard());
        }
    }

    navButtons.forEach((btn) => {
        btn.addEventListener('click', () => switchView(btn.getAttribute('data-mlab-nav')));
    });
    mobileTabButtons.forEach((btn) => {
        btn.addEventListener('click', () => switchView(btn.getAttribute('data-mlab-mobile-nav')));
    });
    viewportButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.viewport = btn.getAttribute('data-studio-viewport') === 'mobile' ? 'mobile' : 'desktop';
            viewportButtons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
            renderBrandChrome();
        });
    });
    if (resetDemoBtn) {
        resetDemoBtn.addEventListener('click', () => {
            loadSectorData(state.brand.sector);
            state.activeView = 'dashboard';
            showToast('Données fictives réinitialisées');
            render();
        });
    }
    if (quickNewBtn) {
        quickNewBtn.addEventListener('click', () => {
            createNewQuote(state.clients[0].id);
            switchView('quotes');
        });
    }
    if (searchInput) {
        searchInput.addEventListener('input', () => renderQuickSearch(searchInput.value));
        document.addEventListener('click', (event) => {
            if (!event.target.closest('.mlab-search-wrap')) {
                searchResults.hidden = true;
            }
        });
    }

    loadSectorData('services');
    render();

    window.EmetMarthaStudio = {
        setBrand(next) {
            const sectorChanged = next.sector && SECTORS[next.sector] && next.sector !== state.brand.sector;
            Object.assign(state.brand, next);
            if (sectorChanged) {
                loadSectorData(next.sector);
            }
            render();
        },
        resetDemo() {
            loadSectorData(state.brand.sector);
            state.activeView = 'dashboard';
            render();
        },
    };
}());
