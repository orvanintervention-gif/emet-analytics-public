<?php

namespace App\Support;

/**
 * La page « Sasha Bellalou » (plan 154, actions S2 et S3, 15/12/2026).
 *
 * Règles du cerveau :
 * - la formule d'identité est la même partout, ÉMET Analytics y figure toujours (décision de Sasha du 15/12) ;
 * - les chiffres viennent uniquement de CHIFFRES_VERIFIES.md, avec leur date de comptage ;
 * - aucun nom de client ni de fournisseur de données ;
 * - les profils liés sont ceux qu'un visiteur peut ouvrir sans compte (le profil Crème de la Crème est fermé au public).
 */
final class FounderProfile
{
    public const NAME = 'Sasha Bellalou';

    public const JOB_TITLE = 'Architecte de systèmes d’IA';

    public const JOB_TITLE_EN = 'AI systems architect';

    public const FORMULA = 'Sasha Bellalou, architecte de systèmes d’IA · fondateur d’ÉMET Analytics';

    public const FORMULA_EN = 'Sasha Bellalou, AI systems architect · founder of ÉMET Analytics';

    public const UPDATED_AT = '2026-12-15';

    public const UPDATED_LABEL = '15/12/2026';

    public const GITHUB = 'https://github.com/sasha-bellalou';

    public const PUBLIC_CODE = 'https://github.com/sasha-bellalou/emet-analytics-public';

    public const PROOFS = 'https://github.com/sasha-bellalou/preuves-techniques';

    public const COMPANY_LINKEDIN = 'https://www.linkedin.com/company/emet-analytics/';

    /** @return list<array{label: string, url: string, text: string}> */
    public static function profiles(): array
    {
        return [
            ['label' => 'GitHub', 'url' => self::GITHUB, 'text' => 'le code public de ce site et le dépôt de preuves techniques'],
            ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/sasha-bellalou-56b7b839a/', 'text' => 'le profil professionnel'],
            ['label' => 'LinkedIn · ÉMET Analytics', 'url' => self::COMPANY_LINKEDIN, 'text' => 'la page de l’entreprise'],
            ['label' => 'Malt', 'url' => 'https://www.malt.fr/profile/sashabellalou', 'text' => 'le profil de freelance'],
        ];
    }

    /** @return list<string> */
    public static function sameAs(): array
    {
        return array_values(array_map(
            fn (array $profile): string => $profile['url'],
            array_filter(self::profiles(), fn (array $profile): bool => ! str_contains($profile['url'], '/company/')),
        ));
    }

    /** @return array<string, mixed> */
    public static function organizationReference(): array
    {
        return [
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => 'ÉMET Analytics',
            'url' => url('/'),
        ];
    }

    /** @return array<string, mixed> */
    public static function personReference(): array
    {
        return [
            '@type' => 'Person',
            '@id' => route('pages.sasha').'#person',
            'name' => self::NAME,
            'url' => route('pages.sasha'),
        ];
    }

    /** Les données structurées de la page : une page de profil dont le sujet est la personne. @return array<string, mixed> */
    public static function jsonLd(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => route('pages.sasha'),
            'name' => self::FORMULA,
            'inLanguage' => 'fr-FR',
            'dateCreated' => self::UPDATED_AT,
            'dateModified' => self::UPDATED_AT,
            'mainEntity' => [
                ...self::personReference(),
                'jobTitle' => self::JOB_TITLE,
                'description' => 'Architecte de systèmes d’IA et fondateur d’ÉMET Analytics. Il conçoit des systèmes d’IA pour les entreprises et les fait construire par une équipe d’agents IA de trois fournisseurs (Anthropic, OpenAI, Google), qui se relisent entre eux sous des règles écrites.',
                'worksFor' => [...self::organizationReference(), 'founder' => ['@id' => route('pages.sasha').'#person']],
                'knowsAbout' => ['Architecture de systèmes d’IA', 'Orchestration d’agents IA', 'Agents IA', 'Applications métier', 'Laravel', 'Node.js', 'TypeScript', 'Python', 'Claude Code', 'Codex'],
                'sameAs' => self::sameAs(),
            ],
        ];
    }
}
