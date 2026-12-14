<?php

namespace Tests\Feature;

use App\Actions\PublicAppointmentSlots;
use App\Models\Appointment;
use App\Models\AvailabilityRule;
use App\Models\Company;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['emet.public_booking_enabled' => true]);
        // Un lundi matin, heure de Paris : les créneaux proposés sont connus.
        $this->travelTo(Carbon::parse('2026-11-30 07:00', 'Europe/Paris'));
    }

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_request_is_saved_pending_without_a_payment(): void
    {
        $desiredAt = PublicAppointmentSlots::slotValue(now('Europe/Paris')->addDays(2)->setTime(14, 0)->toImmutable());

        $response = $this->post('/rendez-vous', $this->appointmentPayload($desiredAt));

        $response->assertRedirect(route('requests.thanks', ['type' => 'appointment']));
        $this->assertDatabaseHas('appointments', [
            'status' => 'pending',
            'confirmation_mode' => 'manual',
            'duration_minutes' => 30,
        ]);
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseHas('outbound_notifications', [
            'recipient' => 'client@example.test',
            'status' => 'not_configured',
        ]);
    }

    public function test_business_appointment_links_the_contact_to_its_company(): void
    {
        $desiredAt = PublicAppointmentSlots::slotValue(now('Europe/Paris')->addDays(2)->setTime(14, 0)->toImmutable());

        $this->post('/rendez-vous', [
            ...$this->appointmentPayload($desiredAt),
            'profile' => 'Entreprise',
            'company_name' => 'Entreprise rendez-vous',
        ])->assertRedirect(route('requests.thanks', ['type' => 'appointment']));

        $company = Company::query()->sole();
        $lead = Lead::query()->sole();

        $this->assertSame('Entreprise rendez-vous', $company->name);
        $this->assertSame($company->id, $lead->company_id);
    }

    public function test_pending_appointment_prevents_a_duplicate_request_for_the_same_time(): void
    {
        $desiredAt = PublicAppointmentSlots::slotValue(now('Europe/Paris')->addDays(2)->setTime(14, 0)->toImmutable());
        $payload = $this->appointmentPayload($desiredAt);

        $this->post('/rendez-vous', $payload)->assertRedirect();
        $this->post('/rendez-vous', $payload)->assertSessionHasErrors('desired_at');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_confirming_an_appointment_sends_its_status_email(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'rendez_vous_a_confirmer',
            'source' => 'rendez_vous',
        ]);
        $startsAt = now('Europe/Paris')->addDays(3)->setTime(14, 0);
        $appointment = Appointment::create([
            'lead_id' => $lead->id,
            'appointment_type' => 'remote',
            'duration_minutes' => 60,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHour(),
            'status' => 'pending',
            'confirmation_mode' => 'manual',
        ]);
        $this->useInMemorySmtp();

        $this->actingAs($admin)
            ->post(route('admin.appointments.status', $appointment), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame(1, $this->sentMessageCount());
        $this->assertDatabaseHas('outbound_notifications', [
            'recipient' => 'client@example.test',
            'template' => 'rendez_vous_confirme',
            'status' => 'accepted_by_transport',
        ]);
    }

    public function test_scheduler_sends_one_reminder_for_a_confirmed_appointment_about_a_day_ahead(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-01 10:00:00', 'Europe/Paris'));
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'rendez_vous_reserve',
            'source' => 'rendez_vous',
        ]);
        $appointment = Appointment::create([
            'lead_id' => $lead->id,
            'appointment_type' => 'remote',
            'duration_minutes' => 60,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'status' => 'confirmed',
            'confirmation_mode' => 'manual',
        ]);
        $this->useInMemorySmtp();

        try {
            $this->artisan('app:send-appointment-reminders')->assertExitCode(0);
            $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

            $this->assertSame(1, $this->sentMessageCount());
            $this->assertNotNull($appointment->fresh()->reminder_sent_at);
            $this->assertDatabaseHas('outbound_notifications', [
                'lead_id' => $lead->id,
                'template' => 'rendez_vous_rappel',
                'status' => 'accepted_by_transport',
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_reminder_attempt_is_recorded_once_when_email_transport_is_missing(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-10-01 10:00:00', 'Europe/Paris'));
        $lead = Lead::create([
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'status' => 'rendez_vous_reserve',
            'source' => 'rendez_vous',
        ]);
        $appointment = Appointment::create([
            'lead_id' => $lead->id,
            'appointment_type' => 'remote',
            'duration_minutes' => 60,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'status' => 'confirmed',
            'confirmation_mode' => 'manual',
        ]);

        try {
            $this->artisan('app:send-appointment-reminders')->assertExitCode(0);
            $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

            $this->assertNotNull($appointment->fresh()->reminder_attempted_at);
            $this->assertNull($appointment->fresh()->reminder_sent_at);
            $this->assertDatabaseCount('outbound_notifications', 1);
            $this->assertDatabaseHas('outbound_notifications', [
                'lead_id' => $lead->id,
                'template' => 'rendez_vous_rappel',
                'status' => 'not_configured',
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_configured_calendar_exposes_only_its_available_slots(): void
    {
        $date = now('Europe/Paris')->addDays(7)->startOfDay();
        AvailabilityRule::create([
            'weekday' => $date->dayOfWeek,
            'channel' => 'remote',
            'starts_at' => '09:00:00',
            'ends_at' => '10:00:00',
            'duration_minutes' => 60,
            'buffer_minutes' => 0,
            'minimum_notice_minutes' => 0,
            'is_active' => true,
        ]);

        // L'ancienne route JSON des créneaux a été retirée : les créneaux sont calculés côté serveur pour la page de rendez-vous.
        $day = collect(app(PublicAppointmentSlots::class)->upcoming('remote'))->firstWhere('date', $date->format('Y-m-d'));
        $this->assertNotNull($day);
        $this->assertSame('09:00', $day['slots'][0]['starts_at']->setTimezone('Europe/Paris')->format('H:i'));
        $this->assertCount(2, $day['slots']);
    }

    public function test_configured_calendar_rejects_a_request_outside_open_hours(): void
    {
        $date = now('Europe/Paris')->addDays(7)->startOfDay();
        AvailabilityRule::create([
            'weekday' => $date->dayOfWeek,
            'channel' => 'remote',
            'starts_at' => '09:00:00',
            'ends_at' => '10:00:00',
            'duration_minutes' => 60,
            'buffer_minutes' => 0,
            'minimum_notice_minutes' => 0,
            'is_active' => true,
        ]);

        $desiredAt = PublicAppointmentSlots::slotValue($date->setTime(14, 0)->toImmutable());
        $this->post('/rendez-vous', $this->appointmentPayload($desiredAt))
            ->assertSessionHasErrors('desired_at');

        $this->assertDatabaseCount('appointments', 0);
    }

    private function appointmentPayload(string $desiredAt): array
    {
        return [
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'phone' => '0600000000',
            'appointment_type' => 'remote',
            'desired_at' => $desiredAt,
            'consent' => '1',
        ];
    }
}
