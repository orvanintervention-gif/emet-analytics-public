<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Fermeture hebdomadaire, règle dure : du vendredi 14 h au samedi soir (jusqu'à dimanche 0 h), heure de Paris.
 *
 * C'est un choix d'organisation fixe : la règle n'est PAS un réglage. Aucun horaire saisi dans la gestion, aucun horaire de
 * repli et aucune confirmation ne peut la contourner. Elle est appliquée dans le calcul commun des conflits
 * (AppointmentConflicts::conflicts), qui sert à l'affichage, à l'enregistrement et à la confirmation.
 */
final class WeeklyClosure
{
    public const STARTS = 'vendredi 14 h';

    public const ENDS = 'samedi soir';

    private const START_TIME = '14:00';

    /** Vrai si l'intervalle [début, fin[ touche la fermeture, même d'une minute. */
    public static function overlaps(CarbonInterface $start, CarbonInterface $end): bool
    {
        $start = CarbonImmutable::instance($start)->utc();
        $end = CarbonImmutable::instance($end)->utc();
        // On examine chaque vendredi de Paris qui peut toucher l'intervalle (deux jours avant son début suffisent).
        $day = CarbonImmutable::instance($start)->setTimezone(ParisTime::TIMEZONE)->subDays(2)->startOfDay();
        $last = CarbonImmutable::instance($end)->setTimezone(ParisTime::TIMEZONE)->startOfDay();

        for (; $day->lte($last); $day = $day->addDay()) {
            if (! $day->isFriday()) {
                continue;
            }

            [$closureStart, $closureEnd] = self::window($day);

            if ($start->lt($closureEnd) && $end->gt($closureStart)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Début et fin (UTC) de la fermeture qui commence le vendredi de Paris donné.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public static function window(CarbonInterface $friday): array
    {
        $localFriday = CarbonImmutable::create($friday->year, $friday->month, $friday->day, 0, 0, 0, ParisTime::TIMEZONE);

        return [
            ParisTime::instantFor($localFriday, self::START_TIME),
            $localFriday->addDays(2)->utc(), // dimanche 0 h, heure de Paris
        ];
    }
}
