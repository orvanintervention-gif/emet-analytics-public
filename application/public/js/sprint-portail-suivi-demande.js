/* Sprint, application 5 : le portail « où en est ma demande ? ».
   Données fictives ; rien n'est envoyé ni enregistré. Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="portail-suivi-demande"]');
    if (!app) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const data = JSON.parse($('[data-sprint-data]').textContent);
    const steps = data.steps;
    const PLANNED = steps.findIndex((s) => s.key === 'planifiee');
    let index = 0;
    const thread = [{ from: 'entreprise', text: 'Bonjour, nous avons bien reçu votre demande.' }];
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    const clean = (value, max) => String(value || '').replace(/[\u0000-\u0009\u000b-\u001f<>]/g, '').trim().slice(0, max);

    /* Trois dates proposées : les trois prochains jours, hors vendredi et week-end. */
    const dates = [];
    const cursor = new Date();
    while (dates.length < 3) {
        cursor.setDate(cursor.getDate() + 1);
        if (cursor.getDay() !== 0 && cursor.getDay() !== 5 && cursor.getDay() !== 6) {
            dates.push(cursor.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }) + ', 9 h');
        }
    }
    let plannedDate = dates[0];

    function renderClient() {
        $('[data-ref]').textContent = 'Demande ' + data.reference;
        $('[data-request]').textContent = data.request;
        const list = $('[data-steps]');
        list.replaceChildren();
        steps.forEach((step, i) => {
            const li = el('li', i < index ? 'is-done' : (i === index ? 'is-current' : ''), step.label);
            if (i === index) { li.setAttribute('aria-current', 'step'); }
            list.append(li);
        });
        $('[data-now]').textContent = steps[index].client;
        const date = $('[data-date]');
        date.hidden = index < PLANNED;
        date.textContent = 'Intervention prévue : ' + plannedDate + '.';
        const box = $('[data-thread]');
        box.replaceChildren();
        thread.forEach((m) => {
            const li = el('li', 'from-' + m.from);
            li.append(el('small', '', m.from === 'client' ? 'Vous' : 'Entreprise exemple'), el('span', '', m.text));
            box.append(li);
        });
    }

    function renderTeam() {
        $('[data-next]').disabled = index >= steps.length - 1;
        $('[data-back]').disabled = index === 0;
        $('[data-plan]').hidden = index < PLANNED;
        const inbox = $('[data-inbox]');
        inbox.replaceChildren();
        const questions = thread.filter((m) => m.from === 'client' && !m.answered);
        if (!questions.length) {
            inbox.append(el('li', 'sprint-empty', 'Aucune question en attente.'));
        }
        questions.forEach((q) => {
            const li = el('li');
            li.append(el('p', '', '« ' + q.text + ' »'));
            const replies = el('div', 'sprint-route-controls');
            data.quickReplies.forEach((reply) => {
                const b = el('button', 'button button-outline button-small', reply);
                b.type = 'button';
                b.addEventListener('click', () => {
                    q.answered = true;
                    thread.push({ from: 'entreprise', text: reply });
                    render();
                    say('Réponse envoyée au client (démonstration : rien ne part).');
                });
                replies.append(b);
            });
            li.append(replies);
            inbox.append(li);
        });
    }

    function render() {
        renderClient();
        renderTeam();
    }

    function say(text) {
        const status = $('[data-team-status]');
        status.textContent = text;
        status.focus();
    }

    const select = $('[data-plan-date]');
    dates.forEach((d) => {
        const option = el('option', '', d);
        option.value = d;
        select.append(option);
    });
    select.addEventListener('change', () => { plannedDate = select.value; render(); say('Date mise à jour : le client la voit aussitôt.'); });

    $('[data-next]').addEventListener('click', () => {
        index = Math.min(steps.length - 1, index + 1);
        render();
        say('Étape « ' + steps[index].label + ' » : le client la voit aussitôt.');
    });
    $('[data-back]').addEventListener('click', () => {
        index = Math.max(0, index - 1);
        render();
        say('Retour à l’étape « ' + steps[index].label + ' ».');
    });

    $('[data-ask]').addEventListener('submit', (event) => {
        event.preventDefault();
        const field = event.currentTarget.elements.question;
        const text = clean(field.value, 300);
        const error = $('[data-ask-error]');
        if (text.length < 3) {
            error.textContent = 'Écrivez votre question (3 caractères au moins).';
            error.hidden = false;
            field.setAttribute('aria-invalid', 'true');
            field.focus();
            return;
        }
        error.hidden = true;
        field.removeAttribute('aria-invalid');
        thread.push({ from: 'client', text });
        field.value = '';
        render();
        say('Nouvelle question du client : elle arrive de votre côté.');
    });

    render();
}());
