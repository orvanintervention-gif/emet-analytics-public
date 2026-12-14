<?php

namespace App\Actions;

use App\Models\Appointment;
use App\Models\Lead;
use App\Services\DeliverSubmissionNotifications;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BookAppointment
{
    public function __construct(
        private ResolveCompany $resolveCompany,
        private PublicAppointmentSlots $slots,
        private AppointmentConflicts $conflicts,
        private DeliverSubmissionNotifications $notifications,
    ) {}

    /**
     * Enregistre une demande de rendez-vous public.
     *
     * Sous le verrou, le couple « mode + créneau » est revalidé avec la même règle que l'affichage :
     * durée de 30 minutes, horaires du mode choisi, préavis, conflits et indisponibilités.
     * Les bornes des requêtes sont en UTC, comme les dates de la base.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data, string $ipAddress): ?Appointment
    {
        $start = PublicAppointmentSlots::parseSlot($data['desired_at'] ?? null);
        $channel = $data['appointment_type'] ?? null;

        if ($start === null || ! PublicAppointmentSlots::isChannel($channel)) {
            return null;
        }

        $end = $start->addMinutes(PublicAppointmentSlots::DURATION_MINUTES);
        // Un verrou par jour de Paris, comme l'affichage des créneaux.
        $lock = Cache::lock('emet-calendar-'.$start->setTimezone('Europe/Paris')->toDateString(), 15);

        if (! $lock->get()) {
            return null;
        }

        $queued = [];

        try {
            [$appointment, $queued] = $this->notifications->queueOnly(fn (): ?Appointment => DB::transaction(function () use ($data, $ipAddress, $start, $end, $channel): ?Appointment {
                // Même calcul de conflit que l'affichage et la confirmation, en verrouillant les lignes concernées.
                $hasConflict = $this->conflicts->hasConflict($start, $end, $channel, lockForUpdate: true);

                if ($hasConflict || ! $this->slots->isBookable($data['desired_at'], $channel)) {
                    return null;
                }

                $company = $this->resolveCompany->handle($data);
                $lead = Lead::create([
                    'company_id' => $company?->id,
                    'name' => $data['name'],
                    'email' => mb_strtolower($data['email']),
                    'phone' => $data['phone'] ?? null,
                    'profile' => $data['profile'] ?? null,
                    'status' => 'rendez_vous_a_confirmer',
                    'source' => 'rendez_vous',
                    'last_inbound_contact_at' => now(),
                    'ip_hash' => hash_hmac('sha256', $ipAddress, (string) config('app.key')),
                ]);

                $appointment = Appointment::create([
                    'lead_id' => $lead->id,
                    'appointment_type' => $channel,
                    'offer_slug' => $data['offer_slug'] ?? null,
                    'duration_minutes' => PublicAppointmentSlots::DURATION_MINUTES,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'notes' => $data['notes'] ?? null,
                    'status' => 'pending',
                    'confirmation_mode' => 'manual',
                ])->load('lead');

                // Les e-mails sont mis en file DANS la même transaction : si cette écriture échoue, rien n'est
                // enregistré (ni prospect, ni créneau occupé) et un nouvel essai reste possible.
                $this->notifications->forAppointment($appointment);

                return $appointment;
            }, attempts: 3));
        } finally {
            $lock->release();
        }

        // Le verrou du jour est libéré : l'envoi (SMTP, parfois lent) ne bloque plus les autres demandes.
        if ($appointment !== null) {
            $this->notifications->deliverQueued($queued);
        }

        return $appointment;
    }
}
