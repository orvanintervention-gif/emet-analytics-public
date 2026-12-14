<?php

namespace App\Actions;

use App\Support\ParisTime;
use Carbon\CarbonImmutable;

/**
 * Créneaux d'un jour selon les horaires réglés dans la gestion.
 *
 * - Le jour est celui de Paris : ses deux minuits sont calculés à Paris, puis convertis chacun en UTC.
 * - Une borne horaire qui n'existe pas (le saut du passage à l'heure d'été) est ramenée à l'instant du saut.
 * - Les conflits et les pauses passent par AppointmentConflicts, le même calcul que l'enregistrement
 *   et la confirmation dans la gestion.
 * - Chaque créneau a pour valeur un instant UTC ; le libellé reste l'heure de Paris.
 */
class AvailableAppointmentSlots
{
    public const LOCAL_TIMEZONE = 'Europe/Paris';

    public function __construct(
        private AppointmentConflicts $conflicts,
    ) {}

    /** @return list<array{value: string, label: string, starts_at: CarbonImmutable}> */
    public function forDate(CarbonImmutable $localDate, string $channel, int $durationMinutes): array
    {
        $localDay = self::localDay($localDate);
        $rules = $this->conflicts->rules($channel, $localDay->dayOfWeek);

        if ($rules->isEmpty()) {
            return [];
        }

        $busy = $this->conflicts->busyBetween($localDay->utc(), $localDay->addDay()->utc());

        /** @var array<string, CarbonImmutable> $starts */
        $starts = [];

        foreach ($rules as $rule) {
            $windowStart = self::localInstant($localDay, (string) $rule->starts_at);
            $windowEnd = self::localInstant($localDay, (string) $rule->ends_at, 'last');
            $latestStart = $windowEnd->subMinutes($durationMinutes);
            $stepMinutes = max(15, min(30, (int) $rule->duration_minutes));
            $earliest = CarbonImmutable::now('UTC')->addMinutes(max((int) $rule->minimum_notice_minutes, self::minimumNoticeMinutes()));

            // Les pas sont des minutes réelles (UTC) : l'heure répétée de l'automne donne bien deux créneaux distincts.
            for ($slotStart = $windowStart; $slotStart->lte($latestStart); $slotStart = $slotStart->addMinutes($stepMinutes)) {
                if ($slotStart->lt($earliest)) {
                    continue;
                }

                $slotEnd = $slotStart->addMinutes($durationMinutes);
                $buffer = $this->conflicts->bufferFor($slotStart, $slotEnd, $channel);

                if (! $this->conflicts->conflicts($slotStart, $slotEnd, $buffer, $busy)) {
                    $starts[self::slotValue($slotStart)] = $slotStart;
                }
            }
        }

        ksort($starts);

        return self::labelled(array_values($starts));
    }

    /** Le délai minimal réglé (config emet.appointment_min_notice_hours), en minutes ; jamais négatif. */
    public static function minimumNoticeMinutes(): int
    {
        return max(0, (int) config('emet.appointment_min_notice_hours', 24)) * 60;
    }

    /** Minuit (heure de Paris) du jour de Paris qui contient cette date. */
    public static function localDay(CarbonImmutable $date): CarbonImmutable
    {
        $local = $date->setTimezone(self::LOCAL_TIMEZONE);

        return CarbonImmutable::create($local->year, $local->month, $local->day, 0, 0, 0, self::LOCAL_TIMEZONE);
    }

    /**
     * Instant UTC d'une heure de Paris pour un jour de Paris (voir App\Support\ParisTime::instantFor).
     * Une ouverture retient la première occurrence d'une heure répétée, une fermeture la dernière :
     * la plage couvre tout ce que l'horloge de Paris affiche entre ses deux bornes.
     */
    public static function localInstant(CarbonImmutable $localDay, string $time, string $occurrence = 'first'): CarbonImmutable
    {
        return ParisTime::instantFor(self::localDay($localDay), $time, $occurrence);
    }

    /** Valeur d'un créneau : l'instant UTC, par exemple « 2026-12-01T09:30Z ». */
    public static function slotValue(CarbonImmutable $instant): string
    {
        return $instant->utc()->format('Y-m-d\TH:i').'Z';
    }

    /**
     * Créneaux avec leur libellé à l'heure de Paris. Pendant l'heure répétée de l'automne, le libellé précise
     * toujours « heure d'été » ou « heure d'hiver », même si un seul des deux créneaux reste proposé.
     *
     * @param  list<CarbonImmutable>  $instants
     * @return list<array{value: string, label: string, starts_at: CarbonImmutable}>
     */
    public static function labelled(array $instants): array
    {
        return array_map(fn (CarbonImmutable $instant): array => [
            'value' => self::slotValue($instant),
            'label' => ParisTime::format($instant, 'H\hi'),
            'starts_at' => $instant->utc(),
        ], $instants);
    }
}
