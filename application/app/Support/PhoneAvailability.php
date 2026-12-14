<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class PhoneAvailability
{
    /** @var list<string> */
    private const DAYS = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    /** @param array<int|string, array{enabled?: bool, start?: string|null, end?: string|null}> $schedule */
    public function statusMessage(array $schedule, ?CarbonImmutable $now = null): string
    {
        $now = ($now ?? CarbonImmutable::now('Europe/Paris'))->setTimezone('Europe/Paris');
        $today = $schedule[$now->dayOfWeek] ?? [];

        if ($this->isValidWindow($today)) {
            $opening = $this->atTime($now, $today['start']);
            $closing = $this->atTime($now, $today['end']);

            if ($now->greaterThanOrEqualTo($opening) && $now->lessThan($closing)) {
                return 'Téléphone disponible aujourd’hui jusqu’à '.$closing->format('H\hi').'.';
            }
        }

        $nextOpening = $this->nextOpening($schedule, $now);

        if ($nextOpening === null) {
            return 'Les horaires téléphoniques restent à confirmer. Vous pouvez demander un rappel ou envoyer un message.';
        }

        return 'Téléphone fermé. Prochaine ouverture : '.$nextOpening.'. Vous pouvez demander un rappel ou envoyer un message.';
    }

    /** @param array<int|string, array{enabled?: bool, start?: string|null, end?: string|null}> $schedule
     * @return list<string>
     */
    public function hours(array $schedule): array
    {
        $hours = [];

        foreach (self::DAYS as $day => $label) {
            $window = $schedule[$day] ?? [];
            $hours[] = $label.' : '.($this->isValidWindow($window) ? $window['start'].'–'.$window['end'] : 'fermé');
        }

        return $hours;
    }

    /** @param array{enabled?: bool, start?: string|null, end?: string|null} $window */
    private function isValidWindow(array $window): bool
    {
        return ($window['enabled'] ?? false)
            && is_string($window['start'] ?? null)
            && is_string($window['end'] ?? null)
            && preg_match('/^\d{2}:\d{2}$/', $window['start']) === 1
            && preg_match('/^\d{2}:\d{2}$/', $window['end']) === 1
            && $window['start'] < $window['end'];
    }

    /** @param array{enabled?: bool, start?: string|null, end?: string|null} $window */
    private function nextOpening(array $schedule, CarbonImmutable $now): ?string
    {
        foreach (range(0, 7) as $offset) {
            $date = $now->addDays($offset);
            $window = $schedule[$date->dayOfWeek] ?? [];

            if (! $this->isValidWindow($window)) {
                continue;
            }

            $opening = $this->atTime($date, $window['start']);

            if ($opening->greaterThan($now)) {
                $day = $offset === 0 ? 'aujourd’hui' : ($offset === 1 ? 'demain' : self::DAYS[$date->dayOfWeek]);

                return $day.' à '.$opening->format('H\hi');
            }
        }

        return null;
    }

    private function atTime(CarbonImmutable $date, string $time): CarbonImmutable
    {
        [$hour, $minute] = array_map('intval', explode(':', $time));

        return $date->setTime($hour, $minute);
    }
}
