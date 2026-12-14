/* Le duel des ressaisies : le même devis, à la main puis avec l'application, chronométré.
   Seuls les temps du joueur sont affichés. Rien n'est envoyé ni enregistré. Le lien de partage garde le nom et les
   deux temps après le « # » (jamais envoyé au serveur) ; une carte ouverte depuis un lien est annoncée « non vérifiée ».
   Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="duel"]');
    const core = window.EmetLabCore;
    if (!app || !core) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const nameInput = document.getElementById('duel-name');
    const timers = { 1: null, 2: null };
    const times = { 1: null, 2: null };
    let tick = null;

    const cleanName = (value) => Array.from(core.cleanBrandName(value).normalize('NFKC')
        .replace(/[ᅟᅠㅤﾠ]/g, '')
        .replace(/[^\p{L}\p{M}\p{N} &'’.,()\-]/gu, '')
        .replace(/(\p{M}{2})\p{M}+/gu, '$1')
        .replace(/\s+/g, ' ').trim()).slice(0, 40).join('').trim();
    const norm = (value) => String(value || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/\s+/g, ' ').trim();
    const duration = (seconds) => (seconds >= 60 ? Math.floor(seconds / 60) + ' min ' + String(seconds % 60).padStart(2, '0') + ' s' : seconds + ' s');
    const brand = () => cleanName(nameInput.value) || 'Entreprise exemple';

    function start(round) {
        if (timers[round] !== null || times[round] !== null) {
            return;
        }
        timers[round] = performance.now();
        clearInterval(tick);
        tick = setInterval(() => {
            $('[data-timer="' + round + '"]').textContent = Math.floor((performance.now() - timers[round]) / 1000) + ' s';
        }, 250);
    }

    function stop(round) {
        clearInterval(tick);
        times[round] = Math.max(1, Math.round((performance.now() - timers[round]) / 1000));
        $('[data-timer="' + round + '"]').textContent = duration(times[round]);
    }

    function link() {
        const params = new URLSearchParams();
        if (cleanName(nameInput.value)) {
            params.set('nom', cleanName(nameInput.value));
        }
        params.set('main', String(times[1]));
        params.set('app', String(times[2]));
        return window.location.origin + window.location.pathname + '#' + params.toString();
    }

    function showCard(name, manual, auto, text) {
        $('[data-card-brand]').textContent = name;
        $('[data-card-manual]').textContent = duration(manual);
        $('[data-card-app]').textContent = duration(auto);
        $('[data-result-text]').textContent = text;
        $('[data-result]').hidden = false;
    }

    nameInput.addEventListener('input', () => {
        $('[data-duel-brand]').textContent = brand();
        if (times[2] !== null) {
            $('[data-card-brand]').textContent = brand();
            $('[data-duel-link]').value = link();
        }
    });

    const manual = $('[data-manual]');
    manual.addEventListener('input', () => start(1));
    manual.addEventListener('submit', (event) => {
        event.preventDefault();
        start(1);
        const f = manual.elements;
        const wrong = [];
        if (!norm(f.client.value).includes('boulangerie')) { wrong.push(['client', 'le client']); }
        if (norm(f.city.value) !== 'ville b') { wrong.push(['city', 'la ville']); }
        if (f.task.value !== 'entretien') { wrong.push(['task', 'la prestation']); }
        if (Number(f.qty.value) !== 2) { wrong.push(['qty', 'le nombre de machines']); }
        if (Number(f.km.value) !== 18) { wrong.push(['km', 'la distance']); }
        Array.from(manual.querySelectorAll('input, select')).forEach((field) => field.removeAttribute('aria-invalid'));
        const error = $('[data-manual-error]');
        if (wrong.length) {
            wrong.forEach(([name]) => f[name].setAttribute('aria-invalid', 'true'));
            error.textContent = 'À corriger : ' + wrong.map(([, label]) => label).join(', ') + '. Le chronomètre continue.';
            error.hidden = false;
            f[wrong[0][0]].focus();
            return;
        }
        error.hidden = true;
        stop(1);
        Array.from(manual.elements).forEach((field) => { field.disabled = true; });
        $('[data-round="2"]').hidden = false;
        $('#duel-round-2').focus();
        start(2);
    });

    $('[data-auto-validate]').addEventListener('click', () => {
        if (!$('[data-auto-check]').checked) {
            $('[data-auto-check]').focus();
            return;
        }
        stop(2);
        $('[data-auto-validate]').disabled = true;
        const saved = times[1] - times[2];
        showCard(brand(), times[1], times[2], 'Vous avez mis ' + duration(times[1]) + ' à la main et ' + duration(times[2]) + ' avec l’application' + (saved > 0 ? ', soit ' + duration(saved) + ' de moins sur ce seul devis.' : '.'));
        $('[data-duel-link]').value = link();
        $('#duel-result-title').focus();
    });

    $('[data-duel-copy]').addEventListener('click', () => {
        const field = $('[data-duel-link]');
        const done = () => { $('[data-duel-status]').textContent = 'Lien copié.'; };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(field.value).then(done, () => { field.select(); $('[data-duel-status]').textContent = 'Copiez le lien sélectionné.'; });
        } else {
            field.select();
            $('[data-duel-status]').textContent = 'Copiez le lien sélectionné.';
        }
    });

    $('[data-duel-again]').addEventListener('click', () => window.location.assign(window.location.pathname));

    /* Un autre lien de carte collé dans la même page : on recharge pour l'afficher proprement. */
    window.addEventListener('hashchange', () => {
        if (/(^|&)main=/.test(window.location.hash.slice(1))) {
            window.location.reload();
        }
    });

    /* Une carte ouverte depuis un lien partagé : elle s'affiche, annoncée « non vérifiée ». */
    if (window.location.hash.length > 1) {
        const params = new URLSearchParams(window.location.hash.slice(1));
        const manualTime = parseInt(params.get('main'), 10);
        const autoTime = parseInt(params.get('app'), 10);
        if (manualTime >= 1 && manualTime <= 3600 && autoTime >= 1 && autoTime <= 3600) {
            showCard(cleanName(params.get('nom') || '') || 'Un joueur', manualTime, autoTime, 'Temps d’un joueur, non vérifiés par ÉMET.');
            app.querySelector('.sprint-duel-result [for="duel-link"]').hidden = true;
            $('[data-duel-link]').hidden = true;
            $('[data-duel-copy]').hidden = true;
            document.querySelector('[data-duel-shared]').hidden = false;
        }
    }
}());
