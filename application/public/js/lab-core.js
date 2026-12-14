/*
 * ÉMET Lab : logique pure des démonstrations (sans accès à la page).
 * Toutes les données utilisées par le Lab sont fictives.
 * Ce fichier est chargé tel quel dans le navigateur (window.EmetLabCore)
 * et testé avec Node (tests/js/lab-core.test.mjs).
 */
(function (root, factory) {
    const api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api;
    } else {
        root.EmetLabCore = api;
    }
}(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    const toCents = (value) => Math.round(Number(value || 0) * 100);
    const fromCents = (cents) => cents / 100;
    const clampNumber = (value, min, max) => {
        const number = Number(value);
        if (!Number.isFinite(number)) {
            return min;
        }
        return Math.min(max, Math.max(min, number));
    };

    function formatEuros(amount) {
        const cents = toCents(amount);
        const hasCents = cents % 100 !== 0;
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: hasCents ? 2 : 0,
            maximumFractionDigits: 2,
        }).format(fromCents(cents)).replace(/ | /g, ' ') + ' €';
    }

    /* ---------- Démonstration 1 : une demande qui arrive avec son prix ---------- */

    function computeRequestPrice(service, input) {
        if (!service) {
            return { lines: [], totalCents: 0, total: 0 };
        }
        const quantity = clampNumber(input.quantity, service.min_quantity || 1, service.max_quantity || 1000);
        const distance = clampNumber(input.distance_km, 0, 500);
        const lines = [];

        lines.push({ label: 'Forfait de déplacement et de préparation', cents: toCents(service.base_price) });
        lines.push({
            label: service.unit_label_plural + ' : ' + quantity + ' × ' + formatEuros(service.unit_price),
            cents: Math.round(toCents(service.unit_price) * quantity),
        });

        const billableKm = Math.max(0, distance - (service.included_km || 0));
        if (billableKm > 0) {
            lines.push({
                label: 'Distance au-delà de ' + service.included_km + ' km : ' + billableKm + ' km × ' + formatEuros(service.price_per_km),
                cents: Math.round(toCents(service.price_per_km) * billableKm),
            });
        }

        let subtotal = lines.reduce((sum, line) => sum + line.cents, 0);
        if (input.urgent) {
            const surcharge = Math.round(subtotal * (service.urgent_percent || 0) / 100);
            lines.push({ label: 'Intervention sous 48 h (+' + service.urgent_percent + ' %)', cents: surcharge });
            subtotal += surcharge;
        }

        return {
            lines: lines.map((line) => ({ ...line, amount: fromCents(line.cents) })),
            totalCents: subtotal,
            total: fromCents(subtotal),
            quantity,
            distance,
        };
    }

    const REQUEST_STEPS = ['Reçue', 'Planifiée', 'En cours', 'Terminée'];

    function nextRequestStep(currentIndex) {
        return Math.min(REQUEST_STEPS.length - 1, Math.max(0, Number(currentIndex) || 0) + 1);
    }

    /* ---------- Démonstration 2 : le devis ---------- */

    function computeQuote(lines, options) {
        const settings = options || {};
        const cleanLines = (lines || []).map((line) => {
            const quantity = clampNumber(line.quantity, 0, 100000);
            const unitCents = toCents(clampNumber(line.unit_price, 0, 1000000));
            return {
                label: String(line.label || '').trim() || 'Ligne sans libellé',
                quantity,
                unitCents,
                totalCents: Math.round(unitCents * quantity),
            };
        });
        const subtotalCents = cleanLines.reduce((sum, line) => sum + line.totalCents, 0);
        const discountPercent = clampNumber(settings.discount_percent, 0, 100);
        const discountCents = Math.round(subtotalCents * discountPercent / 100);
        const netCents = subtotalCents - discountCents;
        const vatRate = settings.vat_mode === 'standard' ? 20 : 0;
        const vatCents = Math.round(netCents * vatRate / 100);
        const totalCents = netCents + vatCents;

        return {
            lines: cleanLines.map((line) => ({ ...line, unit: fromCents(line.unitCents), total: fromCents(line.totalCents) })),
            subtotal: fromCents(subtotalCents),
            discountPercent,
            discount: fromCents(discountCents),
            net: fromCents(netCents),
            vatRate,
            vat: fromCents(vatCents),
            total: fromCents(totalCents),
            totalCents,
            installments: splitInstallments(totalCents, settings.installments || [30, 40, 30]),
        };
    }

    /* Échéancier : chaque échéance est arrondie au centime, la dernière absorbe l'écart. */
    function splitInstallments(totalCents, percents) {
        const parts = [];
        let allocated = 0;
        percents.forEach((percent, index) => {
            const isLast = index === percents.length - 1;
            const cents = isLast ? totalCents - allocated : Math.round(totalCents * percent / 100);
            allocated += cents;
            parts.push({ percent, cents, amount: fromCents(cents) });
        });
        return parts;
    }

    /* ---------- Démonstration 3 : le planning des interventions ---------- */

    function dayLoad(assignments, missions, teamId, day) {
        return assignments
            .filter((assignment) => assignment.team === teamId && assignment.day === day)
            .reduce((sum, assignment) => {
                const mission = missions.find((item) => item.id === assignment.mission);
                return sum + (mission ? mission.hours : 0);
            }, 0);
    }

    function canAssign(state, missionId, teamId, day) {
        const mission = state.missions.find((item) => item.id === missionId);
        const team = state.teams.find((item) => item.id === teamId);
        if (!mission || !team) {
            return { ok: false, reason: 'Mission ou équipe inconnue.' };
        }
        if (!state.days.includes(day)) {
            return { ok: false, reason: 'Jour inconnu.' };
        }
        if (mission.skill && !team.skills.includes(mission.skill)) {
            return { ok: false, reason: team.name + ' n’a pas la compétence « ' + mission.skill_label + ' ».' };
        }
        const others = state.assignments.filter((assignment) => assignment.mission !== missionId);
        const load = dayLoad(others, state.missions, teamId, day);
        if (load + mission.hours > team.capacity_hours) {
            return {
                ok: false,
                reason: team.name + ' est déjà occupée ' + load + ' h ce jour-là : ' + mission.hours + ' h de plus dépasseraient ' + team.capacity_hours + ' h.',
            };
        }
        return { ok: true, reason: '' };
    }

    function assignMission(state, missionId, teamId, day) {
        const check = canAssign(state, missionId, teamId, day);
        if (!check.ok) {
            return { state, check };
        }
        const assignments = state.assignments
            .filter((assignment) => assignment.mission !== missionId)
            .concat([{ mission: missionId, team: teamId, day }]);
        return { state: { ...state, assignments }, check };
    }

    function unassignMission(state, missionId) {
        return { ...state, assignments: state.assignments.filter((assignment) => assignment.mission !== missionId) };
    }

    function planningSummary(state) {
        const assigned = new Set(state.assignments.map((assignment) => assignment.mission));
        const plannedHours = state.missions
            .filter((mission) => assigned.has(mission.id))
            .reduce((sum, mission) => sum + mission.hours, 0);
        const capacity = state.teams.reduce((sum, team) => sum + team.capacity_hours * state.days.length, 0);
        return {
            assignedCount: assigned.size,
            waitingCount: state.missions.length - assigned.size,
            plannedHours,
            capacityHours: capacity,
            occupancyPercent: capacity === 0 ? 0 : Math.round(plannedHours / capacity * 100),
        };
    }

    /* ---------- Calculateur : le coût de l'administratif ---------- */

    const WEEKS_PER_MONTH = 52 / 12;

    function computeAdminCost(input) {
        const requestsPerWeek = clampNumber(input.requests_per_week, 0, 2000);
        const minutesPerRequest = clampNumber(input.minutes_per_request, 0, 600);
        const quotesPerWeek = clampNumber(input.quotes_per_week, 0, 2000);
        const minutesPerQuote = clampNumber(input.minutes_per_quote, 0, 600);
        const planningHoursPerWeek = clampNumber(input.planning_hours_per_week, 0, 80);
        const hourlyCost = clampNumber(input.hourly_cost, 0, 1000);

        const weeklyMinutes = requestsPerWeek * minutesPerRequest
            + quotesPerWeek * minutesPerQuote
            + planningHoursPerWeek * 60;
        const weeklyHours = weeklyMinutes / 60;
        const monthlyHours = weeklyHours * WEEKS_PER_MONTH;
        const monthlyCost = monthlyHours * hourlyCost;

        return {
            weeklyHours: Math.round(weeklyHours * 10) / 10,
            monthlyHours: Math.round(monthlyHours * 10) / 10,
            monthlyCost: Math.round(monthlyCost),
            yearlyCost: Math.round(monthlyCost * 12),
            breakdown: {
                requestsHours: Math.round(requestsPerWeek * minutesPerRequest / 60 * WEEKS_PER_MONTH * 10) / 10,
                quotesHours: Math.round(quotesPerWeek * minutesPerQuote / 60 * WEEKS_PER_MONTH * 10) / 10,
                planningHours: Math.round(planningHoursPerWeek * WEEKS_PER_MONTH * 10) / 10,
            },
        };
    }

    /* ---------- « À mes couleurs » ---------- */

    function normalizeHexColor(value, fallback) {
        const text = String(value || '').trim();
        if (/^#[0-9a-f]{6}$/i.test(text)) {
            return text.toLowerCase();
        }
        if (/^#[0-9a-f]{3}$/i.test(text)) {
            return ('#' + text.slice(1).split('').map((char) => char + char).join('')).toLowerCase();
        }
        return fallback;
    }

    /* Couleur du texte posé sur la couleur de marque : noir ou blanc, selon le meilleur contraste. */
    function readableTextColor(hex) {
        const color = normalizeHexColor(hex, '#c99a4a');
        const channels = [1, 3, 5].map((start) => parseInt(color.slice(start, start + 2), 16) / 255)
            .map((channel) => (channel <= 0.03928 ? channel / 12.92 : Math.pow((channel + 0.055) / 1.055, 2.4)));
        const luminance = 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
        const contrastWithWhite = 1.05 / (luminance + 0.05);
        const contrastWithBlack = (luminance + 0.05) / 0.05;
        return contrastWithWhite >= contrastWithBlack ? '#ffffff' : '#171716';
    }

    function cleanBrandName(value) {
        return String(value || '').replace(/[\u0000-\u001f<>]/g, '').trim().slice(0, 40);
    }

    /* ---------- Galerie : les 20 exemples, en mode manuel ---------- */

    const EXAMPLE_START_STATUS = 'Pas encore commencé';

    /* État de départ d'un exemple : rien n'est encore fait. */
    function exampleStart(example) {
        const counter = example && example.counter ? Math.round(Number(example.counter.value) || 0) : null;
        return { index: 0, status: EXAMPLE_START_STATUS, fields: [], lines: [], counter: counter, log: [], done: false };
    }

    /* Applique l'étape suivante : statut, champs, ligne chiffrée, compteur et journal. Ne modifie pas l'état reçu. */
    function applyExampleStep(example, state) {
        const steps = example && Array.isArray(example.steps) ? example.steps : [];
        if (!state || state.index >= steps.length) {
            return Object.assign({}, state, { done: true });
        }
        const step = steps[state.index] || {};
        const fields = state.fields.map((field) => Object.assign({}, field));
        Object.entries(step.set || {}).forEach(([label, value]) => {
            const existing = fields.find((field) => field.label === label);
            if (existing) {
                existing.value = String(value);
            } else {
                fields.push({ label: String(label), value: String(value) });
            }
        });
        const lines = step.line
            ? state.lines.concat([{
                label: String(step.line.label),
                qty: Math.max(0, Math.round(Number(step.line.qty) || 0)),
                unitCents: Math.max(0, Math.round(Number(step.line.unit_cents) || 0)),
            }])
            : state.lines.slice();
        const delta = Number(step.delta);
        const counter = state.counter !== null && Number.isFinite(delta) ? state.counter + Math.round(delta) : state.counter;
        const index = state.index + 1;
        const done = index >= steps.length;
        // Sans statut donné par l'étape : « En cours » après la première, « Terminé » à la dernière.
        let status = step.status ? String(step.status) : state.status;
        if (!step.status && state.status === EXAMPLE_START_STATUS) {
            status = done ? 'Terminé' : 'En cours';
        } else if (!step.status && done && state.status === 'En cours') {
            status = 'Terminé';
        }
        return {
            index: index,
            status: status,
            fields: fields,
            lines: lines,
            counter: counter,
            log: step.log ? state.log.concat([String(step.log)]) : state.log.slice(),
            done: done,
        };
    }

    /* Libellé du prochain bouton, ou null quand l'exemple est terminé. */
    function nextExampleAction(example, state) {
        const steps = example && Array.isArray(example.steps) ? example.steps : [];
        return state && state.index < steps.length ? String(steps[state.index].action || '') : null;
    }

    /* Total des lignes, en centimes (quantité × prix unitaire). */
    function exampleTotalCents(lines) {
        return (lines || []).reduce((total, line) => total + line.qty * line.unitCents, 0);
    }

    /* Message d'alerte quand le compteur passe sous son seuil (par exemple le stock), sinon null. */
    function exampleCounterAlert(example, state) {
        const counter = example && example.counter;
        if (!counter || state.counter === null || counter.threshold === undefined || counter.threshold === null) {
            return null;
        }
        return state.counter < Number(counter.threshold) ? String(counter.alert || '') : null;
    }

    /* Ajoute une étiquette à une fiche client : espaces nettoyés, 24 caractères au plus, 6 étiquettes au plus, sans doublon. */
    function addClientTag(tags, raw) {
        const list = Array.isArray(tags) ? tags.slice() : [];
        const tag = String(raw || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 24);
        const exists = list.some((item) => item.toLowerCase() === tag.toLowerCase());
        if (!tag || exists || list.length >= 6) {
            return { tags: list, added: false };
        }
        return { tags: list.concat([tag]), added: true };
    }

    /*
     * Commande client : confirmer réserve le stock de chaque article. Refusé si une ligne dépasse le stock disponible
     * (rien n'est réservé dans ce cas : tout ou rien). articles : [{label, stock}], lines : [{article, quantity}].
     */
    function reserveOrder(articles, lines) {
        const list = Array.isArray(articles) ? articles : [];
        const wanted = {};
        (Array.isArray(lines) ? lines : []).forEach((line) => {
            const index = Number(line.article);
            const quantity = Math.max(0, Math.round(Number(line.quantity) || 0));
            if (list[index] && quantity > 0) {
                wanted[index] = (wanted[index] || 0) + quantity;
            }
        });
        const indexes = Object.keys(wanted).map(Number);
        if (!indexes.length) {
            return { ok: false, reserved: {}, reason: 'La commande est vide : ajoutez un article.' };
        }
        for (const index of indexes) {
            const available = Math.max(0, Number(list[index].stock) || 0);
            if (wanted[index] > available) {
                return { ok: false, reserved: {}, reason: 'Stock insuffisant pour « ' + list[index].label + ' » : ' + available + ' disponible' + (available > 1 ? 's' : '') + ', ' + wanted[index] + ' demandé' + (wanted[index] > 1 ? 's' : '') + '.' };
            }
        }
        return { ok: true, reserved: wanted, reason: '' };
    }

    /*
     * Stock : prépare un mouvement (aperçu), sans rien changer. Une sortie ne peut pas dépasser le stock.
     * Renvoie le stock après mouvement et l'alerte si le seuil est franchi par le bas.
     */
    function previewStockMove(stock, threshold, type, rawQuantity) {
        const current = Math.max(0, Math.round(Number(stock) || 0));
        const quantity = Math.round(Number(rawQuantity) || 0);
        if (quantity < 1 || quantity > 999) {
            return { ok: false, after: current, below: current < threshold, reason: 'Indiquez une quantité entre 1 et 999.' };
        }
        if (type === 'out' && quantity > current) {
            return { ok: false, after: current, below: current < threshold, reason: 'Sortie impossible : il ne reste que ' + current + ' unité' + (current > 1 ? 's' : '') + '.' };
        }
        const after = type === 'out' ? current - quantity : current + quantity;
        return { ok: true, after, below: after < Number(threshold), reason: '' };
    }

    /* Projet : avancement calculé sur les tâches ; le projet est terminé quand toutes ses tâches le sont. */
    function projectProgress(tasks) {
        const list = Array.isArray(tasks) ? tasks : [];
        const done = list.filter((task) => task && task.done).length;
        const total = list.length;
        return { done, total, percent: total ? Math.round((done / total) * 100) : 0, complete: total > 0 && done === total };
    }

    /*
     * Service client : une demande avance Nouvelle → En cours (attribuée) → Résolue ; la note du client (1 à 5)
     * ne s'enregistre qu'une fois la demande résolue. Renvoie le nouveau statut, ou null si l'action n'est pas permise.
     */
    function serviceTicketNext(status, action) {
        const transitions = { Nouvelle: { assign: 'En cours' }, 'En cours': { assign: 'En cours', resolve: 'Résolue' }, Résolue: { rate: 'Résolue' } };
        return (transitions[status] && transitions[status][action]) || null;
    }

    /*
     * Mission : Planifiée → En cours → Incident signalé → Incident pris en charge. Un incident ne se signale que sur une
     * mission démarrée, et ne se confie qu'une fois signalé. Renvoie le nouveau statut, ou null.
     */
    function missionNext(status, action) {
        const transitions = { 'Planifiée': { start: 'En cours' }, 'En cours': { report: 'Incident signalé' }, 'Incident signalé': { assign: 'Incident pris en charge' } };
        return (transitions[status] && transitions[status][action]) || null;
    }

    /*
     * Référence de preuve (signature, bon de livraison…) : une RÉFÉRENCE courte, jamais une capture. Lettres, chiffres,
     * tiret, point, barre ; de 3 à 40 caractères. Renvoie la référence nettoyée, ou '' si elle n'est pas valable.
     */
    function cleanProofRef(raw) {
        const ref = String(raw || '').replace(/\s+/g, ' ').trim();
        return /^[A-Za-z0-9][A-Za-z0-9 ._\/-]{2,39}$/.test(ref) ? ref : '';
    }

    /* Intervention sur site : terminer exige tous les contrôles cochés et une référence de preuve valable. */
    function canFinishIntervention(checks, proofRef) {
        const list = Array.isArray(checks) ? checks : [];
        if (!list.length || list.some((done) => !done)) {
            return { ok: false, reason: 'Cochez d’abord tous les contrôles de la liste.' };
        }
        if (!cleanProofRef(proofRef)) {
            return { ok: false, reason: 'Indiquez une référence de preuve (3 à 40 caractères : lettres, chiffres, tirets).' };
        }
        return { ok: true, reason: '' };
    }

    /* Fournisseurs : l'offre la moins chère parmi celles enregistrées (montants positifs seulement). */
    function cheapestOffer(offers) {
        const list = (Array.isArray(offers) ? offers : []).filter((offer) => Number(offer.amount) > 0);
        if (list.length < 2) {
            return null;
        }
        return list.reduce((best, offer) => (Number(offer.amount) < Number(best.amount) ? offer : best));
    }

    /*
     * Congés : la demande est enregistrée pour validation sans toucher au solde ; seule la validation le baisse.
     * Une demande supérieure au solde n'est pas enregistrée.
     */
    function leaveDecision(balance, days, decision) {
        const current = Math.max(0, Number(balance) || 0);
        const wanted = Math.max(0, Math.round(Number(days) || 0));
        if (decision === 'request') {
            return wanted > 0 && wanted <= current
                ? { ok: true, status: 'Enregistrée pour validation', balance: current, reason: '' }
                : { ok: false, status: null, balance: current, reason: 'Le solde (' + current + ' jours) ne permet pas une demande de ' + wanted + ' jours.' };
        }
        if (decision === 'approve') {
            return { ok: true, status: 'Validée', balance: current - wanted, reason: '' };
        }
        return { ok: true, status: 'Refusée', balance: current, reason: '' };
    }

    /* Fidélité : ajouter ou utiliser des points ; on n'utilise jamais plus que le solde. */
    function loyaltyPoints(points, delta) {
        const current = Math.max(0, Math.round(Number(points) || 0));
        const change = Math.round(Number(delta) || 0);
        if (current + change < 0) {
            return { ok: false, points: current, reason: 'Pas assez de points : ' + current + ' disponible' + (current > 1 ? 's' : '') + '.' };
        }
        return { ok: true, points: current + change, reason: '' };
    }

    /*
     * Un texte affiché qui contient UN seul nombre (« 354 € TTC », « 12 unités », « 2 490 € HT », « 7 jours ») :
     * renvoie {prefix, value, decimals, suffix}, ou null. Sert à faire défiler un chiffre qui change.
     */
    function parseDisplayedNumber(text) {
        const match = /^([^\d]*?)(\d{1,3}(?:[   ]\d{3})+|\d+)(?:,(\d+))?([^\d]*)$/.exec(String(text || ''));
        if (!match) {
            return null;
        }
        const decimals = match[3] ? match[3].length : 0;
        const value = Number(match[2].replace(/[   ]/g, '') + (decimals ? '.' + match[3] : ''));
        return Number.isFinite(value) ? { prefix: match[1], value, decimals, suffix: match[4], grouped: /[   ]/.test(match[2]) } : null;
    }

    /* Écrit une valeur avec la même forme que le texte d'origine (espaces de milliers, virgule, préfixe, suffixe). */
    function formatDisplayedNumber(parts, value) {
        const fixed = Math.abs(value).toFixed(parts.decimals);
        let [whole, frac] = fixed.split('.');
        if (parts.grouped || whole.length > 3) {
            whole = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        }
        return parts.prefix + (value < 0 ? '−' : '') + whole + (frac ? ',' + frac : '') + parts.suffix;
    }

    /* Exemples visibles pour une catégorie (« tout » ou vide : tous). */
    function filterExamples(examples, category) {
        const list = Array.isArray(examples) ? examples : [];
        if (!category || category === 'tout') {
            return list.map((example) => example.slug);
        }
        return list.filter((example) => example.category === category).map((example) => example.slug);
    }

    return {
        exampleStart,
        applyExampleStep,
        nextExampleAction,
        exampleTotalCents,
        exampleCounterAlert,
        filterExamples,
        addClientTag,
        reserveOrder,
        previewStockMove,
        projectProgress,
        serviceTicketNext,
        missionNext,
        cleanProofRef,
        canFinishIntervention,
        cheapestOffer,
        leaveDecision,
        loyaltyPoints,
        parseDisplayedNumber,
        formatDisplayedNumber,
        formatEuros,
        computeRequestPrice,
        REQUEST_STEPS,
        nextRequestStep,
        computeQuote,
        splitInstallments,
        canAssign,
        assignMission,
        unassignMission,
        planningSummary,
        dayLoad,
        computeAdminCost,
        normalizeHexColor,
        readableTextColor,
        cleanBrandName,
    };
}));
