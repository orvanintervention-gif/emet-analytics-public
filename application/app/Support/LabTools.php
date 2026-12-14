<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Les outils publics du Lab qui ont une date de sortie (le duel des ressaisies, le diagnostic en 3 minutes).
 * Avant leur sortie, ils répondent (pour les vidéos) mais ne sont ni listés ni indexés.
 */
class LabTools
{
    private const TIMEZONE = 'Europe/Paris';

    /** @return array<string, array<string, string>> */
    public static function all(): array
    {
        return [
            'duel' => [
                'route' => 'lab.duel',
                'releases_at' => '2026-12-08 12:00:00',
                'title' => 'Le duel des ressaisies',
                'problem' => '« Recopier une demande dans mon devis, ça va vite… non ? »',
                'summary' => 'Faites le même devis deux fois : à la main, puis avec l’application. Le chronomètre compte, et vous partagez votre carte.',
                'button' => 'Lancer le duel',
            ],
            'diagnostic' => [
                'route' => 'lab.diagnostic',
                'releases_at' => '2026-12-08 12:00:00',
                'title' => 'Le diagnostic en 3 minutes',
                'problem' => '« Par où commencer pour moins ressaisir ? »',
                'summary' => 'Huit questions sur votre façon de travailler : vous voyez où vous perdez du temps et par quoi commencer. Rien n’est enregistré.',
                'button' => 'Faire le diagnostic',
            ],
            'aides' => [
                'route' => 'pages.digital-aids.simulator',
                'releases_at' => '2026-12-14 12:00:00',
                'title' => 'Le simulateur d’aides au numérique',
                'problem' => '« Existe-t-il une aide pour mon projet, dans ma Région ? »',
                'summary' => 'Trois questions : les aides relevées qui correspondent à votre Région et à votre taille, chacune avec sa source. Seul l’organisme décide.',
                'button' => 'Voir les aides à regarder',
            ],
            'barometre' => [
                'route' => 'pages.barometer',
                'releases_at' => '2026-12-17 12:00:00',
                'in_lab' => false,
                'title' => 'Anatomie d’une ressaisie',
                'problem' => '',
                'summary' => '',
                'button' => '',
            ],
        ];
    }

    public static function isReleased(string $key, ?CarbonImmutable $now = null): bool
    {
        $now ??= CarbonImmutable::now(self::TIMEZONE);

        return $now->greaterThanOrEqualTo(CarbonImmutable::parse(self::all()[$key]['releases_at'], self::TIMEZONE));
    }

    /** Les outils sortis qui se listent dans la galerie du Lab. @return array<string, array<string, mixed>> */
    public static function releasedInLab(?CarbonImmutable $now = null): array
    {
        return array_filter(self::released($now), fn (array $tool): bool => $tool['in_lab'] ?? true);
    }

    /** @return array<string, array<string, mixed>> */
    public static function released(?CarbonImmutable $now = null): array
    {
        return array_filter(self::all(), fn (array $tool, string $key): bool => self::isReleased($key, $now), ARRAY_FILTER_USE_BOTH);
    }
}
