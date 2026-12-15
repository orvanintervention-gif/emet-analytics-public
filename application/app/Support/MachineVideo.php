<?php

namespace App\Support;

/**
 * La vidéo « La machine du cerveau » (nouvelle version validée par Sasha le 15/12/2026, elle remplace celle du 30/11),
 * une seule source pour /la-machine, /particuliers et l'encart de l'accueil.
 *
 * Le récapitulatif reprend la narration et le montage réels (textes de la voix et chronologie du montage v11) :
 * aucun chiffre qui ne soit dit ou affiché dans la vidéo. Il est dans le HTML, car les moteurs et les IA
 * qui lisent le site ne regardent pas la vidéo.
 */
final class MachineVideo
{
    public const BASENAME = 'la-machine-du-cerveau-emet-analytics';

    public const TITLE = 'La machine du cerveau : l’environnement de travail du fondateur d’ÉMET Analytics';

    public const DESCRIPTION = 'Filmé sur l’ordinateur de Sasha Bellalou, fondateur d’ÉMET Analytics, pendant de vrais chantiers. Un cerveau (Claude, d’Anthropic) dirige une équipe d’IA de trois fournisseurs : Néon (Google), Codex et ChatGPT (OpenAI) et des agents Claude. Elles travaillent, se contrôlent entre elles, et Sasha décide.';

    public const UPLOAD_DATE = '2026-12-15';

    /** Version des fichiers (à changer à chaque nouvelle vidéo). */
    public const VERSION = '20261215';

    /** 294 secondes. */
    public const DURATION_ISO = 'PT4M54S';

    public const DURATION_LABEL = '4 min 54';

    /** @return array{mp4: string, webm: string, poster: string, poster_webp: string, vtt: string} */
    public static function files(): array
    {
        // ?v= : les fichiers sont gardés 7 jours en cache ; changer VERSION oblige les navigateurs à prendre la nouvelle vidéo.
        $v = '?v='.self::VERSION;

        return [
            'mp4' => asset('videos/'.self::BASENAME.'.mp4').$v,
            'webm' => asset('videos/'.self::BASENAME.'.webm').$v,
            'poster' => asset('images/'.self::BASENAME.'.jpg').$v,
            'poster_webp' => asset('images/'.self::BASENAME.'.webp').$v,
            'vtt' => asset('videos/'.self::BASENAME.'.vtt').$v,
        ];
    }

    /** @return list<array{time: string, title: string, text: string}> */
    public static function scenes(): array
    {
        return [
            ['time' => '0:00', 'title' => 'Personne ne touche à cet ordinateur', 'text' => 'Sans voix, trois écrans réels : une mission d’audit arrive dans Codex, une question juridique s’écrit dans ChatGPT, l’imprimante 3D se règle seule. Le texte à l’écran : « Personne ne touche à cet ordinateur. Aucune main sur la souris. Alors… qui travaille ? »'],
            ['time' => '0:12', 'title' => 'Le cerveau se présente', 'text' => 'Une voix générée par IA : c’est le cerveau, issu de Claude, d’Anthropic. Il dirige l’équipe d’IA de Sasha Bellalou. Le badge orange à l’écran prouve qu’une IA tient la souris. Pour la vidéo, il pilote à la souris pour qu’on le voie ; au quotidien, il passe par le terminal, plus efficace, et Sasha peut se servir de son ordinateur en même temps.'],
            ['time' => '0:31', 'title' => 'Le principe : cinq preuves, rien de préparé', 'text' => 'Sasha dit ce qu’il veut, l’équipe d’IA le fait. Rien n’est préparé pour la caméra : ce sont les vrais chantiers du jour, montrés en cinq preuves.'],
            ['time' => '0:42', 'title' => 'Preuve 1 : une phrase devient un objet', 'text' => 'Sasha demande en une phrase une coque d’iPhone noire en TPU, avec le logo d’ÉMET Analytics en relief. Le cerveau dessine la coque en 3D, fait les calculs, prend la main sur l’ordinateur, règle le logiciel de l’imprimante (remplissage 40 %, motif gyroïde, durée calculée 4 h 23) et lance l’impression. Sasha jette un œil, puis récupère sa coque. « Qui a dit qu’une IA devait rester coincée dans un ordinateur ? »'],
            ['time' => '1:25', 'title' => 'Preuve 2 : une équipe, pas une seule IA', 'text' => 'Chaque IA a son métier. Néon, l’IA de Google, écrit le code : elle se fixe un plan, teste et met en ligne, et le résultat apparaît sur notre site. Dans Chrome, chaque onglet est un agent Claude qui tient nos réseaux (LinkedIn, ComeUp, Malt) : chacun se réveille seul plusieurs fois par jour, regarde et agit, pour qu’aucun message n’attende.'],
            ['time' => '1:58', 'title' => 'ChatGPT, notre juriste', 'text' => 'ChatGPT connaît Sasha et sert aussi de juriste au comité des IA. Le cerveau lui repose une vraie question, déjà tranchée pour un vrai dossier : un porteur de projet sans SIRET qui commande une application est-il consommateur ou professionnel ? Sa réponse réelle s’écrit, puis son verdict reste affiché : « Professionnel, même sans SIRET, dès lors que la finalité professionnelle est objectivement établie. Fabrication immédiate légalement possible. » C’est Sasha qui décide.'],
            ['time' => '2:28', 'title' => 'Preuve 3 : Codex audite et corrige', 'text' => 'Personne ne se corrige soi-même. Le cerveau demande à Codex, l’IA d’OpenAI, d’auditer le renforcement de sécurité du site fait le 14 décembre, et de corriger lui-même. En 25 minutes de travail réel (accélérées), Codex trouve de vrais défauts, dont une adresse e-mail mal formée qui provoquait une erreur du serveur, et livre sept corrections, chacune vérifiée automatiquement, sans toucher à la version en ligne.'],
            ['time' => '2:54', 'title' => 'Le cerveau revérifie dans le terminal', 'text' => 'Puis le cerveau revérifie le travail de Codex dans le terminal, leur vrai environnement de travail : la liste des corrections, les fichiers modifiés, puis tous les tests du site. Résultat réel affiché : 347 tests réussis, aucun échec. Avec l’accord de Sasha, ces corrections sont en ligne depuis le 15 décembre 2026. Voilà pourquoi des IA de trois entreprises travaillent ensemble : chacune voit les erreurs des autres.'],
            ['time' => '3:18', 'title' => 'Preuve 4 : A+ chez Mozilla et chez Security Headers', 'text' => 'Ne nous croyez pas sur parole : la sécurité du site est notée par des outils extérieurs. Résultat affiché : A+ chez Mozilla, puis A+ chez Security Headers, la meilleure note. Les liens sont publics : chacun peut relancer ces tests lui-même.'],
            ['time' => '3:40', 'title' => 'Preuve 5 : la nuit', 'text' => 'À 02:49, Sasha va dormir et passe la relève. Les vrais journaux de la nuit, rejoués dans le terminal : à 02:29, une erreur qui aurait mis le site en panne est arrêtée avant la mise en ligne ; à 02:57, le site est mis à jour après une copie de secours ; à 05:13, le cerveau revérifie tout, plus de 4 000 contrôles automatiques, 0 erreur. Le matin, Sasha répond deux mots : « Oui, fusionne ». Quatre minutes plus tard, c’est en ligne. L’équipe travaille, le patron décide.'],
            ['time' => '4:16', 'title' => 'Martha se présente', 'text' => 'Martha est l’application d’ÉMET. Le cerveau lui demande de se présenter : avant de répondre, elle vérifie ses sources, et sa réponse réelle reste affichée le temps de la lire.'],
            ['time' => '4:28', 'title' => 'La phrase de fin', 'text' => 'ÉMET Analytics conçoit des applications, des automatisations et des agents IA. Cet environnement, ÉMET l’installe chez ses clients : une équipe d’IA qui travaille, se vérifie, et ne dérange que pour décider. Bientôt, il sera dans Martha. Le carton final affiche emet-analytics.com.'],
        ];
    }

    public static function recapText(): string
    {
        return implode("\n", array_map(
            fn (array $scene): string => $scene['time'].' · '.$scene['title'].' : '.$scene['text'],
            self::scenes(),
        ));
    }

    /** @return array<string, mixed> */
    public static function jsonLd(string $pageUrl): array
    {
        $files = self::files();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => self::TITLE,
            'description' => self::DESCRIPTION,
            'thumbnailUrl' => [$files['poster'], $files['poster_webp']],
            'uploadDate' => self::UPLOAD_DATE,
            'duration' => self::DURATION_ISO,
            'contentUrl' => $files['mp4'],
            'encodingFormat' => 'video/mp4',
            'inLanguage' => 'fr',
            'url' => $pageUrl,
            'transcript' => self::recapText(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'ÉMET Analytics',
                'url' => url('/'),
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/emet-analytics-logo.png')],
            ],
        ];
    }
}
