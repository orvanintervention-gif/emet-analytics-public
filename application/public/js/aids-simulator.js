/* Le simulateur d'aides au numérique : il trie les aides relevées sur leurs sources, sans jamais conclure à l'éligibilité.
   Rien n'est envoyé ni enregistré. Tout est affiché en texte (textContent) ; les liens viennent de nos propres données. */
(function () {
    'use strict';

    const form = document.querySelector('[data-aids-form]');
    const dataNode = document.querySelector('[data-aids-data]');
    if (!form || !dataNode) {
        return;
    }
    const data = JSON.parse(dataNode.textContent);
    const result = document.querySelector('[data-aids-result]');
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };

    function card(aid, sizeUnknown) {
        const article = el('article', 'content-card digital-aid');
        article.append(el('p', 'digital-aid-area', aid.area + ' · ' + aid.kind), el('h3', '', aid.name));
        [['Ce que la source décrit : ', aid.what], ['Montant : ', aid.amount], ['Pour qui : ', aid.who]].forEach(([label, text]) => {
            const p = el('p');
            p.append(el('strong', '', label), document.createTextNode(text));
            article.append(p);
        });
        if (aid.note) {
            const p = el('p');
            p.append(el('strong', '', 'À savoir : '), document.createTextNode(aid.note));
            article.append(p);
        }
        if (sizeUnknown) {
            article.append(el('p', 'aids-check', 'La source ne donne pas de plafond de salariés chiffré : vérifiez les conditions.'));
        }
        const sources = el('p', 'digital-aid-sources', 'Source : ');
        aid.sources.forEach((source, index) => {
            const a = el('a', '', source.label + ' ↗');
            a.href = source.url;
            a.target = '_blank';
            a.rel = 'noopener';
            if (index > 0) { sources.append(document.createTextNode(' · ')); }
            sources.append(a);
        });
        article.append(sources);
        return article;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const region = form.elements.region.value;
        const employees = Number(form.elements.employees.value);
        const kinds = Array.from(form.querySelectorAll('input[name="kind"]:checked')).map((box) => box.value);
        const error = form.querySelector('[data-aids-error]');
        const missing = [];
        if (!region) { missing.push('votre Région'); }
        if (!employees) { missing.push('votre nombre de salariés'); }
        if (!kinds.length) { missing.push('au moins un type d’aide'); }
        if (missing.length) {
            error.textContent = 'Indiquez ' + missing.join(', ') + '.';
            error.hidden = false;
            (region ? (employees ? form.querySelector('input[name="kind"]') : form.elements.employees) : form.elements.region).focus();
            return;
        }
        error.hidden = true;

        const matches = data.aids.filter((aid) => (aid.area === region || aid.area === 'Toute la France')
            && kinds.includes(aid.kind)
            && (aid.max_employees === null || employees <= aid.max_employees));
        const list = result.querySelector('[data-aids-list]');
        list.replaceChildren();
        matches.forEach((aid) => list.append(card(aid, aid.max_employees === null)));
        result.querySelector('[data-aids-none]').hidden = matches.length > 0;
        result.querySelector('[data-aids-summary]').textContent = matches.length
            ? matches.length + ' aide' + (matches.length > 1 ? 's' : '') + ' à regarder. Ce n’est pas une réponse d’éligibilité : relisez chaque source, et c’est l’organisme qui décide.'
            : 'Aucune aide relevée ne correspond à ces réponses.';
        result.hidden = false;
        result.querySelector('#aids-result-title').focus();
    });
}());
