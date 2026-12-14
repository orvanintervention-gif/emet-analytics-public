<?php

namespace App\Actions;

use App\Models\Appointment;
use App\Models\AvailabilityBlock;
use App\Models\AvailabilityRule;
use App\Support\WeeklyClosure;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * LE calcul de conflit des rendez-vous, utilisé à l'identique :
 * - à l'affichage des créneaux (site public),
 * - à l'enregistrement d'une demande (sous verrou),
 * - à la confirmation dans la gestion (en excluant le rendez-vous confirmé).
 *
 * Pause : chaque rendez-vous porte la pause de la plage horaire qui le contient (son mode, son jour) ;
 * entre deux rendez-vous, on exige la plus grande des deux pauses. Une indisponibilité n'a pas de pause
 * propre : seule celle du créneau s'applique. Le résultat ne dépend donc pas de l'ordre des réservations.
 */
class AppointmentConflicts
{
    /** @var array<string, Collection<int, AvailabilityRule>> */
    private array $rulesCache = [];

    private ?int $maxBufferCache = null;

    /** Pause d'un créneau : la plus grande pause des plages (de ce mode et de ce jour de Paris) qui le contiennent, sinon 0. */
    public function bufferFor(CarbonImmutable $start, CarbonImmutable $end, string $channel): int
    {
        $localDay = AvailableAppointmentSlots::localDay($start);
        $buffer = 0;

        foreach ($this->rules($channel, $localDay->dayOfWeek) as $rule) {
            $windowStart = AvailableAppointmentSlots::localInstant($localDay, (string) $rule->starts_at);
            $windowEnd = AvailableAppointmentSlots::localInstant($localDay, (string) $rule->ends_at, 'last');

            if ($start->gte($windowStart) && $end->lte($windowEnd)) {
                $buffer = max($buffer, (int) $rule->buffer_minutes);
            }
        }

        return $buffer;
    }

    /**
     * Rendez-vous en attente ou confirmés, et indisponibilités, autour d'une période (élargie de la plus grande pause).
     *
     * @return list<array{starts_at: CarbonImmutable, ends_at: CarbonImmutable, buffer: int}>
     */
    public function busyBetween(CarbonImmutable $from, CarbonImmutable $to, ?int $ignoreAppointmentId = null, bool $lockForUpdate = false): array
    {
        $margin = $this->maxBuffer();
        $searchStart = $from->utc()->subMinutes($margin);
        $searchEnd = $to->utc()->addMinutes($margin);

        $appointments = Appointment::query()
            ->whereIn('status', ['pending', 'confirmed'])
            ->when($ignoreAppointmentId !== null, fn ($query) => $query->where('id', '<>', $ignoreAppointmentId))
            ->where('starts_at', '<', $searchEnd)
            ->where('ends_at', '>', $searchStart)
            ->when($lockForUpdate, fn ($query) => $query->lockForUpdate())
            ->get(['id', 'appointment_type', 'starts_at', 'ends_at']);

        $blocks = AvailabilityBlock::query()
            ->where('starts_at', '<', $searchEnd)
            ->where('ends_at', '>', $searchStart)
            ->when($lockForUpdate, fn ($query) => $query->lockForUpdate())
            ->get(['starts_at', 'ends_at']);

        $busy = [];

        foreach ($appointments as $appointment) {
            $busy[] = [
                'starts_at' => $appointment->starts_at,
                'ends_at' => $appointment->ends_at,
                'buffer' => $this->bufferFor($appointment->starts_at, $appointment->ends_at, (string) $appointment->appointment_type),
            ];
        }

        foreach ($blocks as $block) {
            $busy[] = ['starts_at' => $block->starts_at, 'ends_at' => $block->ends_at, 'buffer' => 0];
        }

        return $busy;
    }

    /** @param list<array{starts_at: CarbonImmutable, ends_at: CarbonImmutable, buffer: int}> $busy */
    public function conflicts(CarbonImmutable $start, CarbonImmutable $end, int $buffer, array $busy): bool
    {
        // Règle dure, avant tout le reste : rien du vendredi 14 h au samedi soir, quels que soient les horaires réglés.
        if (WeeklyClosure::overlaps($start, $end)) {
            return true;
        }

        foreach ($busy as $item) {
            $gap = max($buffer, $item['buffer']);

            if ($item['starts_at']->lt($end->addMinutes($gap)) && $item['ends_at']->gt($start->subMinutes($gap))) {
                return true;
            }
        }

        return false;
    }

    /** Vérification complète d'un rendez-vous (enregistrement et confirmation). */
    public function hasConflict(CarbonImmutable $start, CarbonImmutable $end, string $channel, ?int $ignoreAppointmentId = null, bool $lockForUpdate = false): bool
    {
        $busy = $this->busyBetween($start, $end, $ignoreAppointmentId, $lockForUpdate);

        return $this->conflicts($start, $end, $this->bufferFor($start, $end, $channel), $busy);
    }

    public function maxBuffer(): int
    {
        return $this->maxBufferCache ??= (int) AvailabilityRule::query()->where('is_active', true)->max('buffer_minutes');
    }

    /** @return Collection<int, AvailabilityRule> */
    public function rules(string $channel, int $weekday): Collection
    {
        return $this->rulesCache[$channel.'|'.$weekday] ??= AvailabilityRule::query()
            ->where('is_active', true)
            ->where('channel', $channel)
            ->where('weekday', $weekday)
            ->get();
    }
}
