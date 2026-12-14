<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Interrupteur de la prise de rendez-vous publique (emet.public_booking_enabled).
 */
class BookingSwitchTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'appointment_type' => 'remote',
            'desired_at' => '2026-12-01T09:30Z',
        ];
    }

    public function test_switched_off_the_booking_page_is_not_offered_and_nothing_is_recorded(): void
    {
        config(['emet.public_booking_enabled' => false]);
        $this->travelTo(CarbonImmutable::parse('2026-11-30 07:00', 'Europe/Paris'));

        $this->get('/rendez-vous')->assertRedirect(route('callback.create'));
        $this->get('/rendez-vous?demo=devis')->assertRedirect(route('callback.create'));
        $this->post('/rendez-vous', $this->payload())->assertNotFound();
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_switched_off_the_buttons_lead_to_the_callback_request_and_whatsapp(): void
    {
        config(['emet.public_booking_enabled' => false]);
        $appointmentLink = 'href="'.route('appointments.create');

        foreach (['/', '/application-emet', '/orvan-en-chiffres', '/tarifs'] as $path) {
            $this->get($path)->assertOk()
                ->assertDontSee($appointmentLink, false)
                ->assertDontSee('Prendre rendez-vous')
                ->assertSee('header-cta" href="'.route('callback.create').'"', false);
        }

        $this->get('/')->assertSee('href="'.route('callback.create').'" data-emet-cta="rappel">Être rappelé</a>', false)
            ->assertSee('https://wa.me/33771468087', false);
    }

    public function test_switched_on_the_booking_page_and_buttons_are_offered(): void
    {
        config(['emet.public_booking_enabled' => true]);
        $this->travelTo(CarbonImmutable::parse('2026-11-30 07:00', 'Europe/Paris'));

        $this->get('/rendez-vous')->assertOk()->assertSee('Choisissez votre créneau.');
        $this->get('/')->assertOk()
            ->assertSee('href="'.route('appointments.create').'" data-emet-cta="rendez-vous">Prendre rendez-vous</a>', false)
            ->assertSee('header-cta" href="'.route('appointments.create').'"', false);

        $this->post('/rendez-vous', $this->payload())->assertRedirect(route('requests.thanks', ['type' => 'appointment']));
        $this->assertDatabaseCount('appointments', 1);
    }
}
