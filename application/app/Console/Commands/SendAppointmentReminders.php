<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Services\DeliverSubmissionNotifications;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendAppointmentReminders extends Command
{
    protected $signature = 'app:send-appointment-reminders';

    protected $description = 'Send one reminder attempt for confirmed appointments about 24 hours ahead';

    public function handle(DeliverSubmissionNotifications $notifications): int
    {
        // Les dates du calendrier sont en UTC dans la base : la fenêtre de 23 à 25 h est calculée en UTC.
        $now = CarbonImmutable::now('UTC');
        $start = $now->addHours(23);
        $end = $now->addHours(25);
        $attempted = 0;
        $failed = 0;
        $closed = 0;

        Appointment::query()
            ->where('status', 'confirmed')
            ->whereBetween('starts_at', [$start, $end])
            ->whereNull('reminder_attempted_at')
            ->orderBy('id')
            ->chunkById(50, function ($appointments) use ($notifications, &$attempted, &$failed, &$closed): void {
                foreach ($appointments as $candidate) {
                    // Fermeture du vendredi 14 h au samedi soir : aucun rappel. On vérifie AVANT de mettre en file et AVANT
                    // de marquer la tentative ; rien n'est écrit (l'envoi refait aussi ce contrôle juste avant de partir).
                    if ($candidate->isDuringWeeklyClosure()) {
                        $closed++;

                        continue;
                    }

                    // Le marqueur reminder_attempted_at et l'e-mail en file sont écrits dans la MÊME transaction :
                    // si la file est en panne, rien n'est marqué et le passage suivant recrée le rappel.
                    try {
                        [$claimed, $queued] = $notifications->queueOnly(fn (): bool => DB::transaction(function () use ($candidate, $notifications): bool {
                            $updated = Appointment::query()
                                ->whereKey($candidate->id)
                                ->where('status', 'confirmed')
                                ->whereNull('reminder_attempted_at')
                                ->lockForUpdate()
                                ->update(['reminder_attempted_at' => now('UTC')]);

                            if ($updated !== 1) {
                                return false;
                            }

                            $notifications->forAppointmentReminder(Appointment::query()->with('lead')->findOrFail($candidate->id));

                            return true;
                        }));
                    } catch (Throwable $exception) {
                        $failed++;
                        Log::warning('Rappel de rendez-vous non mis en file ; il sera retenté au prochain passage.', ['appointment_id' => $candidate->id, 'exception' => $exception::class]);

                        continue;
                    }

                    if (! $claimed) {
                        continue;
                    }

                    $attempted++;
                    // Envoi après la validation ; reminder_sent_at est posé par l'envoi s'il est accepté.
                    $notifications->deliverQueued($queued);
                }
            });

        $this->info("Tentatives de rappel : {$attempted}. Rappels à retenter : {$failed}. Écartés (fermeture du vendredi 14 h au samedi soir) : {$closed}.");

        return self::SUCCESS;
    }
}
