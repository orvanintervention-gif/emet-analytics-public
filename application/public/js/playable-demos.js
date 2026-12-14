/* Les mini-démos des pages « jouables ». Une règle par page ; rien n'est envoyé ni enregistré ; tout est affiché en texte. */
(function () {
    'use strict';

    const box = document.querySelector('[data-playable-demo]');
    if (!box) {
        return;
    }
    const form = box.querySelector('[data-form]');
    const out = box.querySelector('[data-out]');
    const detail = box.querySelector('[data-detail]');
    const money = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
    const num = (name) => Number(String(form.elements[name].value).replace(',', '.')) || 0;
    const show = (big, text) => { out.textContent = big; detail.textContent = text; };

    const demos = {
        'tarif-par-zone-et-urgence': () => {
            if (form.elements.day.value === 'samedi') {
                show('À étudier', 'Le samedi n’est pas dans la règle : la demande passe en « à étudier », et aucun prix n’est annoncé.');
                return;
            }
            const base = num('base') + num('zone');
            const surcharge = form.elements.urgent.checked ? Math.max(20, Math.round(base * 25) / 100) : 0;
            show(money.format(base + surcharge), 'Prestation et déplacement : ' + money.format(base) + (surcharge ? ' ; urgence (+25 %, au moins 20 €) : ' + money.format(surcharge) + '.' : ' ; pas d’urgence.'));
        },
        'remise-sans-perdre-sa-marge': () => {
            const price = Math.max(0, num('price'));
            const cost = Math.max(0, num('cost'));
            const discount = Math.min(90, Math.max(0, num('discount')));
            const floor = Math.min(90, Math.max(0, num('floor')));
            if (price <= 0) { show('—', 'Indiquez un prix.'); return; }
            const net = price * (100 - discount) / 100;
            const margin = net - cost;
            const rate = net > 0 ? margin / net * 100 : 0;
            const minNet = cost / (1 - floor / 100);
            const maxDiscount = Math.max(0, Math.floor((1 - minNet / price) * 1000) / 10);
            if (rate + 1e-9 >= floor) {
                show('Remise acceptée', 'Prix remisé : ' + money.format(net) + ' ; marge : ' + money.format(margin) + ' (' + (Math.floor(rate * 10) / 10).toLocaleString('fr-FR') + ' %).');
            } else {
                show('Remise refusée', 'La marge tomberait à ' + (Math.floor(rate * 10) / 10).toLocaleString('fr-FR') + ' %. Remise maximale pour garder ' + floor + ' % : ' + maxDiscount.toLocaleString('fr-FR') + ' %.');
            }
        },
        'affecter-selon-les-competences': () => {
            const skills = { a: ['electricite', 'hauteur'], b: ['clim'], c: [] };
            const labels = { electricite: 'l’habilitation électrique', hauteur: 'le travail en hauteur', clim: 'la manipulation des fluides' };
            const mission = form.elements.mission.value;
            const tech = form.elements.tech.value;
            const ok = skills[tech].includes(mission);
            const able = Object.keys(skills).filter((t) => skills[t].includes(mission)).map((t) => 'Intervenant ' + t.toUpperCase());
            show(ok ? 'Affectation acceptée' : 'Affectation refusée', ok ? 'L’intervenant a ' + labels[mission] + '.' : 'Il manque ' + labels[mission] + '. Personnes possibles : ' + (able.join(', ') || 'aucune') + '.');
        },
        'cloturer-une-intervention-avec-signature': () => {
            const missing = ['p1', 'p2', 'p3'].filter((n) => !form.elements[n].checked).length;
            const signer = String(form.elements.signer.value).replace(/[\u0000-\u001f<>]/g, '').trim();
            if (missing || signer.length < 2) {
                const parts = [];
                if (missing) { parts.push(missing + ' point' + (missing > 1 ? 's' : '') + ' obligatoire' + (missing > 1 ? 's' : '')); }
                if (signer.length < 2) { parts.push('le nom du client qui valide'); }
                show('Clôture impossible', 'Il manque : ' + parts.join(' et ') + '.');
                return;
            }
            show('Intervention clôturée', 'Validée par ' + signer.slice(0, 60) + '. Le compte rendu peut partir au bureau.');
        },
        'relancer-un-devis-au-bon-moment': () => {
            const value = form.elements.sent.value;
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) { show('—', 'Choisissez la date d’envoi du devis.'); return; }
            const date = new Date(value + 'T12:00:00');
            let added = 0;
            while (added < 5) {
                date.setDate(date.getDate() + 1);
                if (date.getDay() !== 0 && date.getDay() !== 6) { added++; }
            }
            show(date.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }), 'Cinq jours ouvrés après l’envoi, jamais un samedi ni un dimanche. Une seule relance ; ensuite, le devis passe en « à reprendre plus tard ».');
        },
        'reprendre-une-application-faite-avec-une-ia': () => {
            const yes = Array.from(form.querySelectorAll('input[name="c"]')).filter((b) => b.checked).length;
            show(yes + ' point' + (yes > 1 ? 's' : '') + ' sur 8', yes >= 5
                ? 'On peut reprendre l’application par petites évolutions, avec une sauvegarde et un retour arrière avant chaque modification.'
                : 'Commencez par un diagnostic : il dit ce qui manque, dans quel ordre le reprendre, et combien cela coûterait.');
        },

        'demande-incomplete-la-bonne-question': () => {
            const need = { entretien: ['adresse', 'acces'], depannage: ['adresse', 'panne', 'photo'], installation: ['adresse', 'date', 'dimensions'] };
            const names = { adresse: 'l’adresse', acces: 'l’accès', panne: 'la panne constatée', photo: 'une photo', date: 'la date souhaitée', dimensions: 'les dimensions' };
            const given = Array.from(form.querySelectorAll('input[name="info"]:checked')).map((b) => b.value);
            const missing = need[form.elements.service.value].filter((k) => !given.includes(k));
            show(missing.length ? 'À compléter' : 'Demande complète', missing.length ? 'Questions à poser au client : ' + missing.map((k) => names[k]).join(', ') + '.' : 'Rien ne manque : la demande peut être chiffrée.');
        },
        'acompte-selon-le-montant': () => {
            const total = Math.round(Math.max(0, num('amount')) * 100);
            if (total <= 0) { show('—', 'Indiquez le montant du devis.'); return; }
            const parts = total < 50000 ? [100] : (total <= 200000 ? [30, 70] : [30, 40, 30]);
            let left = total;
            const lines = parts.map((p, i) => { const c = i === parts.length - 1 ? left : Math.round(total * p / 100); left -= c; return p + ' % : ' + money.format(c / 100); });
            show(parts.length === 1 ? 'Paiement à la fin' : parts.length + ' échéances', lines.join(' ; ') + '.');
        },
        'pas-plus-de-sept-heures-par-jour': () => {
            const done = Array.from(form.querySelectorAll('input[name="m"]:checked')).reduce((s, b) => s + Number(b.value), 0);
            const add = num('add');
            const h = (m) => Math.floor(m / 60) + ' h' + (m % 60 ? ' ' + String(m % 60).padStart(2, '0') : '');
            show(done + add <= 420 ? 'Mission acceptée' : 'Mission refusée', done + add <= 420 ? 'La journée fait ' + h(done + add) + ' sur 7 h.' : 'La journée ferait ' + h(done + add) + ' : il reste ' + h(Math.max(0, 420 - done)) + ' de disponible.');
        },
        'achats-terrain-avec-un-plafond': () => {
            const budget = Math.max(0, num('budget'));
            const paid = Math.max(0, num('paid'));
            const limit = budget * 1.1;
            show(paid <= limit ? 'Achat accepté' : 'Achat à justifier', paid <= limit ? 'Dans la limite de 110 % du budget (' + money.format(limit) + ').' : 'Dépassement de ' + money.format(paid - budget) + ' sur le budget prévu : une justification est demandée.');
        },
        'deux-relances-puis-on-arrete': () => {
            const count = num('count');
            const days = Math.max(0, Math.round(num('days')));
            if (count < 2) { show('Relance possible', 'Relance ' + (count + 1) + ' sur 2.'); return; }
            show(days >= 10 ? 'Devis perdu' : 'On attend', days >= 10 ? 'Deux relances sans réponse, et dix jours passés : plus aucune relance.' : 'Deux relances déjà envoyées : on attend la réponse encore ' + (10 - days) + ' jour' + (10 - days > 1 ? 's' : '') + ', sans relancer.');
        },
        'l-ordre-avant-de-modifier': () => {
            const good = ['sauvegarde', 'copie', 'tests', 'retour', 'ligne'];
            const chosen = [1, 2, 3, 4, 5].map((i) => form.elements['s' + i].value);
            if (chosen.includes('')) { show('—', 'Choisissez une action pour chaque étape.'); return; }
            const wrong = chosen.map((v, i) => (v === good[i] ? null : i + 1)).filter(Boolean);
            show(wrong.length ? 'Ordre à revoir' : 'Bon ordre', wrong.length ? 'À revoir : étape' + (wrong.length > 1 ? 's ' : ' ') + wrong.join(', ') + '. On sauvegarde d’abord, et on met en ligne en dernier, retour arrière prêt.' : 'Sauvegarde, copie, tests, retour arrière, mise en ligne : rien ne peut se perdre.');
        },
        'rappeler-selon-les-horaires': () => {
            const day = Number(form.elements.day.value);
            const [hh, mm] = String(form.elements.hour.value || '00:00').split(':').map(Number);
            const minutes = hh * 60 + mm;
            const open = day >= 1 && day <= 5 && minutes >= 480 && minutes < 960;
            if (open) {
                const call = Math.min(minutes + 120, 1080);
                show('Rappel avant ' + Math.floor(call / 60) + ' h ' + String(call % 60).padStart(2, '0'), 'Demande reçue pendant les horaires : rappel dans les deux heures.');
                return;
            }
            const names = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
            let next = day;
            do { next = (next + 1) % 7; } while (next === 0 || next === 6);
            if (day >= 1 && day <= 5 && minutes < 480) { next = day; }
            show('Rappel ' + names[next] + ' à 10 h', 'Demande reçue hors des horaires (de 8 h à 16 h, du lundi au vendredi) : rappel à 10 h, le prochain jour ouvré.');
        },
        'un-devis-valable-trente-jours': () => {
            const sent = form.elements.sent.value;
            const accepted = form.elements.accepted.value;
            if (!sent) { show('—', 'Choisissez la date d’envoi.'); return; }
            const end = new Date(sent + 'T12:00:00'); end.setDate(end.getDate() + 30);
            const reminder = new Date(end); reminder.setDate(reminder.getDate() - 5);
            const fmt = (d) => d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long' });
            if (accepted && accepted < sent) { show('—', 'La date d’acceptation précède la date d’envoi.'); return; }
            const late = accepted && new Date(accepted + 'T12:00:00') > end;
            show(late ? 'Devis expiré' : 'Valable jusqu’au ' + fmt(end), (late ? 'Accepté après la fin de validité : un nouveau devis au prix du jour est nécessaire. ' : '') + 'Rappel au client le ' + fmt(reminder) + '.');
        },
        'vingt-quatre-heures-avant-une-intervention': () => {
            const ask = Math.min(23, Math.max(0, Math.round(num('ask'))));
            const slot = 24 + num('slot');
            const delay = slot - ask;
            show(delay >= 24 ? 'Créneau accepté' : 'Créneau refusé', delay >= 24 ? 'Il laisse ' + delay + ' h de préparation.' : 'Il ne laisse que ' + delay + ' h : le premier créneau possible est le lendemain à ' + ask + ' h, ou plus tard.');
        },
        'photos-avant-apres-obligatoires': () => {
            const before = num('before');
            const after = num('after');
            const missing = [before < 1 ? 'une photo « avant »' : null, after < 1 ? 'une photo « après »' : null].filter(Boolean);
            show(missing.length ? 'Mission en cours' : 'Mission terminée', missing.length ? 'Il manque ' + missing.join(' et ') + '.' : 'Les photos sont jointes au compte rendu.');
        },
        'client-actif-a-recontacter-ou-inactif': () => {
            const m = Math.max(0, num('months'));
            show(m < 6 ? 'Actif' : (m <= 12 ? 'À recontacter' : 'Inactif'), m < 6 ? 'Commande récente : rien à faire.' : (m <= 12 ? 'Il remonte dans votre liste de la semaine.' : 'Plus d’un an sans commande : à garder en archive, ou à recontacter avec une vraie raison.'));
        },
        'les-secrets-hors-du-code': () => {
            const v = form.elements.where.value;
            const ok = v === 'fichier' || v === 'coffre';
            show(ok ? 'Bien rangés' : (v === 'code' ? 'À changer tout de suite' : 'À changer'), ok ? 'Gardez-les hors du dépôt, et donnez à chaque version (essai, clients) ses propres secrets.' : 'Un secret écrit dans le code ou envoyé par message doit être considéré comme connu : changez-le, puis rangez le nouveau hors du code.');
        },
        'une-demande-en-double': () => {
            const same = form.elements.client.value === 'meme' && form.elements.service.value === 'meme' && num('days') < 7;
            show(same ? 'Demande fusionnée' : 'Nouvelle demande', same ? 'Même client, même prestation, moins de 7 jours : les deux messages vont dans le même dossier.' : 'Un autre client, une autre prestation ou plus de 7 jours d’écart : un nouveau dossier.');
        },
        'options-qui-s-excluent': () => {
            const o = Array.from(form.querySelectorAll('input[name="o"]:checked')).map((b) => b.value);
            if (o.includes('a') && o.includes('b')) { show('Combinaison refusée', 'Les finitions A et B s’excluent : gardez-en une.'); return; }
            if (o.includes('entretien') && !o.includes('a') && !o.includes('b')) { show('Combinaison refusée', 'L’entretien annuel demande la finition A ou B.'); return; }
            show('Combinaison possible', o.length ? 'Les options choisies vont ensemble.' : 'Aucune option : le devis reste sur la prestation de base.');
        },
        'remplacer-un-intervenant-absent': () => {
            const plan = { a: [['Tableau électrique, 9 h', 'electricite'], ['Verrière, 14 h', 'hauteur']], b: [['Prise électrique, 10 h', 'electricite']], c: [['Gouttière, 9 h', 'hauteur'], ['Contrôle, 15 h', null]] };
            const skills = { a: ['electricite', 'hauteur'], b: ['electricite', 'clim'], c: ['hauteur'] };
            const busy = Object.fromEntries(Object.keys(plan).map((t) => [t, plan[t].map(([label]) => label.split(', ')[1])]));
            const absent = form.elements.absent.value;
            const lines = plan[absent].map(([label, skill]) => {
                const hour = label.split(', ')[1];
                const who = Object.keys(skills).filter((t) => t !== absent && (skill === null || skills[t].includes(skill)) && !busy[t].includes(hour));
                return label + ' → ' + (who.length ? 'Intervenant ' + who[0].toUpperCase() : 'à replanifier');
            });
            show(lines.some((l) => l.endsWith('à replanifier')) ? 'Réaffectation partielle' : 'Missions réaffectées', lines.join(' ; ') + '.');
        },
        'un-incident-sur-place': () => {
            const rule = { absent: ['Déplacement facturé', 'La mission est à replanifier ; le déplacement est facturé, comme prévu au devis.'], acces: ['Rien n’est facturé', 'La mission est à replanifier, sans frais pour le client.'], piece: ['Mission suspendue', 'La pièce est commandée ; la mission reprend à sa réception.'] };
            const [big, text] = rule[form.elements.incident.value];
            show(big, text);
        },
        'demander-un-avis-au-bon-moment': () => {
            const done = form.elements.done.value;
            if (!done) { show('—', 'Choisissez la date de l’intervention.'); return; }
            if (form.elements.claim.checked) { show('En attente', 'Une réclamation est ouverte : la question attendra sa clôture.'); return; }
            const d = new Date(done + 'T12:00:00');
            let added = 0;
            while (added < 2) { d.setDate(d.getDate() + 1); if (d.getDay() !== 0 && d.getDay() !== 6) { added++; } }
            show('Envoi le ' + d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }), 'Deux jours ouvrés après l’intervention, après votre accord.');
        },
        'une-version-d-essai-separee': () => {
            const t = Array.from(form.querySelectorAll('input[name="t"]:checked')).map((b) => b.value);
            if (t.includes('paiement') || t.includes('donnees')) { show('Obligatoire', 'L’application touche des paiements ou des données de clients : une version d’essai séparée avant toute modification.'); return; }
            show(t.includes('comptes') ? 'Fortement conseillée' : 'Facultative', t.includes('comptes') ? 'Des comptes d’utilisateurs : une version d’essai évite de les bloquer par erreur.' : 'Une page d’information : une sauvegarde suffit.');
        },
        'un-prix-selon-la-quantite': () => {
            const q = Math.round(num('qty'));
            if (q < 1) { show('—', 'Indiquez une quantité.'); return; }
            const unit = q <= 10 ? 12 : (q <= 50 ? 10 : 8);
            show(money.format(q * unit), q + ' × ' + money.format(unit) + ' : le palier ' + (q <= 10 ? 'de 1 à 10' : (q <= 50 ? 'de 11 à 50' : 'au-delà de 50')) + ' s’applique à toute la commande.');
        },
        'tva-ou-franchise-sur-le-devis': () => {
            const ht = Math.round(Math.max(0, num('ht')) * 100);
            const r = form.elements.regime.value;
            if (r === 'franchise') { show(money.format(ht / 100), 'Pas de TVA. Mention imprimée : « TVA non applicable, art. 293 B du CGI ».'); return; }
            const vat = Math.round(ht * Number(r) / 100);
            show(money.format((ht + vat) / 100), 'Hors taxes : ' + money.format(ht / 100) + ' ; TVA à ' + r + ' % : ' + money.format(vat / 100) + (r === '10' ? '. Le taux de 10 % ne vaut que pour certains travaux : vérifiez avec votre comptable.' : '.'));
        },
        'une-pause-apres-six-heures': () => {
            const toMin = (v) => { const [h, m] = String(v || '00:00').split(':').map(Number); return h * 60 + m; };
            const length = toMin(form.elements.end.value) - toMin(form.elements.start.value);
            if (length <= 0) { show('—', 'L’heure de fin doit suivre l’heure de début.'); return; }
            const latest = toMin(form.elements.start.value) + 360;
            const fmt = (m) => Math.floor(m / 60) + ' h ' + String(m % 60).padStart(2, '0');
            show(length >= 360 ? 'Pause de 20 min prévue' : 'Pas de pause imposée', length >= 360 ? 'Journée de ' + fmt(length).replace(' 00', '') + ' : la pause est placée au plus tard à ' + fmt(latest - 20) + '.' : 'La journée fait moins de six heures.');
        },
        'temps-passe-au-quart-d-heure': () => {
            const toMin = (v) => { const [h, m] = String(v || '00:00').split(':').map(Number); return h * 60 + m; };
            const spent = toMin(form.elements.end.value) - toMin(form.elements.start.value);
            if (spent <= 0) { show('—', 'L’heure de départ doit suivre l’heure d’arrivée.'); return; }
            const billed = Math.max(30, Math.ceil(spent / 15) * 15);
            show(Math.floor(billed / 60) + ' h ' + String(billed % 60).padStart(2, '0') + ' facturées', 'Temps passé : ' + spent + ' min ; minimum 30 min, puis chaque quart d’heure entamé.');
        },
        'contrat-d-entretien-a-renouveler': () => {
            const end = form.elements.end.value;
            if (!end) { show('—', 'Choisissez la date de fin du contrat.'); return; }
            const d = new Date(end + 'T12:00:00'); d.setDate(d.getDate() - 30);
            show('Rappel le ' + d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }), 'Trente jours avant la fin : la proposition de renouvellement est préparée, et vous validez.');
        },
        'les-tests-avant-chaque-modification': () => {
            const total = Math.max(0, Math.round(num('total')));
            const failed = Math.min(total, Math.max(0, Math.round(num('failed'))));
            if (total === 0) { show('Aucun test', 'On commence par écrire des tests : c’est le premier point d’un diagnostic.'); return; }
            show(failed ? 'Mise en ligne bloquée' : 'Mise en ligne possible', failed ? failed + ' test' + (failed > 1 ? 's' : '') + ' en échec sur ' + total + ' : on corrige d’abord, ou on revient en arrière.' : 'Les ' + total + ' tests réussissent.');
        },
    };

    const run = demos[box.getAttribute('data-playable-demo')];
    if (!run) {
        return;
    }
    form.addEventListener('input', run);
    form.addEventListener('change', run);
    form.addEventListener('submit', (event) => { event.preventDefault(); run(); });
    form.querySelectorAll('input[type="date"]').forEach((field) => {
        const day = new Date();
        day.setDate(day.getDate() + (Number(field.getAttribute('data-offset')) || 0));
        field.value = day.getFullYear() + '-' + String(day.getMonth() + 1).padStart(2, '0') + '-' + String(day.getDate()).padStart(2, '0');
    });
    run();
}());
