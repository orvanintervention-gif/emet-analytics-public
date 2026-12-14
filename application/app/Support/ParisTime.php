<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use DateTimeZone;

/**
 * Heures de Paris : un seul libellé pour le formulaire, la gestion et les e-mails,
 * et un choix explicite de l'instant quand une heure de Paris existe deux fois ou n'existe pas.
 *
 * - Heure répétée (nuit du passage à l'heure d'hiver) : le libellé précise toujours
 *   « (heure d'été) » ou « (heure d'hiver) », même si une seule des deux occurrences est en jeu.
 * - Heure inexistante (saut du passage à l'heure d'été) : l'instant retenu est celui du saut.
 */
class ParisTime
{
    public const TIMEZONE = 'Europe/Paris';

    /** Date et heure de Paris saisies dans la gestion (champ « datetime-local ») : « 2026-10-25T02:30 ». */
    public const LOCAL_INPUT_PATTERN = '/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2}(?::\d{2})?)$/';

    /** Libellé à l'heure de Paris ; pendant l'heure répétée, l'occurrence est précisée. */
    public static function format(CarbonInterface $instant, string $format = 'd/m/Y à H\hi'): string
    {
        $local = CarbonImmutable::instance($instant)->setTimezone(self::TIMEZONE);
        $label = $local->format($format);

        if (self::isRepeatedHour($instant)) {
            $label .= $local->isDST() ? ' (heure d’été)' : ' (heure d’hiver)';
        }

        return $label;
    }

    /**
     * Date et heure de Paris en toutes lettres pour un e-mail, par exemple « mardi 1 décembre 2026 à 10 h 30 ».
     * Pendant l'heure répétée de l'automne, l'occurrence est précisée : « … à 2 h 30 (heure d'été) ».
     */
    public static function longFormat(CarbonInterface $instant): string
    {
        $local = CarbonImmutable::instance($instant)->setTimezone(self::TIMEZONE)->locale('fr');
        $day = $local->day === 1 ? '1er' : (string) $local->day;
        $label = $local->isoFormat('dddd').' '.$day.' '.$local->isoFormat('MMMM YYYY').' à '.$local->format('G').' h '.$local->format('i');

        if (self::isRepeatedHour($instant)) {
            $label .= $local->isDST() ? ' (heure d’été)' : ' (heure d’hiver)';
        }

        return $label;
    }

    /** Vrai si l'heure de Paris affichée pour cet instant existe deux fois ce jour-là. */
    public static function isRepeatedHour(CarbonInterface $instant): bool
    {
        $timestamp = $instant->getTimestamp();
        $label = self::localString($timestamp);

        return self::localString($timestamp - 3600) === $label || self::localString($timestamp + 3600) === $label;
    }

    /**
     * Instant UTC d'une heure de Paris (« 09:00 » ou « 09:00:00 ») pour un jour de Paris.
     *
     * - Heure répétée : $occurrence = 'first' (heure d'été) ou 'last' (heure d'hiver), choisi explicitement.
     * - Heure inexistante : l'instant du saut (par exemple 03 h 00, heure d'été, soit 01:00 UTC le 28/03/2027).
     */
    public static function instantFor(CarbonImmutable $localDay, string $time, string $occurrence = 'first'): CarbonImmutable
    {
        $time = self::normalizeTime($time);

        if ($time === null) {
            throw new \InvalidArgumentException('Heure de Paris invalide : HH:MM ou HH:MM:SS attendu, de 00:00:00 à 23:59:59.');
        }

        if (! in_array($occurrence, ['first', 'last'], true)) {
            throw new \InvalidArgumentException('Occurrence attendue : « first » ou « last ».');
        }

        $day = $localDay->setTimezone(self::TIMEZONE)->format('Y-m-d');
        $requested = $day.' '.$time;
        $guess = CarbonImmutable::createFromFormat('Y-m-d H:i:s', $requested, self::TIMEZONE)->getTimestamp();

        // Toutes les heures UTC qui s'affichent exactement comme l'heure demandée (0, 1 ou 2).
        $matches = array_values(array_filter(
            [$guess - 3600, $guess, $guess + 3600],
            fn (int $timestamp): bool => self::localString($timestamp, 'Y-m-d H:i:s') === $requested,
        ));
        sort($matches);

        if ($matches !== []) {
            $timestamp = $occurrence === 'last' ? end($matches) : $matches[0];

            return CarbonImmutable::createFromTimestamp($timestamp, 'UTC');
        }

        // Heure inexistante : seulement si un vrai saut en avant (passage à l'heure d'été) l'a fait disparaître.
        // Le premier élément de getTransitions() décrit l'état au début de la plage : ce n'est pas un saut.
        $begin = $guess - 2 * 3600;
        $transitions = (new DateTimeZone(self::TIMEZONE))->getTransitions($begin, $guess + 2 * 3600);

        for ($i = 1, $count = count($transitions); $i < $count; $i++) {
            $jump = $transitions[$i];
            $before = $transitions[$i - 1];

            if ($jump['ts'] <= $begin || $jump['offset'] <= $before['offset']) {
                continue;
            }

            // Heures absentes de l'horloge : de l'heure du saut (ancien décalage) inclus à la nouvelle heure exclue.
            $gapStart = gmdate('Y-m-d H:i:s', $jump['ts'] + $before['offset']);
            $gapEnd = gmdate('Y-m-d H:i:s', $jump['ts'] + $jump['offset']);

            if ($requested >= $gapStart && $requested < $gapEnd) {
                return CarbonImmutable::createFromTimestamp($jump['ts'], 'UTC');
            }
        }

        throw new \InvalidArgumentException("Heure de Paris introuvable ce jour-là : {$requested}.");
    }

    /**
     * Heure « HH:MM » ou « HH:MM:SS » complétée en « HH:MM:SS », ou null si une composante est hors bornes
     * (heures 00 à 23, minutes et secondes 00 à 59).
     */
    public static function normalizeTime(string $time): ?string
    {
        if (preg_match('/^(\d{2}):(\d{2})(?::(\d{2}))?$/', $time, $parts) !== 1) {
            return null;
        }

        [$hour, $minute, $second] = [(int) $parts[1], (int) $parts[2], (int) ($parts[3] ?? 0)];

        if ($hour > 23 || $minute > 59 || $second > 59) {
            return null;
        }

        return sprintf('%02d:%02d:%02d', $hour, $minute, $second);
    }

    /**
     * Vrai si la valeur est une date et heure de Paris valide au format de la gestion : date réelle
     * (pas de 31 février) et heure dans les bornes. Ne dit rien de l'existence de l'heure ce jour-là.
     */
    public static function isValidLocalInput(mixed $value): bool
    {
        if (! is_string($value) || preg_match(self::LOCAL_INPUT_PATTERN, $value, $parts) !== 1) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $parts[1]));

        return checkdate($month, $day, $year) && self::normalizeTime($parts[2]) !== null;
    }

    /**
     * Instant UTC d'une date et heure de Paris saisie dans la gestion (« 2026-10-25T02:30 »).
     * Même règle que pour les horaires : $occurrence choisit explicitement l'occurrence d'une heure répétée,
     * et une heure inexistante est ramenée à l'instant du saut.
     */
    public static function fromLocalInput(string $value, string $occurrence = 'first'): CarbonImmutable
    {
        if (! self::isValidLocalInput($value) || preg_match(self::LOCAL_INPUT_PATTERN, $value, $parts) !== 1) {
            throw new \InvalidArgumentException('Date et heure de Paris attendues au format AAAA-MM-JJTHH:MM, avec une date et une heure réelles.');
        }

        return self::instantFor(CarbonImmutable::parse($parts[1], self::TIMEZONE), $parts[2], $occurrence);
    }

    private static function localString(int $timestamp, string $format = 'Y-m-d H:i'): string
    {
        return CarbonImmutable::createFromTimestamp($timestamp, self::TIMEZONE)->format($format);
    }
}
