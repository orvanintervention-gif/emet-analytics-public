<?php

namespace App\Models;

use App\Support\UtcDateTime;
use App\Support\WeeklyClosure;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'service_zone_id', 'appointment_type', 'offer_slug', 'duration_minutes', 'starts_at', 'ends_at', 'location', 'notes', 'status', 'confirmation_mode', 'reminder_attempted_at', 'reminder_sent_at'])]
class Appointment extends Model
{
    /**
     * Changements de statut permis, avant le début du rendez-vous.
     * Une demande en attente peut être confirmée, refusée ou annulée ; un rendez-vous confirmé peut seulement
     * être annulé. Un refus ou une annulation est définitif, et un statut identique est refusé (pas d'e-mail en double).
     *
     * @var array<string, list<string>>
     */
    public const STATUS_TRANSITIONS = [
        'pending' => ['confirmed', 'declined', 'cancelled'],
        'confirmed' => ['cancelled'],
    ];

    /** Libellés des actions de la gestion. */
    public const STATUS_ACTIONS = ['confirmed' => 'Confirmer', 'declined' => 'Refuser', 'cancelled' => 'Annuler'];

    /** Le mode du rendez-vous en français, pour les e-mails et la gestion (jamais « remote »). */
    public function modeLabel(): string
    {
        return match ((string) $this->appointment_type) {
            'remote' => 'en visio',
            'phone' => 'par téléphone',
            'in_person' => 'sur place',
            default => 'mode à préciser',
        };
    }

    /** Ce que le client doit prévoir selon le mode : les mêmes promesses que la page de prise de rendez-vous. */
    public function modeInstruction(): ?string
    {
        return match ((string) $this->appointment_type) {
            'remote' => 'Vous recevrez le lien de la visio par e-mail.',
            'phone' => 'Nous vous appelons au numéro que vous nous avez indiqué.',
            default => null,
        };
    }

    /** Vrai si le début du rendez-vous est atteint : son statut ne peut plus changer. */
    public function hasStarted(): bool
    {
        return $this->starts_at->lte(CarbonImmutable::now('UTC'));
    }

    /**
     * Statuts vers lesquels ce rendez-vous peut passer maintenant (vide s'il a commencé).
     *
     * @return list<string>
     */
    public function allowedStatusChanges(): array
    {
        if ($this->hasStarted()) {
            return [];
        }

        $allowed = self::STATUS_TRANSITIONS[(string) $this->status] ?? [];

        // Pendant la fermeture du vendredi 14 h au samedi soir, le serveur refuse la confirmation : on ne la propose pas.
        // Le refus et l'annulation restent possibles.
        return $this->isDuringWeeklyClosure() ? array_values(array_diff($allowed, ['confirmed'])) : $allowed;
    }

    /** Vrai si le rendez-vous touche la fermeture du vendredi 14 h au samedi soir (heure de Paris). */
    public function isDuringWeeklyClosure(): bool
    {
        return $this->starts_at !== null && $this->ends_at !== null
            && WeeklyClosure::overlaps($this->starts_at, $this->ends_at);
    }

    /** Demandes encore à traiter : en attente et pas encore commencées. */
    public function scopeAwaitingDecision(Builder $query): Builder
    {
        return $query->where('status', 'pending')->where('starts_at', '>', CarbonImmutable::now('UTC'));
    }

    protected function casts(): array
    {
        // Dates du calendrier : UTC en base, heure de Paris seulement à l'affichage.
        return ['starts_at' => UtcDateTime::class, 'ends_at' => UtcDateTime::class, 'reminder_attempted_at' => UtcDateTime::class, 'reminder_sent_at' => UtcDateTime::class];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function serviceZone(): BelongsTo
    {
        return $this->belongsTo(ServiceZone::class);
    }
}
