// Tests de la logique de l'ÉMET Lab. Lancer : node --test tests/js
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

// Le fichier est chargé comme dans le navigateur : il expose window.EmetLabCore.
const source = readFileSync(new URL('../../public/js/lab-core.js', import.meta.url), 'utf8');
const sandbox = {};
sandbox.self = sandbox;
vm.runInNewContext(source, sandbox);
const core = sandbox.EmetLabCore;

const service = {
    id: 'entretien',
    unit_label_plural: 'Heures',
    base_price: 30,
    unit_price: 40,
    min_quantity: 1,
    max_quantity: 40,
    included_km: 10,
    price_per_km: 0.6,
    urgent_percent: 20,
};

test('le prix d’une demande additionne forfait, quantité et distance facturable', () => {
    const result = core.computeRequestPrice(service, { quantity: 3, distance_km: 25, urgent: false });
    // 30 + 3 × 40 + 15 km × 0,60 = 159
    assert.equal(result.total, 159);
    assert.equal(result.lines.length, 3);
});

test('la distance incluse n’est pas facturée', () => {
    const result = core.computeRequestPrice(service, { quantity: 1, distance_km: 8 });
    assert.equal(result.total, 70);
    assert.equal(result.lines.length, 2);
});

test('l’urgence ajoute le pourcentage prévu et les quantités sont bornées', () => {
    const urgent = core.computeRequestPrice(service, { quantity: 1, distance_km: 0, urgent: true });
    assert.equal(urgent.total, 84); // 70 + 20 %
    const capped = core.computeRequestPrice(service, { quantity: 999, distance_km: -5 });
    assert.equal(capped.quantity, 40);
    assert.equal(capped.distance, 0);
});

test('le suivi d’une demande avance d’une étape sans dépasser la dernière', () => {
    assert.equal(core.nextRequestStep(0), 1);
    assert.equal(core.nextRequestStep(3), 3);
});

test('l’échéancier 30/40/30 du prix Fondateur tombe juste', () => {
    const parts = core.splitInstallments(249000, [30, 40, 30]);
    assert.deepEqual(Array.from(parts, (part) => part.amount), [747, 996, 747]);
});

test('l’échéancier garde la somme exacte même avec des centimes', () => {
    const parts = core.splitInstallments(100001, [30, 40, 30]);
    assert.equal(parts.reduce((sum, part) => sum + part.cents, 0), 100001);
});

test('le devis applique remise puis TVA, ou la franchise', () => {
    const lines = [
        { label: 'Prestation A', quantity: 2, unit_price: 100 },
        { label: 'Prestation B', quantity: 1, unit_price: 50.5 },
    ];
    const exempt = core.computeQuote(lines, { discount_percent: 10, vat_mode: 'franchise' });
    assert.equal(exempt.subtotal, 250.5);
    assert.equal(exempt.discount, 25.05);
    assert.equal(exempt.net, 225.45);
    assert.equal(exempt.vat, 0);
    assert.equal(exempt.total, 225.45);

    const taxed = core.computeQuote(lines, { discount_percent: 10, vat_mode: 'standard' });
    assert.equal(taxed.vat, 45.09);
    assert.equal(taxed.total, 270.54);
    assert.equal(taxed.installments.reduce((sum, part) => sum + part.cents, 0), taxed.totalCents);
});

test('une ligne de devis vide ou négative ne casse pas le calcul', () => {
    const quote = core.computeQuote([{ label: '', quantity: -3, unit_price: 'abc' }], {});
    assert.equal(quote.total, 0);
    assert.equal(quote.lines[0].label, 'Ligne sans libellé');
});

const planning = () => ({
    days: ['lun', 'mar'],
    teams: [
        { id: 'a', name: 'Équipe A', skills: ['vitrerie', 'entretien'], capacity_hours: 7 },
        { id: 'b', name: 'Équipe B', skills: ['entretien'], capacity_hours: 7 },
    ],
    missions: [
        { id: 'm1', hours: 4, skill: 'entretien', skill_label: 'entretien' },
        { id: 'm2', hours: 4, skill: 'entretien', skill_label: 'entretien' },
        { id: 'm3', hours: 2, skill: 'vitrerie', skill_label: 'vitrerie' },
    ],
    assignments: [],
});

test('le planning refuse une journée trop chargée', () => {
    let state = planning();
    state = core.assignMission(state, 'm1', 'a', 'lun').state;
    const refused = core.assignMission(state, 'm2', 'a', 'lun');
    assert.equal(refused.check.ok, false);
    assert.match(refused.check.reason, /déjà occupée 4 h/);
    assert.equal(refused.state.assignments.length, 1);
});

test('le planning refuse une équipe sans la compétence', () => {
    const refused = core.canAssign(planning(), 'm3', 'b', 'lun');
    assert.equal(refused.ok, false);
    assert.match(refused.reason, /compétence/);
});

test('déplacer une mission libère sa place précédente', () => {
    let state = planning();
    state = core.assignMission(state, 'm1', 'a', 'lun').state;
    state = core.assignMission(state, 'm2', 'a', 'mar').state;
    const moved = core.assignMission(state, 'm2', 'a', 'lun');
    assert.equal(moved.check.ok, false); // m1 occupe déjà 4 h le lundi
    const movedAgain = core.assignMission(state, 'm1', 'a', 'mar');
    assert.equal(movedAgain.check.ok, false); // m2 occupe 4 h le mardi
    state = core.unassignMission(state, 'm2');
    assert.equal(core.assignMission(state, 'm1', 'a', 'mar').check.ok, true);
});

test('le résumé du planning compte les missions et le taux d’occupation', () => {
    let state = planning();
    state = core.assignMission(state, 'm1', 'b', 'lun').state;
    const summary = core.planningSummary(state);
    assert.equal(summary.assignedCount, 1);
    assert.equal(summary.waitingCount, 2);
    assert.equal(summary.capacityHours, 28);
    assert.equal(summary.occupancyPercent, 14);
});

test('le calculateur convertit le temps administratif en heures et en euros', () => {
    const result = core.computeAdminCost({
        requests_per_week: 20,
        minutes_per_request: 6,
        quotes_per_week: 5,
        minutes_per_quote: 24,
        planning_hours_per_week: 2,
        hourly_cost: 30,
    });
    // 120 + 120 + 120 = 360 min = 6 h par semaine
    assert.equal(result.weeklyHours, 6);
    assert.equal(result.monthlyHours, 26);
    assert.equal(result.monthlyCost, 780);
    assert.equal(result.yearlyCost, 9360);
});

test('le calculateur ignore les valeurs absurdes', () => {
    const result = core.computeAdminCost({ requests_per_week: -4, minutes_per_request: 'x', hourly_cost: 99999 });
    assert.equal(result.weeklyHours, 0);
    assert.equal(result.monthlyCost, 0);
});

test('les couleurs de marque sont nettoyées et lisibles', () => {
    assert.equal(core.normalizeHexColor('#ABC', '#000000'), '#aabbcc');
    assert.equal(core.normalizeHexColor('red', '#123456'), '#123456');
    assert.equal(core.readableTextColor('#ffffff'), '#171716');
    assert.equal(core.readableTextColor('#0b1220'), '#ffffff');
});

test('le nom affiché ne garde ni balise ni texte trop long', () => {
    assert.equal(core.cleanBrandName('<b>Mon entreprise</b>'), 'bMon entreprise/b');
    assert.equal(core.cleanBrandName('x'.repeat(80)).length, 40);
});

test('les montants sont écrits à la française', () => {
    assert.equal(core.formatEuros(2490), '2 490 €');
    assert.equal(core.formatEuros(225.45), '225,45 €');
});

/* ---------- Galerie : les 20 exemples ---------- */

const stockExample = {
    slug: 'stock',
    category: 'stock',
    counter: { label: 'Stock', value: 12, unit: 'unités', threshold: 5, alert: 'Sous le seuil.' },
    steps: [
        { action: 'Sortie de 4', delta: -4, log: '4 sorties.' },
        { action: 'Sortie de 5', delta: -5, log: '5 sorties.' },
        { action: 'Entrée de 10', delta: 10, log: '10 reçues.' },
    ],
};

const quoteExample = {
    slug: 'devis',
    category: 'clients',
    steps: [
        { action: 'Créer le devis', status: 'Brouillon', set: { Client: 'Client exemple' }, log: 'Créé.' },
        { action: 'Ajouter une prestation', line: { label: 'Prestation exemple', qty: 2, unit_cents: 8000 } },
        { action: 'Ajouter le déplacement', line: { label: 'Déplacement exemple', qty: 1, unit_cents: 3000 } },
        { action: 'Valider', status: 'Prêt à envoyer', set: { Client: 'Client exemple modifié' } },
    ],
};

test('un exemple démarre vide, puis chaque clic applique une seule étape', () => {
    let state = core.exampleStart(quoteExample);
    assert.equal(state.index, 0);
    assert.equal(state.status, 'Pas encore commencé');
    assert.equal(core.nextExampleAction(quoteExample, state), 'Créer le devis');

    const first = core.applyExampleStep(quoteExample, state);
    assert.equal(state.index, 0, 'l’état reçu n’est pas modifié');
    assert.equal(first.index, 1);
    assert.equal(first.status, 'Brouillon');
    assert.deepEqual(Array.from(first.fields, (f) => [f.label, f.value]), [['Client', 'Client exemple']]);
    assert.deepEqual(Array.from(first.log), ['Créé.']);

    state = first;
    for (let i = 0; i < 3; i++) {
        state = core.applyExampleStep(quoteExample, state);
    }
    assert.equal(state.done, true);
    assert.equal(state.status, 'Prêt à envoyer');
    assert.equal(core.nextExampleAction(quoteExample, state), null);
    // Un champ déjà présent est mis à jour, pas dupliqué.
    assert.deepEqual(Array.from(state.fields, (f) => [f.label, f.value]), [['Client', 'Client exemple modifié']]);
    // 2 × 80 € + 1 × 30 € = 190 €
    assert.equal(core.exampleTotalCents(state.lines), 19000);
    assert.equal(core.formatEuros(core.exampleTotalCents(state.lines) / 100), '190 €');
    // Un clic de trop ne change rien.
    assert.equal(core.applyExampleStep(quoteExample, state).index, 4);
});

test('le compteur suit les mouvements et l’alerte n’apparaît que sous le seuil', () => {
    let state = core.exampleStart(stockExample);
    assert.equal(state.counter, 12);
    assert.equal(core.exampleCounterAlert(stockExample, state), null);

    state = core.applyExampleStep(stockExample, state); // 8
    assert.equal(state.counter, 8);
    assert.equal(state.status, 'En cours', 'sans statut donné, l’exemple passe « En cours »');
    assert.equal(core.exampleCounterAlert(stockExample, state), null);

    state = core.applyExampleStep(stockExample, state); // 3
    assert.equal(state.counter, 3);
    assert.equal(core.exampleCounterAlert(stockExample, state), 'Sous le seuil.');

    state = core.applyExampleStep(stockExample, state); // 13
    assert.equal(state.counter, 13);
    assert.equal(core.exampleCounterAlert(stockExample, state), null);
    assert.equal(state.status, 'Terminé');
    assert.equal(state.done, true);
});

test('le filtre ne garde que la catégorie choisie, et « tout » garde tout', () => {
    const list = [stockExample, quoteExample];
    assert.deepEqual(Array.from(core.filterExamples(list, 'tout')), ['stock', 'devis']);
    assert.deepEqual(Array.from(core.filterExamples(list, '')), ['stock', 'devis']);
    assert.deepEqual(Array.from(core.filterExamples(list, 'clients')), ['devis']);
    assert.deepEqual(Array.from(core.filterExamples(list, 'inconnue')), []);
});

test('les 20 vrais exemples du site vont jusqu’au bout sans erreur', async () => {
    const { execFileSync } = await import('node:child_process');
    const appRoot = new URL('../../', import.meta.url);
    const phpCode = String.raw`require "vendor/autoload.php"; echo json_encode(App\Support\LabExamples::all());`;
    const json = execFileSync('php', ['-r', phpCode], { cwd: appRoot, encoding: 'utf8' });
    const examples = JSON.parse(json);
    assert.equal(examples.length, 20);
    for (const example of examples) {
        let state = core.exampleStart(example);
        let clicks = 0;
        while (core.nextExampleAction(example, state) !== null) {
            const label = core.nextExampleAction(example, state);
            assert.ok(label.length > 0, example.slug + ' : chaque étape a un bouton');
            state = core.applyExampleStep(example, state);
            clicks++;
        }
        assert.equal(clicks, example.steps.length, example.slug);
        assert.equal(state.done, true, example.slug);
        assert.notEqual(state.status, 'Pas encore commencé', example.slug + ' : le statut a changé');
        assert.ok(state.log.length > 0, example.slug + ' : le journal montre ce qui a été fait');
        if (example.counter) {
            assert.ok(Number.isInteger(state.counter), example.slug);
        }
    }
});

test('une étiquette de fiche client est nettoyée, sans doublon, et limitée', () => {
    let result = core.addClientTag(['Entretien'], '  Client   fidèle  ');
    assert.equal(result.added, true);
    assert.deepEqual(Array.from(result.tags), ['Entretien', 'Client fidèle']);
    assert.equal(core.addClientTag(result.tags, 'entretien').added, false, 'pas de doublon, majuscules comprises');
    assert.equal(core.addClientTag(result.tags, '   ').added, false, 'pas d’étiquette vide');
    assert.equal(core.addClientTag([], 'x'.repeat(40)).tags[0].length, 24);
    assert.equal(core.addClientTag([], '<b>Gras</b>').tags[0], 'bGras/b');
    assert.equal(core.addClientTag(['a', 'b', 'c', 'd', 'e', 'f'], 'g').added, false, '6 étiquettes au plus');
});

// ---------- Lot 2 : commande client (réservation du stock) et stock (aperçu d'un mouvement) ----------

test('confirmer une commande réserve le stock, tout ou rien', () => {
    const articles = [{ label: 'Article exemple', stock: 12 }, { label: 'Pièce exemple', stock: 2 }];
    let result = core.reserveOrder(articles, [{ article: 0, quantity: 3 }]);
    assert.equal(result.ok, true);
    assert.equal(result.reserved[0], 3);

    // Deux lignes du même article s'additionnent.
    result = core.reserveOrder(articles, [{ article: 0, quantity: 7 }, { article: 0, quantity: 6 }]);
    assert.equal(result.ok, false, '13 demandés pour 12 en stock');
    assert.match(result.reason, /Stock insuffisant pour « Article exemple » : 12 disponibles, 13 demandés/);

    // Une seule ligne impossible : rien n'est réservé, même pour les autres.
    result = core.reserveOrder(articles, [{ article: 0, quantity: 3 }, { article: 1, quantity: 3 }]);
    assert.equal(result.ok, false);
    assert.equal(JSON.stringify(result.reserved), '{}');

    assert.equal(core.reserveOrder(articles, []).ok, false, 'commande vide refusée');
    assert.equal(core.reserveOrder(articles, [{ article: 9, quantity: 1 }]).ok, false, 'article inconnu ignoré');
});

test('un mouvement de stock est d’abord un aperçu, avec l’alerte de seuil', () => {
    assert.deepEqual({ ...core.previewStockMove(12, 5, 'out', 4) }, { ok: true, after: 8, below: false, reason: '' });
    assert.equal(core.previewStockMove(8, 5, 'out', 5).below, true, '3 unités : sous le seuil de 5');
    assert.equal(core.previewStockMove(5, 5, 'out', 0).ok, false, 'quantité nulle refusée');
    const tooMuch = core.previewStockMove(3, 5, 'out', 4);
    assert.equal(tooMuch.ok, false);
    assert.equal(tooMuch.after, 3, 'rien ne change');
    assert.match(tooMuch.reason, /il ne reste que 3 unités/);
    assert.equal(core.previewStockMove(3, 5, 'in', 10).after, 13);
    assert.equal(core.previewStockMove(3, 5, 'in', 10).below, false);
});

// ---------- Lot 3 : projet (avancement) et service client (étapes de la demande) ----------

test('l’avancement d’un projet suit ses tâches, et il est terminé quand toutes le sont', () => {
    assert.deepEqual({ ...core.projectProgress([]) }, { done: 0, total: 0, percent: 0, complete: false });
    assert.deepEqual({ ...core.projectProgress([{ done: true }, { done: false }, { done: false }]) }, { done: 1, total: 3, percent: 33, complete: false });
    assert.equal(core.projectProgress([{ done: true }, { done: true }]).complete, true);
});

test('une demande client avance dans l’ordre, et la note n’arrive qu’après la résolution', () => {
    assert.equal(core.serviceTicketNext('Nouvelle', 'resolve'), null, 'pas de résolution sans attribution');
    assert.equal(core.serviceTicketNext('Nouvelle', 'rate'), null, 'pas de note avant la résolution');
    assert.equal(core.serviceTicketNext('Nouvelle', 'assign'), 'En cours');
    assert.equal(core.serviceTicketNext('En cours', 'resolve'), 'Résolue');
    assert.equal(core.serviceTicketNext('Résolue', 'rate'), 'Résolue');
    assert.equal(core.serviceTicketNext('Résolue', 'assign'), null, 'une demande résolue ne se réattribue pas');
});

// ---------- Lot 4 : mission et incident, référence de preuve, fin d'intervention ----------

test('une mission avance dans l’ordre : démarrer, signaler l’incident, le confier', () => {
    assert.equal(core.missionNext('Planifiée', 'report'), null, 'pas d’incident sur une mission non démarrée');
    assert.equal(core.missionNext('Planifiée', 'start'), 'En cours');
    assert.equal(core.missionNext('En cours', 'assign'), null, 'rien à confier sans incident');
    assert.equal(core.missionNext('En cours', 'report'), 'Incident signalé');
    assert.equal(core.missionNext('Incident signalé', 'assign'), 'Incident pris en charge');
});

test('une référence de preuve est une référence courte, jamais un contenu', () => {
    assert.equal(core.cleanProofRef('  SIG-0042 '), 'SIG-0042');
    assert.equal(core.cleanProofRef('LIV/2026.11-07'), 'LIV/2026.11-07');
    assert.equal(core.cleanProofRef('x'), '', 'trop courte');
    assert.equal(core.cleanProofRef('<img src=x>'), '', 'pas de balise');
    assert.equal(core.cleanProofRef('data:image/png;base64,AAAA'), '', 'pas de capture');
    assert.equal(core.cleanProofRef('A'.repeat(41)), '', 'trop longue');
});

test('terminer une intervention exige tous les contrôles et une référence de preuve', () => {
    assert.equal(core.canFinishIntervention([true, false], 'SIG-0042').ok, false);
    assert.equal(core.canFinishIntervention([], 'SIG-0042').ok, false, 'une liste vide ne suffit pas');
    assert.equal(core.canFinishIntervention([true, true], '').ok, false);
    assert.equal(core.canFinishIntervention([true, true], 'SIG-0042').ok, true);
});

// ---------- Lots 5 et 6 : offres fournisseurs, congés, fidélité ----------

test('la comparaison des offres désigne la moins chère, et seulement avec deux offres', () => {
    assert.equal(core.cheapestOffer([{ key: 'A', amount: 410 }, { key: 'B', amount: 385 }]).key, 'B');
    assert.equal(core.cheapestOffer([{ key: 'A', amount: 410 }]), null, 'une seule offre : rien à comparer');
    assert.equal(core.cheapestOffer([{ key: 'A', amount: 410 }, { key: 'B', amount: 0 }]), null, 'un montant vide ne compte pas');
});

test('un congé est enregistré pour validation sans toucher au solde ; seule la validation le baisse', () => {
    const request = core.leaveDecision(10, 3, 'request');
    assert.equal(request.status, 'Enregistrée pour validation');
    assert.equal(request.balance, 10);
    assert.equal(core.leaveDecision(10, 12, 'request').ok, false, 'pas plus que le solde');
    assert.equal(core.leaveDecision(10, 3, 'approve').balance, 7);
    assert.equal(core.leaveDecision(10, 3, 'decline').balance, 10);
});

test('les points de fidélité ne passent jamais sous zéro', () => {
    assert.equal(core.loyaltyPoints(0, 50).points, 50);
    assert.equal(core.loyaltyPoints(50, -30).points, 20);
    const refused = core.loyaltyPoints(20, -30);
    assert.equal(refused.ok, false);
    assert.equal(refused.points, 20);
});

// ---------- Lot P1 : les chiffres affichés qui défilent ----------

test('un texte avec un seul nombre se lit et se réécrit à l’identique', () => {
    const total = core.parseDisplayedNumber('354 € TTC');
    assert.equal(total.value, 354);
    assert.equal(core.formatDisplayedNumber(total, 290), '290 € TTC');
    const price = core.parseDisplayedNumber('2\u202f490 € HT');
    assert.equal(price.value, 2490);
    assert.equal(core.formatDisplayedNumber(price, 1250), '1\u202f250 € HT');
    const decimal = core.parseDisplayedNumber('19,25 €');
    assert.equal(decimal.value, 19.25);
    assert.equal(core.formatDisplayedNumber(decimal, 7.5), '7,50 €');
    assert.equal(core.parseDisplayedNumber('12 unités').suffix, ' unités');
    assert.equal(core.parseDisplayedNumber('1 tâche terminée sur 3'), null, 'deux nombres : on ne fait pas défiler');
    assert.equal(core.parseDisplayedNumber('Mardi, 10 h').value, 10, 'un seul nombre');
    assert.equal(core.parseDisplayedNumber('Brouillon'), null);
});
