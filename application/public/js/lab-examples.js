/*
 * ÉMET Lab : la galerie des 20 exemples, en mode manuel.
 * Tout se passe dans le navigateur : rien n'est envoyé au serveur.
 * Le texte est toujours inséré avec textContent (jamais en HTML).
 */
(function () {
    'use strict';

    const core = window.EmetLabCore;
    if (!core) {
        return;
    }

    const $ = (root, selector) => root.querySelector(selector);
    const $$ = (root, selector) => Array.from(root.querySelectorAll(selector));
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    };
    const readJson = (script) => {
        try {
            return script ? JSON.parse(script.textContent) : null;
        } catch (error) {
            return null;
        }
    };

    /* ---------- Un exemple ---------- */

    function initExample(card) {
        const example = readJson($(card, 'script[data-lab-example-data]'));
        const app = $(card, '[data-lab-example-app]');
        const stepsList = $(card, '[data-lab-example-steps]');
        if (!example || !app) {
            return;
        }
        let state = core.exampleStart(example);

        function render() {
            app.replaceChildren();

            const head = el('div', 'lab-example-head');
            head.append(el('span', 'lab-example-name', example.title));
            head.append(el('span', 'lab-status', state.status));
            app.append(head);

            if (state.fields.length) {
                const list = el('dl', 'lab-example-fields');
                state.fields.forEach((field) => {
                    const row = el('div');
                    row.append(el('dt', '', field.label), el('dd', '', field.value));
                    list.append(row);
                });
                app.append(list);
            }

            if (state.lines.length) {
                const table = el('ul', 'lab-price-lines lab-example-lines');
                state.lines.forEach((line) => {
                    const item = el('li');
                    item.append(el('span', '', line.qty + ' × ' + line.label), el('span', '', core.formatEuros(line.qty * line.unitCents / 100)));
                    table.append(item);
                });
                app.append(table);
                const total = el('p', 'lab-example-total');
                total.append(el('span', '', 'Total HT'), el('strong', '', core.formatEuros(core.exampleTotalCents(state.lines) / 100)));
                app.append(total);
            }

            if (state.counter !== null && example.counter) {
                const counter = el('p', 'lab-example-counter');
                counter.append(el('span', '', example.counter.label), el('strong', '', state.counter + ' ' + example.counter.unit));
                app.append(counter);
                const alert = core.exampleCounterAlert(example, state);
                if (alert) {
                    app.append(el('p', 'lab-example-alert', alert));
                }
            }

            if (state.log.length) {
                const log = el('ol', 'lab-example-log');
                state.log.forEach((entry) => log.append(el('li', '', entry)));
                app.append(log);
            }

            const actions = el('div', 'lab-example-actions');
            const next = core.nextExampleAction(example, state);
            if (next) {
                const button = el('button', 'button button-gold button-small', next);
                button.type = 'button';
                button.addEventListener('click', () => {
                    state = core.applyExampleStep(example, state);
                    render();
                    const nextButton = $(app, '.lab-example-actions .button-gold');
                    (nextButton || $(app, '.lab-example-actions .button-outline'))?.focus();
                });
                actions.append(button);
            } else {
                actions.append(el('p', 'lab-example-done', 'Exemple terminé.'));
            }
            if (state.index > 0) {
                const reset = el('button', 'button button-outline button-small', 'Recommencer');
                reset.type = 'button';
                reset.addEventListener('click', () => {
                    state = core.exampleStart(example);
                    render();
                    // Le focus revient sur la première action, pour recommencer au clavier sans chercher.
                    $(app, '.lab-example-actions .button-gold')?.focus();
                });
                actions.append(reset);
            }
            app.append(actions);

            if (stepsList) {
                $$(stepsList, 'li').forEach((item, index) => item.classList.toggle('is-done', index < state.index));
            }
        }

        app.hidden = false;
        render();
    }

    /* ---------- Le filtre par catégorie ---------- */

    function initFilter(section) {
        const filter = $(section, '[data-lab-filter]');
        const count = $(section, '[data-lab-filter-count]');
        const cards = $$(section, '[data-lab-example]');
        if (!filter || !cards.length) {
            return;
        }
        const examples = cards.map((card) => ({ slug: card.dataset.slug, category: card.dataset.category }));
        const buttons = $$(filter, '[data-category]');

        function apply(category) {
            const visible = core.filterExamples(examples, category);
            cards.forEach((card) => {
                card.hidden = !visible.includes(card.dataset.slug);
            });
            buttons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.category === category)));
            if (count) {
                count.textContent = visible.length + (visible.length > 1 ? ' exemples affichés' : ' exemple affiché');
            }
        }

        buttons.forEach((button) => button.addEventListener('click', () => apply(button.dataset.category)));
        filter.hidden = false;
        apply('tout');
    }

    $$(document, '[data-lab-examples]').forEach((section) => {
        $$(section, '[data-lab-example]').forEach(initExample);
        initFilter(section);
    });
}());
