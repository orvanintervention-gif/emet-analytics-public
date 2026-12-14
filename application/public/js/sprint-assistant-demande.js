/* Sprint, application 7 : l'IA prépare la fiche et le devis, vous validez.
   Le seul échange avec le serveur est l'analyse du texte (POST vers l'adresse de la page, avec le jeton CSRF).
   Rien n'est enregistré dans le navigateur. Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="assistant-demande"]');
    const root = app && app.querySelector('[data-analyze-url]');
    if (!root) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const url = root.getAttribute('data-analyze-url');
    const token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    const money = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
    const field = $('#sprint-ai-text');
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    let busy = false;

    function state(text, focus) {
        const node = $('[data-ai-state]');
        node.textContent = text;
        if (focus) { node.focus(); }
    }

    function showError(text) {
        const error = $('[data-ai-error]');
        error.textContent = text;
        error.hidden = false;
        field.setAttribute('aria-invalid', 'true');
        field.focus();
    }

    function render(result) {
        $('[data-ai-mode]').textContent = result.mode === 'ia'
            ? 'Préparé par l’IA · à valider'
            : 'Simulation sans IA (l’IA n’est pas disponible pour le moment) · à valider';
        const sheet = $('[data-ai-sheet]');
        sheet.replaceChildren();
        [['Le besoin', result.sheet.need], ['Le lieu', result.sheet.place], ['Le délai', result.sheet.delay], ['Urgent', result.sheet.urgent ? 'oui' : 'non']].forEach(([k, v]) => {
            const row = el('div');
            row.append(el('dt', '', k), el('dd', '', v));
            sheet.append(row);
        });
        const missing = $('[data-ai-missing]');
        missing.hidden = !result.sheet.missing.length;
        missing.textContent = result.sheet.missing.length ? 'À demander au client : ' + result.sheet.missing.join(', ') + '.' : '';
        const body = $('[data-ai-lines]');
        body.replaceChildren();
        result.lines.forEach((line) => {
            const row = el('tr');
            const name = el('th', '', line.label);
            name.scope = 'row';
            row.append(name, el('td', '', line.quantity + ' ' + line.unit + (line.quantity > 1 && line.unit === 'heure' ? 's' : '')), el('td', '', money.format(line.amount)));
            body.append(row);
        });
        $('[data-ai-total]').textContent = 'Total : ' + money.format(result.total);
        $('[data-ai-output]').hidden = false;
        $('[data-ai-validate]').disabled = false;
    }

    app.querySelectorAll('[data-example]').forEach((button) => {
        button.addEventListener('click', () => {
            field.value = button.getAttribute('data-example');
            field.dispatchEvent(new Event('input'));
            field.focus();
        });
    });

    field.addEventListener('input', () => {
        $('[data-count]').textContent = String(field.value.length);
    });

    $('[data-ai-form]').addEventListener('submit', (event) => {
        event.preventDefault();
        if (busy) { return; }
        const text = field.value.trim();
        if (text.length < 10) {
            showError('Écrivez au moins une phrase (10 caractères).');
            return;
        }
        $('[data-ai-error]').hidden = true;
        field.removeAttribute('aria-invalid');
        busy = true;
        $('[data-ai-submit]').disabled = true;
        state('Analyse en cours…', false);
        fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ text: text.slice(0, 800) }),
        }).then((response) => response.json().then((body) => ({ ok: response.ok, body }))).then(({ ok, body }) => {
            if (!ok) {
                const message = (body && body.error && body.error.message) || (body && body.errors && body.errors.text && body.errors.text[0]) || 'L’analyse n’a pas abouti. Réessayez dans un instant.';
                state(message, true);
                return;
            }
            render(body);
            state(body.mode === 'ia' ? 'Fiche et devis préparés par l’IA. Relisez-les, puis validez.' : 'Fiche et devis préparés par la simulation, sans IA. Relisez-les, puis validez.', true);
        }).catch(() => {
            state('L’analyse n’a pas abouti (connexion). Réessayez dans un instant.', true);
        }).finally(() => {
            busy = false;
            $('[data-ai-submit]').disabled = false;
        });
    });

    $('[data-ai-validate]').addEventListener('click', () => {
        $('[data-ai-validate]').disabled = true;
        state('Fiche et devis validés par vous. Démonstration : rien n’est envoyé au client.', true);
    });
    $('[data-ai-reject]').addEventListener('click', () => {
        state('Vous gardez la main : corrigez la demande, puis relancez la préparation.', false);
        field.focus();
    });
}());
