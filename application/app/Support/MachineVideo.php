<?php

namespace App\Support;

/**
 * La vidéo « La machine du cerveau » (validée par Sasha le 30/11/2026), une seule source pour /la-machine,
 * /particuliers et l'encart de l'accueil.
 *
 * Le récapitulatif reprend la narration et le montage réels (narration, timeline et compte rendu du montage) :
 * aucun chiffre qui ne soit dit ou affiché dans la vidéo. Il est dans le HTML, car les moteurs et les IA
 * qui lisent le site ne regardent pas la vidéo.
 */
final class MachineVideo
{
    public const BASENAME = 'la-machine-du-cerveau-emet-analytics';

    public const TITLE = 'La machine du cerveau : l’environnement de travail du fondateur d’ÉMET Analytics';

    public const DESCRIPTION = 'Filmé en direct sur l’ordinateur de Sasha Bellalou, fondateur d’ÉMET Analytics. Un cerveau (Claude, d’Anthropic) pilote des agents IA de trois fournisseurs : Antigravity (Google), Codex (OpenAI) et des agents Claude. On montre ce qui est possible, pour les particuliers comme pour les professionnels.';

    public const UPLOAD_DATE = '2026-11-30';

    /** 182,4 secondes. */
    public const DURATION_ISO = 'PT3M2S';

    public const DURATION_LABEL = '3 min 02';

    /** @return array{mp4: string, webm: string, poster: string, poster_webp: string, vtt: string} */
    public static function files(): array
    {
        return [
            'mp4' => asset('videos/'.self::BASENAME.'.mp4'),
            'webm' => asset('videos/'.self::BASENAME.'.webm'),
            'poster' => asset('images/'.self::BASENAME.'.jpg'),
            'poster_webp' => asset('images/'.self::BASENAME.'.webp'),
            'vtt' => asset('videos/'.self::BASENAME.'.vtt'),
        ];
    }

    /** @return list<array{time: string, title: string, text: string}> */
    public static function scenes(): array
    {
        return [
            ['time' => '0:00', 'title' => 'Un cerveau, des agents, trois fournisseurs d’IA', 'text' => 'La vidéo s’ouvre sur l’écran de l’ordinateur de Sasha Bellalou, avec plusieurs fenêtres d’agents au travail. Le titre annonce : « Un cerveau. Des agents. Trois fournisseurs d’IA. » Un bandeau reste affiché : « Aucun humain au clavier · piloté et filmé par une seule IA ».'],
            ['time' => '0:05', 'title' => 'Le cerveau se présente', 'text' => 'Une voix générée par IA explique que c’est le cerveau qui parle : il est issu de Claude, d’Anthropic. Ce ne sont pas des captures d’un humain montées ensemble : une seule IA a lancé elle-même la capture vidéo et pilote ses agents en direct, sans que Sasha ni aucun humain ne touche au clavier. Le cerveau fait des bilans à Sasha et l’alerte dès qu’une décision importante doit être traitée par lui. Une carte liste ce qu’il pilote : recherches sur Internet, marketing, codage, sécurité, montage vidéo et coordination d’autres IA. Sa fenêtre de pilotage reste à droite de l’écran, et la vidéo est filmée en direct le 30 novembre 2026.'],
            ['time' => '0:47', 'title' => 'Un ordre donné à Antigravity : une mise en ligne', 'text' => 'Le cerveau confie une mise en ligne à Antigravity, l’agent de Google. On voit Antigravity faire son plan, vérifier son travail, puis mettre en ligne. Le cerveau le laisse travailler et passe à la suite.'],
            ['time' => '0:57', 'title' => 'Codex dépose une offre à 790 €', 'text' => 'Codex, l’agent d’OpenAI, surveille la plateforme Codeur. Personne ne lui a demandé de postuler : il fonctionne par réveils automatiques, toutes les quelques minutes ou toutes les heures selon la mission. À chaque réveil, il vérifie Codeur, analyse les projets et agit. À l’écran, il vient de déposer une offre à 790 € : son cinquième dépôt de la journée.'],
            ['time' => '1:17', 'title' => 'Les agents Claude dans Chrome', 'text' => 'Le marketing passe par le navigateur Chrome : le bandeau visible à l’écran indique qu’un agent Claude travaille. Le même principe vaut pour LinkedIn, ComeUp, Malt et Facebook : chaque plateforme a son agent sur réveil automatique, qui vérifie et agit plusieurs fois par jour, sans intervention humaine.'],
            ['time' => '1:37', 'title' => 'ChatGPT, l’IA personnelle de Sasha', 'text' => 'Pour tout ce qui touche à Sasha lui-même, le cerveau consulte ChatGPT, l’IA personnelle de Sasha. L’idée dite dans la vidéo : une entreprise doit aussi refléter la personnalité de celui qui la dirige.'],
            ['time' => '1:48', 'title' => 'A+ chez Mozilla et chez Security Headers', 'text' => 'Tout ce travail doit être vérifié. Le cerveau fait analyser le site par des outils indépendants. Résultat affiché à l’écran : A+ chez Mozilla (Observatory), puis A+ chez Security Headers.'],
            ['time' => '2:00', 'title' => 'Le parcours d’ORVAN, sans commande', 'text' => 'On ouvre ORVAN, la plateforme de services de Sasha, en ligne. Le client choisit sa prestation et le prix s’affiche avant de valider (30 € dans l’exemple filmé). Le cerveau s’arrête là : aucune commande n’est passée.'],
            ['time' => '2:14', 'title' => 'Martha vérifie ses sources', 'text' => 'Martha est l’application de gestion que Sasha construit. Sur une entreprise fictive, elle vérifie ses sources, et quand il manque une donnée, elle le dit au lieu d’inventer.'],
            ['time' => '2:27', 'title' => 'La mise en ligne d’Antigravity, terminée', 'text' => 'Retour sur l’ordre donné au début : la mise en ligne confiée à Antigravity est terminée. On ouvre la page « ORVAN en chiffres » du site ÉMET : la ligne qui affiche la note A+ est en ligne, mise en ligne par Antigravity.'],
            ['time' => '2:34', 'title' => 'Le dépôt de preuves', 'text' => 'On ouvre le dépôt public de preuves techniques d’ÉMET. Le message est simple : tout ce qui est montré est vérifiable publiquement, en un clic.'],
            ['time' => '2:39', 'title' => 'La phrase de fin', 'text' => 'Le cerveau conclut : « Tout ce que vous avez vu, aucun humain ne l’a cliqué : c’est moi, le cerveau, qui l’ai piloté en direct. Sasha et moi, ce n’est pas une alliance d’hier. » Le carton final dit : « Pas nouveaux dans l’informatique. Nouveaux dans la vente d’informatique. Pour les entreprises et les particuliers. » et affiche emet-analytics.com.'],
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
