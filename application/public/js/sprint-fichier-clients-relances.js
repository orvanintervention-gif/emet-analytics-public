/* Sprint, application 2 : le fichier clients qui prépare vos relances.
   Données fictives ; rien n'est envoyé ni enregistré. Le message est préparé avec un texte type, sans IA (simulation),
   et c'est écrit sur l'écran. Tout est affiché en texte (textContent), jamais en HTML. */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="fichier-clients-relances"]');
    if (!app) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const data = JSON.parse($('[data-sprint-data]').textContent);
    const clients = data.clients.map((c) => ({ ...c, history: c.history.map((h) => ({ ...h })) }));
    let filter = 'relance';
    let current = null;
    let nextId = 100;

    const day = (offset) => {
        const d = new Date();
        d.setDate(d.getDate() + offset);
        return d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long' });
    };
    const clean = (value, max) => String(value || '').replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, max);
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    const toFollow = (c) => c.due <= 0;

    function renderList() {
        const list = $('[data-list]');
        list.replaceChildren();
        const shown = clients.filter((c) => filter === 'tous' || toFollow(c)).sort((a, b) => a.due - b.due);
        if (!shown.length) {
            list.append(el('li', 'sprint-empty', 'Aucune relance en retard. Bravo : tout est à jour.'));
            return;
        }
        shown.forEach((c) => {
            const item = el('li');
            const button = el('button', 'sprint-crm-item' + (current === c ? ' is-active' : ''));
            button.type = 'button';
            button.setAttribute('aria-current', current === c ? 'true' : 'false');
            button.append(el('strong', '', c.name), el('span', '', c.next));
            const badge = el('span', 'sprint-badge' + (toFollow(c) ? ' is-late' : ''), c.due < 0 ? 'En retard de ' + (-c.due) + ' j' : (c.due === 0 ? 'Aujourd’hui' : 'Dans ' + c.due + ' j'));
            button.append(badge);
            button.addEventListener('click', () => { current = c; $('[data-draft]').hidden = true; renderList(); renderCard(); $('[data-card-name]').focus(); });
            item.append(button);
            list.append(item);
        });
    }

    function renderCard() {
        const name = $('[data-card-name]');
        name.setAttribute('tabindex', '-1');
        if (!current) {
            return;
        }
        name.textContent = current.name;
        $('[data-card-meta]').textContent = [current.activity, current.contact].filter(Boolean).join(' · ');
        $('[data-card-next]').textContent = 'Prochaine action : ' + current.next + ' (' + (current.due < 0 ? 'prévue le ' + day(current.due) + ', en retard' : 'le ' + day(current.due)) + ').';
        const history = $('[data-card-history]');
        history.replaceChildren();
        current.history.slice().sort((a, b) => b.days - a.days).forEach((h) => {
            const li = el('li');
            li.append(el('time', '', day(h.days)), el('span', '', h.text));
            history.append(li);
        });
        $('[data-prepare]').disabled = false;
        $('[data-status]').textContent = '';
    }

    /* La « préparation » du message : un modèle qui reprend le dernier élément de l'historique (simulation). */
    function draftFor(c) {
        const last = c.history.slice().sort((a, b) => b.days - a.days)[0];
        const quote = last && /devis (D-\d+)[^:]*: ([\d\s]+ €)/i.exec(last.text);
        const greeting = c.contact ? 'Bonjour ' + c.contact + ',' : 'Bonjour,';
        const body = quote
            ? 'Je reviens vers vous au sujet du devis ' + quote[1] + ' de ' + quote[2] + ', envoyé le ' + day(last.days) + '. Avez-vous pu le regarder ? Je peux l’ajuster si un point ne vous convient pas.'
            : (last ? 'Suite à notre dernier échange du ' + day(last.days) + ' (« ' + last.text.replace(/\.$/, '') + ' »), je reviens vers vous pour la suite.' : 'Je me permets de reprendre contact avec vous.');
        return greeting + '\n\n' + body + '\n\nBonne journée,\nEntreprise exemple';
    }

    $('[data-prepare]').addEventListener('click', () => {
        if (!current) { return; }
        $('[data-draft-text]').value = draftFor(current);
        $('[data-draft]').hidden = false;
        $('[data-status]').textContent = 'Message préparé : relisez-le, modifiez-le si besoin, puis validez.';
        $('[data-draft-text]').focus();
    });

    $('[data-cancel]').addEventListener('click', () => {
        $('[data-draft]').hidden = true;
        $('[data-status]').textContent = 'Relance annulée.';
        $('[data-status]').focus();
    });

    $('[data-validate]').addEventListener('click', () => {
        if (!current) { return; }
        const message = clean($('[data-draft-text]').value, 500);
        current.history.push({ days: 0, text: 'Relance validée : « ' + (message.length > 80 ? message.slice(0, 80) + '…' : message) + ' »' });
        current.next = 'Attendre la réponse';
        current.due = 7;
        $('[data-draft]').hidden = true;
        renderList();
        renderCard();
        $('[data-status]').textContent = 'Relance validée et notée dans l’historique. Démonstration : rien n’est envoyé.';
        $('[data-status]').focus();
    });

    app.querySelectorAll('[data-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            filter = button.getAttribute('data-filter');
            app.querySelectorAll('[data-filter]').forEach((b) => {
                const active = b === button;
                b.setAttribute('aria-pressed', String(active));
                b.classList.toggle('button-gold', active);
                b.classList.toggle('button-outline', !active);
            });
            renderList();
        });
    });

    $('[data-add]').addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const name = clean(form.elements.name.value, 60);
        const error = $('[data-add-error]');
        if (name.length < 2) {
            error.textContent = 'Indiquez le nom de l’entreprise (2 caractères au moins).';
            error.hidden = false;
            form.elements.name.setAttribute('aria-invalid', 'true');
            form.elements.name.focus();
            return;
        }
        error.hidden = true;
        form.elements.name.removeAttribute('aria-invalid');
        const client = { id: nextId++, name, activity: clean(form.elements.activity.value, 40), contact: '', history: [{ days: 0, text: 'Client ajouté.' }], next: 'Premier contact', due: 0 };
        clients.push(client);
        current = client;
        $('[data-draft]').hidden = true;
        form.reset();
        renderList();
        renderCard();
        $('[data-status]').textContent = 'Client ajouté. Il apparaît dans « À relancer » : premier contact aujourd’hui.';
    });

    renderList();
}());
