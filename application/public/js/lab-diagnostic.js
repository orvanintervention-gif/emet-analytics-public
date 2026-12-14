/* Le diagnostic en 3 minutes (page du Lab et widget des partenaires).
   Aucune réponse n'est envoyée ni enregistrée : tout se calcule ici. Aucun temps gagné n'est annoncé :
   le résultat dit seulement où regarder d'abord, d'après les réponses du visiteur. Tout est affiché en texte. */
(function () {
    'use strict';

    const form = document.querySelector('[data-diagnostic]');
    const dataNode = document.querySelector('[data-diagnostic-data]');
    if (!form || !dataNode) {
        return;
    }
    const data = JSON.parse(dataNode.textContent);
    const result = document.querySelector('[data-diagnostic-result]');
    const $ = (selector) => result.querySelector(selector);
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    const DOMAINS = ['demandes', 'devis', 'planning', 'suivi', 'ressaisie', 'terrain'];

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const answers = {};
        const missing = [];
        data.questions.forEach((q, i) => {
            const checked = form.querySelector('input[name="' + q.key + '"]:checked');
            if (checked) { answers[q.key] = Number(checked.value); } else { missing.push(i + 1); }
        });
        const error = form.querySelector('[data-diagnostic-error]');
        if (missing.length) {
            error.textContent = 'Il reste ' + missing.length + ' question' + (missing.length > 1 ? 's' : '') + ' sans réponse : ' + missing.join(', ') + '.';
            error.hidden = false;
            form.querySelector('input[name="' + data.questions[missing[0] - 1].key + '"]').focus();
            return;
        }
        error.hidden = true;

        const points = DOMAINS.reduce((sum, key) => sum + answers[key], 0);
        const max = DOMAINS.length * 3;
        const weighted = points * (answers.volume >= 3 ? 1.2 : 1);
        $('[data-diagnostic-score]').textContent = points + ' points de friction sur ' + max;

        const list = $('[data-diagnostic-priorities]');
        list.replaceChildren();
        const top = DOMAINS.filter((key) => answers[key] >= 2).sort((a, b) => answers[b] - answers[a]).slice(0, 3);
        if (!top.length) {
            list.append(el('li', '', 'Vos outils tiennent déjà bien la route : gardez-les, et regardez seulement ce qui vous coûte encore du temps.'));
        }
        top.forEach((key) => {
            const advice = data.advice[key];
            const li = el('li');
            li.append(el('strong', '', advice.title + ' : '), el('span', '', advice.text + ' '));
            const link = el('a', 'inline-link', 'Essayer la démonstration');
            link.href = advice.demo;
            link.target = '_top';
            li.append(link);
            list.append(li);
        });

        const offer = answers.taille >= 3 || (answers.volume >= 4 && top.length >= 2) ? 'pro' : (top.length <= 1 && weighted < 9 ? 'outil' : 'fondateur');
        $('[data-diagnostic-offer]').textContent = data.offers[offer].title + ' : ' + data.offers[offer].text;
        $('[data-diagnostic-pricing]').href = data.links.pricing;
        $('[data-diagnostic-calculator]').href = data.links.calculator;
        form.hidden = true;
        result.hidden = false;
        $('#diagnostic-result-title').focus();
    });

    $('[data-diagnostic-again]').addEventListener('click', () => {
        form.reset();
        result.hidden = true;
        form.hidden = false;
        form.querySelector('input').focus();
    });
}());
