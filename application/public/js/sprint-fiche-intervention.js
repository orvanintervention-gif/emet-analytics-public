/* Sprint, application 6 : la fiche d'intervention sur téléphone, avec le compte rendu.
   Données fictives ; aucune photo réelle ; rien n'est envoyé ni enregistré. Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="fiche-intervention"]');
    if (!app) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const data = JSON.parse($('[data-sprint-data]').textContent);
    const m = data.mission;
    const state = { started: null, finished: null, photos: 0 };
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    const clean = (value, max) => String(value || '').replace(/[\u0000-\u0009\u000b-\u001f<>]/g, '').trim().slice(0, max);
    const time = (d) => d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });

    $('[data-ref]').textContent = m.ref;
    $('[data-client]').textContent = m.client;
    $('[data-place]').textContent = m.task + ' · ' + m.place;
    $('[data-notes]').textContent = 'Consignes : ' + m.notes;

    const boxes = data.checklist.map((item, i) => {
        const label = el('label', 'sprint-check');
        const box = document.createElement('input');
        box.type = 'checkbox';
        box.id = 'sprint-check-' + i;
        label.append(box, el('span', '', item.label + (item.required ? '' : ' (facultatif)')));
        $('[data-checklist]').append(label);
        return { box, item };
    });

    $('[data-start]').addEventListener('click', () => {
        state.started = new Date();
        $('[data-start]').hidden = true;
        $('[data-check-box]').disabled = false;
        ['[data-report-notes]', '[data-photo]', '[data-signer]', '[data-finish]'].forEach((s) => { $(s).disabled = false; });
        $('[data-state]').textContent = 'En cours depuis ' + time(state.started);
        boxes[0].box.focus();
    });

    $('[data-photo]').addEventListener('click', () => {
        if (state.photos >= 3) {
            return;
        }
        state.photos += 1;
        $('[data-photos]').append(el('li', 'sprint-photo', 'Photo ' + state.photos + ' (exemple)'));
        $('[data-photo]').disabled = state.photos >= 3;
    });

    $('[data-finish]').addEventListener('click', () => {
        const error = $('[data-error]');
        const missing = boxes.filter((b) => b.item.required && !b.box.checked);
        const signer = clean($('[data-signer]').value, 60);
        if (missing.length) {
            error.textContent = 'Il reste ' + missing.length + ' point' + (missing.length > 1 ? 's' : '') + ' obligatoire' + (missing.length > 1 ? 's' : '') + ' à cocher : ' + missing.map((b) => b.item.label.toLowerCase()).join(', ') + '.';
            error.hidden = false;
            missing[0].box.focus();
            return;
        }
        if (signer.length < 2) {
            error.textContent = 'Indiquez le nom du client qui valide l’intervention.';
            error.hidden = false;
            $('[data-signer]').setAttribute('aria-invalid', 'true');
            $('[data-signer]').focus();
            return;
        }
        error.hidden = true;
        $('[data-signer]').removeAttribute('aria-invalid');
        state.finished = new Date();
        $('[data-state]').textContent = 'Terminée';
        app.querySelectorAll('.sprint-phone-screen input, .sprint-phone-screen textarea, .sprint-phone-screen button').forEach((node) => { node.disabled = true; });

        const report = $('[data-report]');
        report.replaceChildren();
        const minutes = Math.max(1, Math.round((state.finished - state.started) / 60000));
        const facts = el('dl', 'sprint-facts');
        [['Intervention', m.ref + ' · ' + m.task], ['Client', m.client + ' · ' + m.place], ['Horaires', time(state.started) + ' → ' + time(state.finished) + ' (' + minutes + ' min)'], ['Validé par', signer], ['Photos', state.photos ? state.photos + ' (exemples)' : 'aucune']].forEach(([k, v]) => {
            const row = el('div');
            row.append(el('dt', '', k), el('dd', '', v));
            facts.append(row);
        });
        const done = el('ul', 'sprint-field-done');
        boxes.forEach((b) => done.append(el('li', b.box.checked ? 'is-ok' : 'is-skipped', (b.box.checked ? 'Fait : ' : 'Non fait : ') + b.item.label)));
        const notes = clean($('[data-report-notes]').value, 500);
        report.append(facts, done, el('p', '', 'Constat : ' + (notes || 'rien à signaler.')), el('p', 'sprint-small', 'Le compte rendu est prêt à être envoyé au client et à servir pour la facture. Démonstration : rien n’est envoyé.'));
        report.setAttribute('tabindex', '-1');
        report.focus();
    });
}());
