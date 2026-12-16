# ÉMET Analytics — code source du site

[![Tests](https://github.com/sasha-bellalou/emet-analytics-public/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/sasha-bellalou/emet-analytics-public/actions/workflows/tests.yml)

Ce dépôt contient le code de l’application qui fait tourner le site **https://emet-analytics.com** :
le site public d’ÉMET Analytics (studio d’ingénierie logicielle) et son espace de gestion privé.

Auteur : Sasha Bellalou, architecte de systèmes d’IA · fondateur d’ÉMET Analytics ([sa page](https://emet-analytics.com/sasha-bellalou)).

Le code est publié pour être lu : il montre la façon de construire, de tester et de sécuriser une application
web réelle, en production. Tous droits réservés, lecture autorisée : voir le fichier [LICENSE](LICENSE).

---

## Ce que fait l’application

**Côté public**

- les pages du site (offres, tarifs, réalisations, méthode, pages légales), entièrement rendues côté serveur ;
- les formulaires de demande (projet, devis à comparer, demande de rappel), avec pièces jointes contrôlées ;
- une prise de rendez-vous avec créneaux calculés côté serveur (horaires, préavis, fermeture hebdomadaire,
  conflits), désactivable par un simple réglage ;
- un assistant de discussion relié à un modèle d’IA (désactivé tant qu’aucune clé n’est fournie),
  avec transmission de la conversation à l’équipe seulement après accord explicite du visiteur ;
- des démonstrations interactives (exemples « jouables », simulateurs, baromètre).

**Côté gestion (`/gestion`, réservé aux administrateurs)**

- tableau de bord, prospects, demandes, devis reçus, rendez-vous, tâches ;
- réglages : horaires d’appel, zones, solutions et offres, règles d’estimation, mentions légales ;
- journal d’activité (chaque action d’administration est tracée, l’adresse IP n’est gardée que sous forme d’empreinte) ;
- téléchargement des pièces jointes, stockées hors du dossier public.

**Tâches planifiées**

- nouvel essai des e-mails en échec (toutes les 5 minutes) ;
- rappel la veille d’un rendez-vous confirmé ;
- purge des dossiers arrivés au terme de leur durée de conservation (si elle est activée).

---

## Architecture

Application **Laravel 13** (PHP 8.3 ou plus), base **SQLite** en local (MySQL possible en production),
pages en **Blade**, styles et scripts écrits à la main (CSS et JavaScript sans framework), sans étape de compilation
obligatoire.

```
application/
├── app/
│   ├── Actions/            Règles métier isolées : enregistrer une demande, réserver un créneau,
│   │                       calculer les créneaux libres et les conflits, estimer un projet
│   ├── Console/Commands/   Création du premier administrateur, purge, relance des e-mails, rappels
│   ├── Http/
│   │   ├── Controllers/    Site public, demandes, assistant, gestion
│   │   ├── Middleware/     En-têtes de sécurité (CSP avec jeton à usage unique), anti-iframe, accès admin
│   │   └── Requests/       Validation de chaque formulaire (types, tailles, champ piège anti-robot)
│   ├── Mail/               E-mail d’accusé de réception et de notification
│   ├── Models/             Prospects, demandes, rendez-vous, disponibilités, offres, journal…
│   ├── Services/           Envoi des notifications (file d’attente en base + nouvelles tentatives),
│   │                       assistants IA (public et gestion)
│   └── Support/            Contenus structurés des pages, heure de Paris, numéros de téléphone, tarifs
├── config/emet.php         Tous les réglages propres au site (lus depuis l’environnement)
├── database/               Migrations, données de départ (fictives), fabriques
├── public/                 Point d’entrée, CSS, JavaScript, images, polices, vidéo
├── resources/views/        Gabarits Blade (site, gestion, e-mails)
├── routes/                 Routes web et tâches planifiées
└── tests/                  Tests PHPUnit (Feature et Unit) et un test JavaScript (node:test)
```

Quelques choix notables :

- **Sécurité des pages** : politique de contenu (CSP) stricte avec un jeton par page et `strict-dynamic`,
  protection contre l’intégration dans un autre site, `nosniff`, politique de référent et de permissions.
- **Formulaires** : jeton CSRF de Laravel, validation côté serveur de chaque champ, champ piège invisible,
  limites d’envoi par adresse IP et par adresse e-mail, pièces jointes limitées en type et en taille,
  stockées sous un nom aléatoire.
- **Gestion** : connexion limitée en nombre d’essais, session régénérée à la connexion, accès réservé aux comptes
  administrateurs, chaque action tracée.
- **E-mails** : jamais envoyés directement depuis la requête ; ils passent par une file en base, avec
  nouvelles tentatives et blocage des envois qui ne correspondent plus à l’état réel (par exemple un rendez-vous annulé).
- **Données personnelles** : durées de conservation réglables et purge automatique ; l’assistant de gestion masque
  noms, e-mails et téléphones avant tout envoi à un service d’IA, et ne l’utilise que si ce partage est autorisé.

Le code d’un ancien espace de démonstration (« Lab ») est conservé dans le dépôt ; ses adresses redirigent
aujourd’hui vers une autre page du site.

---

## Lancer l’application en local

Prérequis : PHP 8.3 ou plus (extensions `pdo_sqlite`, `mbstring`, `intl`, `fileinfo`), Composer.

```bash
cd application
cp .env.example .env                 # sous Windows : copy .env.example .env
touch database/database.sqlite       # sous Windows : type nul > database\database.sqlite
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Le site est alors sur http://127.0.0.1:8000. En local, les e-mails ne partent pas : ils sont écrits dans
`storage/logs/laravel.log`.

Pour ouvrir la gestion, créer d’abord un administrateur (le mot de passe est demandé de façon masquée) :

```bash
php artisan app:create-initial-admin
```

puis se connecter sur http://127.0.0.1:8000/gestion/connexion.

L’assistant IA reste désactivé tant que `EMET_ASSISTANT_ENABLED` et `EMET_OPENAI_API_KEY` ne sont pas renseignés
dans `.env` (fichier jamais versionné).

---

## Lancer les tests

```bash
cd application
php artisan test                      # suite PHPUnit complète, base SQLite en mémoire
node --test tests/js/lab-core.test.mjs
```

Les tests n’utilisent jamais de vraie base ni de vrai envoi : base SQLite en mémoire, e-mails gardés en mémoire,
aucun appel réel à un service d’IA (sans clé, l’assistant ne contacte rien ; les réponses sont simulées
quand un test en a besoin).

---

## Ce qui a été volontairement retiré de cette version publique

- les fichiers d’environnement et tout secret (clés, mots de passe, accès au serveur) ;
- les notes de travail internes, comptes rendus, consignes et suivis de mise en ligne ;
- les scripts et notes de déploiement propres à l’hébergement réel (chemins, comptes, serveurs) ;
- les réglages des outils d’assistance au développement ;
- les bases de données, sauvegardes et journaux ;
- l’historique git d’origine (ce dépôt part d’un seul commit) ;
- un ancien prototype statique, remplacé par cette application.

Toutes les personnes, entreprises, adresses e-mail et numéros présents dans les tests et les données
de départ sont fictifs.

---

## Comment ce code a été construit

Conception, architecture, décisions et vérification : **Sasha Bellalou**.
Le code a été écrit avec trois agents d'IA de programmation, orchestrés et relus par lui :
**Claude** (Anthropic), **Codex** (OpenAI) et **Antigravity** (Google).
