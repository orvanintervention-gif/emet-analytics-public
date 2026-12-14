<?php

namespace App\Actions;

use App\Models\AvailabilityRule;
use App\Support\PublicSettings;
use Carbon\CarbonImmutable;
use Throwable;

/**
 * Règle unique des rendez-vous publics (30 minutes, visioconférence ou téléphone).
 *
 * Les mêmes créneaux servent à l'affichage (upcoming) et à l'enregistrement (isBookable),
 * pour un mode donné : un créneau n'est réservable que s'il figure dans la liste
 * proposée au visiteur pour ce mode.
 *
 * Disponibilités : si des horaires sont réglés dans la gestion pour ce mode, ils font foi ;
 * sinon, les horaires publiés du site s'appliquent.
 *
 * Heures : la valeur d'un créneau est un instant UTC (« 2026-12-01T09:30Z ») ; son libellé est
 * l'heure de Paris. Le formulaire (GET) et l'enregistrement (POST) vérifient donc le même instant,
 * y compris pendant l'heure répétée de la nuit du passage à l'heure d'hiver.
 */
class PublicAppointmentSlots
{
    public const DURATION_MINUTES = 30;

    public const CHANNELS = ['remote', 'phone'];

    public const BUSINESS_DAYS = 10;

    private const LOCAL_TIMEZONE = AvailableAppointmentSlots::LOCAL_TIMEZONE;

    public function __construct(
        private AvailableAppointmentSlots $availableSlots,
        private AppointmentConflicts $conflicts,
        private PublicSettings $publicSettings,
    ) {}

    /** Lit une valeur de créneau « AAAA-MM-JJTHH:MMZ » (instant UTC), ou null si elle est invalide. */
    public static function parseSlot(mixed $value): ?CarbonImmutable
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}Z$/', $value) !== 1) {
            return null;
        }

        try {
            $date = CarbonImmutable::createFromFormat('Y-m-d\TH:i\Z', $value, 'UTC');
        } catch (Throwable) {
            return null;
        }

        // Refuse les dates qui « débordent » (31 février, 25 h…).
        return $date instanceof CarbonImmutable && AvailableAppointmentSlots::slotValue($date) === $value ? $date->startOfMinute() : null;
    }

    /** Valeur du créneau qui commence à cet instant. */
    public static function slotValue(CarbonImmutable $instant): string
    {
        return AvailableAppointmentSlots::slotValue($instant);
    }

    public static function isChannel(mixed $channel): bool
    {
        return is_string($channel) && in_array($channel, self::CHANNELS, true);
    }

    /**
     * Modes proposés au public (config emet.public_appointment_channels), dans l'ordre de CHANNELS.
     *
     * @return list<string>
     */
    public static function publicChannels(): array
    {
        $configured = (array) config('emet.public_appointment_channels', ['phone']);
        $channels = array_values(array_intersect(self::CHANNELS, $configured));

        return $channels !== [] ? $channels : ['phone'];
    }

    /**
     * Créneau affiché grisé « Indisponible » : choix stable (le même créneau reste grisé à chaque visite), fondé sur
     * la valeur du créneau. Ce n'est pas une réservation : le créneau n'est simplement pas proposé.
     */
    public static function isShownUnavailable(string $value): bool
    {
        $percent = max(0, min(90, (int) config('emet.appointment_unavailable_percent', 35)));

        return $percent > 0 && (crc32('emet-creneau|'.$value) % 100) < $percent;
    }

    public function isBookable(mixed $value, mixed $channel): bool
    {
        $start = self::parseSlot($value);

        if ($start === null || ! in_array($channel, self::publicChannels(), true)) {
            return false;
        }

        $localDate = $start->setTimezone(self::LOCAL_TIMEZONE)->format('Y-m-d');

        foreach ($this->upcoming($channel) as $day) {
            if ($day['date'] === $localDate) {
                // Seuls les créneaux proposés (non grisés) se réservent.
                $offered = array_filter($day['slots'], fn (array $slot): bool => $slot['available']);

                return in_array($value, array_column($offered, 'value'), true);
            }
        }

        return false;
    }

    /** @return list<array{date: string, label: string, slots: list<array{value: string, label: string, starts_at: CarbonImmutable}>}> */
    public function upcoming(string $channel, int $businessDays = self::BUSINESS_DAYS): array
    {
        if (! self::isChannel($channel)) {
            return [];
        }

        $hasRulesForChannel = AvailabilityRule::query()->where('is_active', true)->where('channel', $channel)->exists();
        $publishedChannel = $channel;
        $schedule = (array) ($this->publicSettings->all()['phone_schedule'] ?? config('emet.phone_schedule'));
        $day = CarbonImmutable::now(self::LOCAL_TIMEZONE)->startOfDay();
        $days = [];

        for ($checked = 0; count($days) < $businessDays && $checked < 31; $checked++, $day = $day->addDay()) {
            $slots = $hasRulesForChannel
                ? $this->availableSlots->forDate($day, $channel, self::DURATION_MINUTES)
                : $this->fromPhoneSchedule($day, $schedule[$day->dayOfWeek] ?? null, $publishedChannel);

            if ($slots !== []) {
                $slots = self::markUnavailable($slots);
                $days[] = [
                    'date' => $day->format('Y-m-d'),
                    'label' => ucfirst($day->locale('fr')->isoFormat('dddd D MMMM')),
                    'slots' => $slots,
                ];
            }
        }

        return $days;
    }

    /**
     * Ajoute « available » à chaque créneau : une partie est grisée (isShownUnavailable), mais une journée garde
     * toujours au moins un créneau libre, pour que le visiteur trouve toujours où réserver.
     *
     * @param  list<array{value: string, label: string, starts_at: CarbonImmutable}>  $slots
     * @return list<array{value: string, label: string, starts_at: CarbonImmutable, available: bool}>
     */
    private static function markUnavailable(array $slots): array
    {
        $marked = array_map(fn (array $slot): array => $slot + ['available' => ! self::isShownUnavailable($slot['value'])], $slots);

        if (! in_array(true, array_column($marked, 'available'), true)) {
            $marked[0]['available'] = true;
        }

        return $marked;
    }

    /**
     * @param  array{enabled?: bool, start?: ?string, end?: ?string}|null  $hours
     * @return list<array{value: string, label: string, starts_at: CarbonImmutable}>
     */
    private function fromPhoneSchedule(CarbonImmutable $day, ?array $hours, string $channel): array
    {
        if (! ($hours['enabled'] ?? false) || blank($hours['start'] ?? null) || blank($hours['end'] ?? null)) {
            return [];
        }

        // Mêmes bornes que les horaires réglés : deux minuits de Paris, et une heure qui tombe dans le saut
        // du passage à l'heure d'été est ramenée à l'instant du saut.
        $localDay = AvailableAppointmentSlots::localDay($day);
        $windowStart = AvailableAppointmentSlots::localInstant($localDay, (string) $hours['start']);
        $latestStart = AvailableAppointmentSlots::localInstant($localDay, (string) $hours['end'], 'last')->subMinutes(self::DURATION_MINUTES);
        // Même délai minimal que les horaires réglés (config emet.appointment_min_notice_hours).
        $earliest = CarbonImmutable::now('UTC')->addMinutes(AvailableAppointmentSlots::minimumNoticeMinutes());
        $busy = $this->conflicts->busyBetween($localDay->utc(), $localDay->addDay()->utc());

        $starts = [];

        for ($start = $windowStart; $start->lte($latestStart); $start = $start->addMinutes(self::DURATION_MINUTES)) {
            if ($start->lt($earliest)) {
                continue;
            }

            $end = $start->addMinutes(self::DURATION_MINUTES);

            // Même calcul de conflit que l'enregistrement et la confirmation.
            if (! $this->conflicts->conflicts($start, $end, $this->conflicts->bufferFor($start, $end, $channel), $busy)) {
                $starts[] = $start;
            }
        }

        return AvailableAppointmentSlots::labelled($starts);
    }
}
