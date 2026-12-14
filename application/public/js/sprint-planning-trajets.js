/* Sprint, application 4 : le planning anti-doublon, avec les trajets.
   Données fictives ; rien n'est envoyé ni enregistré. Tout est affiché en texte (textContent). */
(function () {
    'use strict';

    const app = document.querySelector('[data-sprint-app="planning-trajets"]');
    if (!app) {
        return;
    }
    const $ = (selector) => app.querySelector(selector);
    const data = JSON.parse($('[data-sprint-data]').textContent);
    const missions = data.missions.map((m) => ({ ...m }));
    const STEP = 15;
    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }
        return node;
    };
    const hour = (min) => Math.floor(min / 60) + ' h ' + (min % 60 ? String(min % 60).padStart(2, '0') : '');
    const label = (min) => hour(min).trim();
    const travel = (from, to) => data.travel[from][to];
    const key = (m) => m.client + '|' + m.task;
    const planned = (team) => missions.filter((m) => m.team === team).sort((a, b) => a.start - b.start);

    /* Un doublon : la même demande (même client, même prestation) déjà planifiée, ou en double dans la liste. */
    function duplicateOf(mission) {
        return missions.find((m) => m !== mission && key(m) === key(mission) && m.team !== null) || null;
    }

    /* Peut-on placer cette mission à cette heure dans la journée de cette équipe ? Sinon, pourquoi. */
    function check(mission, team, start) {
        const twin = duplicateOf(mission);
        if (twin) {
            return 'Doublon : la même demande (' + mission.client + ', ' + mission.task.toLowerCase() + ') est déjà planifiée pour ' + twin.team + ' à ' + label(twin.start) + '.';
        }
        const day = planned(team).filter((m) => m !== mission);
        const end = start + mission.duration;
        const before = day.filter((m) => m.start < start).pop();
        const after = day.find((m) => m.start >= start);
        const from = before ? before.zone : data.depot;
        const earliest = (before ? before.start + before.duration : data.dayStart) + travel(from, mission.zone);
        if (start < earliest) {
            return 'Trop tôt : il faut ' + travel(from, mission.zone) + ' min de route depuis ' + from + (before ? ' (après « ' + before.client + ' »)' : ' (départ du dépôt à 8 h)') + '. Au plus tôt : ' + label(earliest) + '.';
        }
        if (after && end + travel(mission.zone, after.zone) > after.start) {
            return 'Trop tard : la mission finirait à ' + label(end) + ', et il faut ' + travel(mission.zone, after.zone) + ' min de route pour arriver chez « ' + after.client + ' » à ' + label(after.start) + '.';
        }
        if (end > data.dayEnd) {
            return 'La journée se termine à 18 h : la mission finirait à ' + label(end) + '.';
        }
        return null;
    }

    function addedTravel(mission, team, start) {
        const day = planned(team);
        const before = day.filter((m) => m.start < start).pop();
        const after = day.find((m) => m.start >= start);
        const from = before ? before.zone : data.depot;
        const old = after ? travel(from, after.zone) : 0;
        return travel(from, mission.zone) + (after ? travel(mission.zone, after.zone) : 0) - old;
    }

    function best(mission) {
        let choice = null;
        data.teams.forEach((team) => {
            for (let start = data.dayStart; start + mission.duration <= data.dayEnd; start += STEP) {
                if (check(mission, team, start) === null) {
                    const cost = addedTravel(mission, team, start);
                    if (!choice || start < choice.start || (start === choice.start && cost < choice.cost)) {
                        choice = { team, start, cost };
                    }
                    break;
                }
            }
        });
        return choice;
    }

    function say(text, focus) {
        const message = $('[data-message]');
        message.textContent = text;
        if (focus) { message.focus(); }
    }

    function place(mission, team, start) {
        const problem = check(mission, team, start);
        if (problem) {
            say('Refusé. ' + problem, true);
            return;
        }
        mission.team = team;
        mission.start = start;
        render();
        say('« ' + mission.client + ' » placé pour ' + team + ' à ' + label(start) + '.', true);
    }

    function select(name, options, value) {
        const field = document.createElement('select');
        field.setAttribute('aria-label', name);
        options.forEach(([val, text]) => {
            const option = el('option', '', text);
            option.value = String(val);
            option.selected = String(val) === String(value);
            field.append(option);
        });
        return field;
    }

    function renderPending() {
        const list = $('[data-pending]');
        list.replaceChildren();
        const waiting = missions.filter((m) => m.team === null);
        if (!waiting.length) {
            list.append(el('li', 'sprint-empty', 'Toutes les missions sont placées.'));
            return;
        }
        const times = [];
        for (let t = data.dayStart; t < data.dayEnd; t += 30) { times.push([t, label(t)]); }
        waiting.forEach((m) => {
            const item = el('li', 'sprint-route-item');
            const head = el('p', 'sprint-route-head');
            head.append(el('strong', '', m.client), el('span', '', ' · ' + m.task + ' · ' + m.zone + ' · ' + m.duration + ' min'));
            if (duplicateOf(m) || missions.some((o) => o !== m && o.team === null && key(o) === key(m))) {
                head.append(el('span', 'sprint-badge is-late', 'Doublon probable'));
            }
            const team = select('Équipe pour ' + m.client, data.teams.map((t) => [t, t]), data.teams[0]);
            const time = select('Heure pour ' + m.client, times, 600);
            const go = el('button', 'button button-outline button-small', 'Placer');
            go.type = 'button';
            go.addEventListener('click', () => place(m, team.value, Number(time.value)));
            const auto = el('button', 'button button-gold button-small', 'Meilleur créneau');
            auto.type = 'button';
            auto.addEventListener('click', () => {
                const choice = best(m);
                if (!choice) {
                    const twin = duplicateOf(m);
                    say(twin ? 'Refusé. ' + check(m, data.teams[0], data.dayStart) : 'Aucun créneau possible demain pour « ' + m.client + ' » : la journée est pleine.', true);
                    return;
                }
                place(m, choice.team, choice.start);
            });
            const controls = el('div', 'sprint-route-controls');
            controls.append(team, time, go, auto);
            item.append(head, controls);
            list.append(item);
        });
    }

    function renderTeams() {
        const box = $('[data-teams]');
        box.replaceChildren();
        data.teams.forEach((team) => {
            const section = el('section', 'sprint-route-team');
            const day = planned(team);
            let route = 0;
            let from = data.depot;
            const list = el('ol');
            day.forEach((m) => {
                const t = travel(from, m.zone);
                route += t;
                list.append(el('li', 'sprint-route-leg', 'Route : ' + t + ' min (' + from + ' → ' + m.zone + ')'));
                const li = el('li', 'sprint-route-stop');
                li.append(el('time', '', label(m.start) + ' – ' + label(m.start + m.duration)), el('strong', '', m.client), el('span', '', m.task + ' · ' + m.zone));
                const remove = el('button', 'button button-outline button-small', 'Retirer');
                remove.type = 'button';
                remove.setAttribute('aria-label', 'Retirer « ' + m.client + ' » du planning');
                remove.addEventListener('click', () => { m.team = null; m.start = null; render(); say('« ' + m.client + ' » est revenu dans les missions à placer.', true); });
                li.append(remove);
                list.append(li);
                from = m.zone;
            });
            section.append(el('h4', '', team + ' · ' + day.length + ' mission' + (day.length > 1 ? 's' : '') + ' · ' + route + ' min de route'));
            if (!day.length) {
                list.append(el('li', 'sprint-empty', 'Aucune mission pour l’instant.'));
            }
            section.append(list);
            box.append(section);
        });
    }

    function render() {
        renderPending();
        renderTeams();
    }

    render();
}());
