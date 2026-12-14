<?php

namespace Tests\Feature;

use App\Mail\SubmissionReceived;
use App\Models\Appointment;
use App\Models\Lead;
use App\Models\User;
use App\Services\DeliverSubmissionNotifications;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Fermeture du vendredi 14 h au samedi soir, relecture Codex 121z13 : un rendez-vous DÉJÀ enregistré pendant la
 * fermeture ne reçoit aucun e-mail qui l'annonce (accusé, confirmation, rappel), même déjà en file ; le refus et
 * l'annulation partent. La gestion le signale et ne propose plus « Confirmer ». Dans l'e-mail interne, seul le lien
 * produit par le serveur est cliquable.
 */
class WeeklyClosureDeliveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'smtp', 'emet.notification_email' => 'equipe@example.test']);
        Mail::fake();
    }

    private function travelToParis(string $dateTime): void
    {
        $this->travelTo(CarbonImmutable::parse($dateTime, 'Europe/Paris'));
    }

    private function appointmentAt(string $parisTime, string $status, string $name = 'Alex Exemple'): Appointment
    {
        $lead = Lead::create(['name' => $name, 'email' => 'client@example.test', 'phone' => '+33612345678', 'status' => 'rendez_vous_reserve', 'source' => 'rendez_vous']);
        $start = CarbonImmutable::parse($parisTime, 'Europe/Paris');

        return Appointment::create(['lead_id' => $lead->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => $status, 'confirmation_mode' => 'manual']);
    }

    /** Une ligne déjà en file, comme si elle avait été créée avant la règle ou avant une panne. */
    private function queued(Appointment $appointment, string $template): int
    {
        return DB::table('outbound_notifications')->insertGetId([
            'lead_id' => $appointment->lead_id,
            'recipient' => 'client@example.test',
            'template' => $template,
            'status' => 'pending',
            'payload' => json_encode(['reference_id' => $appointment->id, 'audience' => 'client', 'summary' => 'Date : samedi'], JSON_THROW_ON_ERROR),
            'attempt_count' => 0,
            'next_attempt_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_a_confirmed_appointment_during_the_closure_gets_no_reminder_and_nothing_is_marked(): void
    {
        // Cas Codex : un rendez-vous du samedi à 10 h 30, resté « confirmé ».
        $saturday = $this->appointmentAt('2026-12-05 10:30', 'confirmed');
        $this->travelToParis('2026-12-04 10:30'); // 24 h avant : dans la fenêtre de 23 à 25 h

        $this->artisan('app:send-appointment-reminders')
            ->expectsOutputToContain('Écartés (fermeture du vendredi 14 h au samedi soir) : 1')
            ->assertExitCode(0);
        $this->travelToParis('2026-12-04 10:45'); // passage suivant : toujours rien
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

        Mail::assertNothingSent();
        $this->assertSame(0, DB::table('outbound_notifications')->count());
        $this->assertNull($saturday->fresh()->reminder_attempted_at);
        $this->assertNull($saturday->fresh()->reminder_sent_at);
    }

    public function test_the_reminder_stops_exactly_at_friday_2pm(): void
    {
        $beforeClosure = $this->appointmentAt('2026-12-04 13:30', 'confirmed'); // finit à 14 h pile : permis
        $overlapping = $this->appointmentAt('2026-12-04 13:45', 'confirmed');   // déborde sur 14 h : écarté
        $this->travelToParis('2026-12-03 13:40');

        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

        // (Avec Mail::fake, le transport ne renvoie pas d'accusé : on vérifie l'e-mail parti et la tentative marquée.)
        Mail::assertSentCount(1);
        Mail::assertSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === 'rendez_vous_rappel' && $mail->referenceId === $beforeClosure->id);
        $this->assertNotNull($beforeClosure->fresh()->reminder_attempted_at);
        $this->assertNull($overlapping->fresh()->reminder_attempted_at);
        $this->assertSame(0, DB::table('outbound_notifications')->where('payload->reference_id', $overlapping->id)->count());
    }

    public function test_queued_announcements_are_held_back_but_declines_and_cancellations_still_leave(): void
    {
        $this->travelToParis('2026-12-01 09:00');
        $pending = $this->appointmentAt('2026-12-05 10:00', 'pending');
        $confirmed = $this->appointmentAt('2026-12-05 11:00', 'confirmed');
        $declined = $this->appointmentAt('2026-12-05 12:00', 'declined');
        $cancelled = $this->appointmentAt('2026-12-04 15:00', 'cancelled'); // vendredi 15 h : dans la fermeture
        $held = [
            $this->queued($pending, 'rendez_vous_recu'),
            $this->queued($confirmed, 'rendez_vous_confirme'),
            $this->queued($confirmed, 'rendez_vous_rappel'),
        ];
        $sent = [
            $this->queued($declined, 'rendez_vous_refuse'),
            $this->queued($cancelled, 'rendez_vous_annule'),
        ];

        $results = app(DeliverSubmissionNotifications::class)->retryDue();

        $this->assertSame(3, $results['needs_review']);
        Mail::assertSentCount(2);
        Mail::assertSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === 'rendez_vous_refuse');
        Mail::assertSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === 'rendez_vous_annule');
        Mail::assertNotSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => in_array($mail->template, ['rendez_vous_recu', 'rendez_vous_confirme', 'rendez_vous_rappel'], true));

        foreach ($held as $id) {
            $row = DB::table('outbound_notifications')->find($id);
            $this->assertSame('failed', $row->status);
            $this->assertNull($row->next_attempt_at, 'Mis de côté : aucune nouvelle tentative automatique.');
            $this->assertStringContainsString('fermeture du vendredi 14 h au samedi soir', $row->failure_reason);
        }

        foreach ($sent as $id) {
            $this->assertSame(1, (int) DB::table('outbound_notifications')->find($id)->attempt_count, 'Le refus et l’annulation sont bien tentés.');
        }

        $this->assertNull($confirmed->fresh()->reminder_sent_at);
    }

    public function test_an_announcement_outside_the_closure_still_leaves(): void
    {
        $this->travelToParis('2026-12-01 09:00');
        $friday = $this->appointmentAt('2026-12-04 13:30', 'confirmed'); // finit à 14 h pile
        $this->queued($friday, 'rendez_vous_confirme');

        $this->assertSame(0, app(DeliverSubmissionNotifications::class)->retryDue()['needs_review']);
        Mail::assertSentCount(1);
    }

    public function test_the_management_flags_closure_appointments_and_only_offers_decline_or_cancel(): void
    {
        $this->travelToParis('2026-12-01 09:00');
        $pending = $this->appointmentAt('2026-12-05 10:00', 'pending');
        $confirmed = $this->appointmentAt('2026-12-05 11:00', 'confirmed');
        $ordinary = $this->appointmentAt('2026-12-03 10:00', 'pending');
        $admin = User::factory()->create(['is_admin' => true]);

        $page = $this->actingAs($admin)->get(route('admin.section', 'rendez-vous'))->assertOk()->getContent();
        $formFor = function (Appointment $appointment) use ($page): string {
            $this->assertSame(1, preg_match('#action="'.preg_quote(route('admin.appointments.status', $appointment), '#').'".*?</form>#s', $page, $form));

            return $form[0];
        };

        $this->assertSame(2, substr_count($page, 'Pendant la fermeture du vendredi 14 h au samedi soir'));
        $this->assertStringNotContainsString('value="confirmed"', $formFor($pending));
        $this->assertStringContainsString('value="declined"', $formFor($pending));
        $this->assertStringContainsString('value="cancelled"', $formFor($pending));
        $this->assertStringContainsString('value="cancelled"', $formFor($confirmed));
        $this->assertStringContainsString('value="confirmed"', $formFor($ordinary));
        $this->assertSame(['declined', 'cancelled'], $pending->allowedStatusChanges());

        // L'annulation reste possible avant le début, et son e-mail part.
        $this->actingAs($admin)->post(route('admin.appointments.status', $confirmed), ['status' => 'cancelled'])->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $confirmed->fresh()->status);
        Mail::assertSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === 'rendez_vous_annule');

        // Le refus aussi.
        $this->actingAs($admin)->post(route('admin.appointments.status', $pending), ['status' => 'declined'])->assertSessionHasNoErrors();
        $this->assertSame('declined', $pending->fresh()->status);
        Mail::assertSent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === 'rendez_vous_refuse');
    }

    public function test_only_the_server_link_is_clickable_in_the_internal_email(): void
    {
        $this->travelToParis('2026-11-30 09:00');
        // Une adresse écrite par le visiteur dans un champ libre (ici le nom) ne doit pas devenir un lien.
        $appointment = $this->appointmentAt('2026-12-01 10:30', 'pending', 'Camille https://piege.example/connexion');

        app(DeliverSubmissionNotifications::class)->forAppointment($appointment->load('lead'));

        $team = Mail::sent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->audience === 'emet')->first();
        $this->assertNotNull($team);
        $html = $team->render();
        $link = route('admin.leads.show', ['lead' => $appointment->lead_id]);

        $this->assertStringContainsString('https://piege.example/connexion', $html);
        $this->assertStringNotContainsString('href="https://piege.example', $html);
        $this->assertSame(1, substr_count($html, '<a href="'.$link.'"'));
        $this->assertStringContainsString('Voir dans la gestion : <a href="'.$link.'"', $html);
        // Le lien voyage à part du texte libre, dans la ligne en file.
        $payload = json_decode((string) DB::table('outbound_notifications')->where('template', 'nouvelle_demande')->value('payload'), true);
        $this->assertSame($link, $payload['admin_url']);
        $this->assertStringNotContainsString($link, $payload['summary']);

        // L'e-mail au client n'a jamais ce lien.
        $client = Mail::sent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->audience === 'client')->first();
        $this->assertStringNotContainsString('/gestion/', $client->render());
    }
}
