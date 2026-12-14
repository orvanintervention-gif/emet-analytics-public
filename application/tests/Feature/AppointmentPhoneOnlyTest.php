<?php

namespace Tests\Feature;

use App\Actions\PublicAppointmentSlots;
use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Décision de Sasha (26/11) : la prise de rendez-vous publique se fait PAR TÉLÉPHONE seulement, et une partie des
 * créneaux libres est grisée « Indisponible » (environ 35 %, stable, jamais « complet »). Ce test règle la
 * configuration de production ; la prise de rendez-vous est allumée ici pour l'essai, elle reste éteinte en ligne.
 */
class AppointmentPhoneOnlyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'emet.public_booking_enabled' => true,
            'emet.appointment_min_notice_hours' => 0,
            'emet.public_appointment_channels' => ['phone'],
            'emet.appointment_unavailable_percent' => 35,
            'mail.default' => 'array',
        ]);
        Mail::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-30 07:00', 'Europe/Paris')); // lundi matin
    }

    /** @return array{offered: list<string>, greyed: int, days: int, daysWithOffer: int} */
    private function read(string $page): array
    {
        preg_match_all('/name="desired_at" value="([^"]+)"/', $page, $offered);
        preg_match_all('/<div class="appointment-day">.*?<\/div>\s*<\/div>/s', $page, $days);

        return [
            'offered' => $offered[1],
            'greyed' => substr_count($page, 'appointment-slot is-unavailable'),
            'days' => count($days[0]),
            'daysWithOffer' => count(array_filter($days[0], fn (string $day): bool => str_contains($day, 'name="desired_at"'))),
        ];
    }

    public function test_the_public_page_offers_phone_only_with_about_a_third_of_free_slots_greyed(): void
    {
        $page = $this->get('/rendez-vous')->assertOk()->getContent();

        // Par téléphone seulement : aucun choix de visio.
        $this->assertStringNotContainsString('value="remote"', $page);
        $this->assertStringNotContainsString('En visioconférence', $page);
        $this->assertStringContainsString('<input type="hidden" name="appointment_type" value="phone">', $page);
        $this->assertStringContainsString('Nous vous appelons au numéro que vous indiquez.', $page);
        $this->assertMatchesRegularExpression('/<input name="phone"[^>]*required/', $page);

        // Grisés « Indisponible », jamais « complet » ; entre 25 et 45 % ; chaque journée garde au moins un créneau.
        $read = $this->read($page);
        $total = count($read['offered']) + $read['greyed'];
        $this->assertGreaterThan(20, $total);
        $this->assertGreaterThanOrEqual(.25, $read['greyed'] / $total);
        $this->assertLessThanOrEqual(.45, $read['greyed'] / $total);
        $this->assertSame($read['days'], $read['daysWithOffer'], 'Chaque journée garde au moins un créneau libre.');
        $this->assertStringContainsString('<small>Indisponible</small>', $page);
        $this->assertSame(1, preg_match('/<div class="appointment-days">.*?<\/fieldset>/s', $page, $slotsBlock));
        $this->assertStringNotContainsStringIgnoringCase('complet', $slotsBlock[0]);

        // Stable : le même créneau reste grisé à la visite suivante.
        $this->assertSame($read['offered'], $this->read($this->get('/rendez-vous')->getContent())['offered']);
    }

    public function test_a_video_call_or_a_greyed_slot_is_refused_and_a_free_phone_slot_is_accepted(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $days = app(PublicAppointmentSlots::class)->upcoming('phone');
        $slots = array_merge(...array_column($days, 'slots'));
        $greyed = collect($slots)->firstWhere('available', false);
        $free = collect($slots)->firstWhere('available', true);
        $this->assertNotNull($greyed);
        $this->assertNotNull($free);

        $payload = ['name' => 'Alex Exemple', 'email' => 'client@example.test', 'phone' => '06 12 34 56 78', 'appointment_type' => 'phone'];

        $this->from('/rendez-vous')->post(route('appointments.store'), array_merge($payload, ['appointment_type' => 'remote', 'desired_at' => $free['value']]))
            ->assertSessionHasErrors('appointment_type');
        $this->from('/rendez-vous')->post(route('appointments.store'), $payload + ['desired_at' => $greyed['value']])
            ->assertSessionHasErrors('desired_at');
        $this->assertSame(0, Appointment::query()->count());

        $this->post(route('appointments.store'), $payload + ['desired_at' => $free['value']])->assertSessionHasNoErrors();
        $this->assertSame(1, Appointment::query()->count());
        $this->assertSame('phone', Appointment::query()->sole()->appointment_type);
    }

    public function test_the_booking_stays_off_by_default_and_the_greyed_share_is_a_setting(): void
    {
        config(['emet.public_booking_enabled' => false]);
        $this->get('/rendez-vous')->assertRedirect(route('callback.create'));

        config(['emet.public_booking_enabled' => true, 'emet.appointment_unavailable_percent' => 0]);
        $this->assertSame(0, $this->read($this->get('/rendez-vous')->getContent())['greyed']);
        $this->assertSame(['phone'], PublicAppointmentSlots::publicChannels());
    }
}
