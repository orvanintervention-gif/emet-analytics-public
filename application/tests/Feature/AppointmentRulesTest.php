<?php

namespace Tests\Feature;

use App\Actions\PublicAppointmentSlots;
use App\Mail\SubmissionReceived;
use App\Models\Appointment;
use App\Models\AvailabilityBlock;
use App\Models\AvailabilityRule;
use App\Models\Lead;
use App\Models\User;
use App\Services\DeliverSubmissionNotifications;
use App\Support\ParisTime;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Règles des rendez-vous publics et des heures (relectures Codex 121b, 121d et 121e du 25/11/2026).
 *
 * Règle des heures : la base garde l'UTC ; on lit et on compare en UTC ;
 * la valeur d'un créneau est un instant UTC, son libellé l'heure de Paris.
 */
class AppointmentRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ces tests portent sur la prise de rendez-vous : l'interrupteur est allumé.
        // Le délai minimal (24 h en production) est mis à 0 ici : il a ses propres tests, plus bas.
        config(['emet.public_booking_enabled' => true, 'emet.appointment_min_notice_hours' => 0]);
    }

    /* ---------- Fermeture du vendredi 14 h au samedi soir : règle dure ---------- */

    public function test_an_active_saturday_rule_cannot_open_a_saturday_slot(): void
    {
        $this->travelToParis('2026-11-30 07:00');
        $this->rule('2026-12-05', 'remote', '10:00:00', '12:00:00'); // samedi, règle active dans la gestion
        $this->rule('2026-12-05', 'phone', '10:00:00', '12:00:00');

        $this->get('/rendez-vous')->assertOk()->assertDontSee('value="2026-12-05T', false);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-05 10:00')]))->assertSessionHasErrors('desired_at');
        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone', 'phone' => '0612345678', 'desired_at' => self::slot('2026-12-05 11:00')]))->assertSessionHasErrors('desired_at');
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_a_friday_rule_stops_at_2pm(): void
    {
        $this->travelToParis('2026-11-30 07:00');
        $this->rule('2026-12-04', 'remote', '08:00:00', '18:00:00'); // vendredi, règle ouverte jusqu'à 18 h

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="'.self::slot('2026-12-04 13:30').'"', false)      // finit à 14 h 00 pile : permis
            ->assertDontSee('value="'.self::slot('2026-12-04 14:00').'"', false)
            ->assertDontSee('value="'.self::slot('2026-12-04 17:00').'"', false);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-04 15:00')]))->assertSessionHasErrors('desired_at');
    }

    public function test_the_fallback_hours_cannot_open_the_closure_either(): void
    {
        $this->travelToParis('2026-11-30 07:00');
        // Des horaires de repli qui ouvriraient le vendredi après-midi et le samedi : la fermeture l'emporte.
        $open = ['enabled' => true, 'start' => '08:00', 'end' => '18:00'];
        config(['emet.phone_schedule' => [0 => ['enabled' => false, 'start' => null, 'end' => null], 1 => $open, 2 => $open, 3 => $open, 4 => $open, 5 => $open, 6 => $open]]);

        $page = $this->get('/rendez-vous')->assertOk()->getContent();
        $this->assertStringNotContainsString('value="2026-12-05T', $page);
        $this->assertStringContainsString('value="'.self::slot('2026-12-04 13:30').'"', $page);
        $this->assertStringNotContainsString('value="'.self::slot('2026-12-04 14:00').'"', $page);
    }

    public function test_the_management_cannot_confirm_an_appointment_during_the_closure(): void
    {
        $this->travelToParis('2026-11-30 07:00');
        $appointment = $this->appointmentAt('2026-12-05 10:00'); // samedi, créé directement en base

        $this->setStatus($appointment, 'confirmed')->assertSessionHasErrors('status');
        $this->assertStringContainsString('vendredi 14 h au samedi soir', session('errors')->first('status'));
        $this->assertSame('pending', $appointment->fresh()->status);
        $this->assertNoStatusEmail();
    }

    public function test_the_closure_bounds_are_exact_in_winter_and_in_summer(): void
    {
        $at = fn (string $paris): CarbonImmutable => CarbonImmutable::parse($paris, 'Europe/Paris');
        $overlaps = fn (string $from, string $to): bool => \App\Support\WeeklyClosure::overlaps($at($from), $at($to));

        // Hiver (vendredi 4 décembre 2026).
        $this->assertFalse($overlaps('2026-12-04 13:30', '2026-12-04 14:00'), 'finit à 14 h pile');
        $this->assertTrue($overlaps('2026-12-04 13:45', '2026-12-04 14:15'), 'déborde sur 14 h');
        $this->assertTrue($overlaps('2026-12-05 10:00', '2026-12-05 10:30'), 'samedi');
        $this->assertTrue($overlaps('2026-12-05 23:30', '2026-12-06 00:00'), 'samedi soir');
        $this->assertFalse($overlaps('2026-12-06 00:00', '2026-12-06 00:30'), 'dimanche 0 h');
        $this->assertFalse($overlaps('2026-12-03 15:00', '2026-12-03 15:30'), 'jeudi');
        // Été (vendredi 4 juin 2027) : 14 h à Paris = 12 h UTC.
        $this->assertTrue(\App\Support\WeeklyClosure::overlaps(CarbonImmutable::parse('2027-06-04 12:00', 'UTC'), CarbonImmutable::parse('2027-06-04 12:30', 'UTC')));
        $this->assertFalse(\App\Support\WeeklyClosure::overlaps(CarbonImmutable::parse('2027-06-04 11:30', 'UTC'), CarbonImmutable::parse('2027-06-04 12:00', 'UTC')));
    }

    /* ---------- Délai minimal avant un créneau : réglage emet.appointment_min_notice_hours (121z7) ---------- */

    public function test_a_request_at_9am_sees_no_slot_before_9am_the_next_day_with_configured_hours(): void
    {
        config(['emet.appointment_min_notice_hours' => 24]);
        $this->rule('2026-12-01', 'remote', '08:00:00', '18:00:00');
        $this->rule('2026-12-02', 'remote', '08:00:00', '18:00:00');
        $this->travelToParis('2026-12-01 09:00');

        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="2026-12-01T', false)             // rien le jour même
            ->assertDontSee('value="'.self::slot('2026-12-02 08:30').'"', false) // 8 h 30 le lendemain : trop tôt
            ->assertSee('value="'.self::slot('2026-12-02 09:00').'"', false);    // 9 h 00 le lendemain : premier créneau

        // L'enregistrement applique la même règle, même si l'on envoie un créneau à la main.
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-01 15:00')]))->assertSessionHasErrors('desired_at');
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-02 08:30')]))->assertSessionHasErrors('desired_at');
        $this->assertDatabaseCount('appointments', 0);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-02 09:00')]))->assertRedirect(route('requests.thanks', ['type' => 'appointment']));
    }

    public function test_the_fallback_hours_follow_the_same_minimum_notice(): void
    {
        config(['emet.appointment_min_notice_hours' => 24]);
        $this->travelToParis('2026-12-01 09:00'); // mardi, aucun horaire réglé : horaires de repli (10 h - 18 h)

        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="2026-12-01T', false)
            ->assertSee('value="'.self::slot('2026-12-02 10:00').'"', false);
        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone', 'phone' => '0612345678', 'desired_at' => self::slot('2026-12-01 16:00')]))->assertSessionHasErrors('desired_at');
    }

    public function test_the_minimum_notice_is_a_setting(): void
    {
        $this->rule('2026-12-01', 'remote', '08:00:00', '18:00:00');
        $this->travelToParis('2026-12-01 09:00');

        config(['emet.appointment_min_notice_hours' => 2]);
        $this->get('/rendez-vous')->assertSee('value="'.self::slot('2026-12-01 11:00').'"', false)->assertDontSee('value="'.self::slot('2026-12-01 10:30').'"', false);
    }

    public function test_no_slot_is_offered_from_friday_2pm_to_saturday_evening_with_the_fallback_hours(): void
    {
        config(['emet.appointment_min_notice_hours' => 24]);
        $this->travelToParis('2026-12-01 07:00'); // mardi ; vendredi 4 et samedi 5 décembre sont dans la liste

        $page = $this->get('/rendez-vous')->assertOk()->getContent();
        preg_match_all('/value="(2026-12-0[45]T\d{2}:\d{2}Z)"/', $page, $values);
        foreach ($values[1] as $value) {
            $local = CarbonImmutable::parse($value)->setTimezone('Europe/Paris');
            $this->assertFalse($local->isSaturday(), $value.' : aucun créneau le samedi');
            $this->assertTrue($local->isFriday() && $local->hour < 14, $value.' : le vendredi, rien à partir de 14 h');
        }
        $this->assertNotEmpty($values[1], 'Le vendredi matin reste proposé.');
    }

    /** Valeur du créneau qui commence à cette heure de Paris. */
    private static function slot(string $parisTime): string
    {
        return PublicAppointmentSlots::slotValue(CarbonImmutable::parse($parisTime, 'Europe/Paris'));
    }

    private function payload(array $overrides = []): array
    {
        return [
            'name' => 'Alex Exemple',
            'email' => 'client@example.test',
            'appointment_type' => 'remote',
            'desired_at' => self::slot('2026-12-01 10:30'),
            ...$overrides,
        ];
    }

    private function travelToParis(string $dateTime): void
    {
        $this->travelTo(CarbonImmutable::parse($dateTime, 'Europe/Paris'));
    }

    private function mondayMorning(): void
    {
        $this->travelToParis('2026-11-30 07:00');
    }

    private function lead(): Lead
    {
        return Lead::create(['name' => 'Alex Exemple', 'email' => 'client@example.test', 'status' => 'rendez_vous_reserve', 'source' => 'rendez_vous']);
    }

    private function rule(string $localDate, string $channel, string $from, string $to, int $durationMinutes = 30, int $bufferMinutes = 0): void
    {
        AvailabilityRule::create([
            'weekday' => CarbonImmutable::parse($localDate, 'Europe/Paris')->dayOfWeek,
            'channel' => $channel,
            'starts_at' => $from,
            'ends_at' => $to,
            'duration_minutes' => $durationMinutes,
            'buffer_minutes' => $bufferMinutes,
            'minimum_notice_minutes' => 0,
            'is_active' => true,
        ]);
    }

    /* ---------- Créneaux proposés = créneaux acceptés ---------- */

    public function test_slot_values_are_utc_instants_and_labels_are_paris_times(): void
    {
        $this->mondayMorning();

        $this->assertSame('2026-12-01T09:30Z', self::slot('2026-12-01 10:30'));
        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2026-12-01T09:30Z"', false)
            ->assertSee('<span>10h30</span>', false);
    }

    public function test_a_slot_that_is_not_offered_is_refused_at_booking(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->mondayMorning();

        $cases = [
            '2026-12-06T11:07Z', // dimanche, minute hors grille
            '2026-12-01T11:07Z', // minute hors grille
            self::slot('2026-12-04 12:00'), // vendredi après midi
            self::slot('2026-12-01 18:00'), // après la fermeture
            self::slot('2026-11-30 09:30'), // préavis non respecté
            self::slot('2027-03-01 10:00'), // trop loin
            '2026-12-01T10:30', // ancien format, heure de Paris sans instant
        ];

        foreach ($cases as $value) {
            $this->post('/rendez-vous', $this->payload(['desired_at' => $value]))->assertSessionHasErrors('desired_at');
        }

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_only_the_two_proposed_modes_and_the_thirty_minute_length_are_accepted(): void
    {
        $this->mondayMorning();

        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'in_person']))->assertSessionHasErrors('appointment_type');
        $this->post('/rendez-vous', $this->payload(['duration_minutes' => 60]))->assertSessionHasErrors('duration_minutes');
        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone']))->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('appointments', 0);

        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone', 'phone' => '0600000000']))
            ->assertRedirect(route('requests.thanks', ['type' => 'appointment']));
        $this->assertSame(30, (int) Appointment::query()->sole()->duration_minutes);
    }

    public function test_invalid_dates_and_array_parameters_never_cause_a_server_error(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->mondayMorning();

        foreach (['2026-02-31T10:00Z', '2026-12-01T25:00Z', '2026-12-01T09:61Z', 'demain', '2026-12-01 09:30Z', ''] as $value) {
            $this->post('/rendez-vous', $this->payload(['desired_at' => $value]))->assertSessionHasErrors('desired_at');
        }

        $this->post('/rendez-vous', $this->payload(['desired_at' => [self::slot('2026-12-01 10:30')]]))->assertSessionHasErrors('desired_at');
        $this->post('/rendez-vous', $this->payload(['appointment_type' => ['remote']]))->assertSessionHasErrors('appointment_type');
        $this->get('/rendez-vous?demo[]=devis')->assertOk()->assertDontSee('Vous venez de la démonstration');
        $this->get('/rendez-vous?demo[a]=planning')->assertOk();

        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_the_same_slot_cannot_be_booked_twice(): void
    {
        $this->mondayMorning();

        $this->post('/rendez-vous', $this->payload())->assertRedirect();
        $this->post('/rendez-vous', $this->payload(['email' => 'autre@example.test']))->assertSessionHasErrors('desired_at');

        $this->assertDatabaseCount('appointments', 1);
    }

    /* ---------- Horaires différents pour le téléphone et la visio ---------- */

    private function differentHoursForEachMode(): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-01', 'remote', '09:00:00', '10:00:00');
        $this->rule('2026-12-01', 'phone', '14:00:00', '15:00:00');
    }

    public function test_each_mode_shows_only_its_own_slots(): void
    {
        $this->differentHoursForEachMode();

        $page = $this->get('/rendez-vous')->assertOk()->getContent();
        $value = fn (string $parisTime): string => preg_quote('value="'.self::slot($parisTime).'"', '/');

        $this->assertMatchesRegularExpression('/data-appointment-channel="remote"(?:(?!data-appointment-channel).)*'.$value('2026-12-01 09:00').'/s', $page);
        $this->assertDoesNotMatchRegularExpression('/data-appointment-channel="remote"(?:(?!data-appointment-channel).)*'.$value('2026-12-01 14:00').'/s', $page);
        $this->assertMatchesRegularExpression('/data-appointment-channel="phone"(?:(?!data-appointment-channel).)*'.$value('2026-12-01 14:00').'/s', $page);
        $this->assertDoesNotMatchRegularExpression('/data-appointment-channel="phone"(?:(?!data-appointment-channel).)*'.$value('2026-12-01 09:00').'/s', $page);
        $this->assertStringContainsString('js/appointment.js', $page);
    }

    public function test_a_phone_slot_cannot_be_booked_as_a_video_call_and_the_reverse(): void
    {
        $this->differentHoursForEachMode();

        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'remote', 'desired_at' => self::slot('2026-12-01 14:00')]))->assertSessionHasErrors('desired_at');
        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone', 'phone' => '0600000000', 'desired_at' => self::slot('2026-12-01 09:00')]))->assertSessionHasErrors('desired_at');
        $this->assertDatabaseCount('appointments', 0);

        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'phone', 'phone' => '0600000000', 'desired_at' => self::slot('2026-12-01 14:00')]))->assertRedirect();
        $this->post('/rendez-vous', $this->payload(['appointment_type' => 'remote', 'email' => 'visio@example.test', 'desired_at' => self::slot('2026-12-01 09:00')]))->assertRedirect();

        $this->assertSame(
            ['phone' => '2026-12-01 14:00', 'remote' => '2026-12-01 09:00'],
            Appointment::query()->get()->mapWithKeys(fn (Appointment $appointment): array => [
                $appointment->appointment_type => $appointment->starts_at->setTimezone('Europe/Paris')->format('Y-m-d H:i'),
            ])->sortKeys()->all(),
        );
    }

    /* ---------- Cas limites des horaires réglés (relecture 121e) ---------- */

    public function test_a_block_ending_late_the_day_before_still_counts_with_the_break(): void
    {
        $this->mondayMorning();
        // Mardi, de minuit à 2 h, créneaux de 15 minutes et pause de 30 minutes.
        $this->rule('2026-12-01', 'remote', '00:00:00', '02:00:00', durationMinutes: 15, bufferMinutes: 30);
        // Indisponibilité le lundi soir, jusqu'à 23 h 50.
        AvailabilityBlock::create([
            'starts_at' => CarbonImmutable::parse('2026-11-30 23:20', 'Europe/Paris'),
            'ends_at' => CarbonImmutable::parse('2026-11-30 23:50', 'Europe/Paris'),
        ]);

        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="'.self::slot('2026-12-01 00:00').'"', false)
            ->assertDontSee('value="'.self::slot('2026-12-01 00:15').'"', false)
            ->assertSee('value="'.self::slot('2026-12-01 00:30').'"', false);

        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-01 00:15')]))->assertSessionHasErrors('desired_at');
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_the_last_hour_of_the_fall_back_sunday_is_not_cut(): void
    {
        // Dimanche 25/10/2026 : la journée de Paris dure 25 h. Une indisponibilité de 23 h 10 à 23 h 40 doit être vue.
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '22:00:00', '23:59:00');
        AvailabilityBlock::create([
            'starts_at' => CarbonImmutable::parse('2026-10-25 23:10', 'Europe/Paris'),
            'ends_at' => CarbonImmutable::parse('2026-10-25 23:40', 'Europe/Paris'),
        ]);

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="'.self::slot('2026-10-25 22:30').'"', false)
            ->assertDontSee('value="'.self::slot('2026-10-25 23:00').'"', false);

        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-10-25 23:00')]))->assertSessionHasErrors('desired_at');
    }

    public function test_the_repeated_hour_of_the_fall_back_night_gives_two_distinct_slots(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '01:00:00', '04:00:00');

        $page = $this->get('/rendez-vous')->assertOk();
        // 2 h 30 existe deux fois : 00:30 UTC (heure d'été) puis 01:30 UTC (heure d'hiver).
        $page->assertSee('value="2026-10-25T00:30Z"', false)
            ->assertSee('value="2026-10-25T01:30Z"', false)
            ->assertSee('02h30 (heure d’été)')
            ->assertSee('02h30 (heure d’hiver)')
            ->assertSee('<span>01h30</span>', false); // une heure non répétée garde un libellé simple

        // Le GET et le POST vérifient le même instant : chacun des deux « 2 h 30 » se réserve séparément.
        $this->post('/rendez-vous', $this->payload(['desired_at' => '2026-10-25T01:30Z']))->assertRedirect();
        $this->post('/rendez-vous', $this->payload(['desired_at' => '2026-10-25T00:30Z', 'email' => 'ete@example.test']))->assertRedirect();

        $this->assertSame(['2026-10-25 00:30:00', '2026-10-25 01:30:00'], DB::table('appointments')->orderBy('starts_at')->pluck('starts_at')->all());
        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="2026-10-25T00:30Z"', false)
            ->assertDontSee('value="2026-10-25T01:30Z"', false);
    }

    /* ---------- Même calcul de pause : site, enregistrement et gestion (relecture 121f) ---------- */

    /** Plage visio de 9 h à 10 h 30 avec 30 minutes de pause, puis plage sans pause de 10 h 30 à 12 h. */
    private function twoWindowsWithDifferentBreaks(string $localDate): void
    {
        $this->rule($localDate, 'remote', '09:00:00', '10:30:00', bufferMinutes: 30);
        $this->rule($localDate, 'remote', '10:30:00', '12:00:00');
    }

    private function assertVideoListOffers(string $parisTime, bool $expected): void
    {
        $page = $this->get('/rendez-vous')->assertOk()->getContent();
        $this->assertSame(1, preg_match('/data-appointment-channel="remote"(.*?)(data-appointment-channel=|<\/fieldset>)/s', $page, $match));
        $this->assertSame($expected, str_contains($match[1], 'value="'.self::slot($parisTime).'"'));
    }

    private function confirm(Appointment $appointment): TestResponse
    {
        $admin = User::factory()->create(['is_admin' => true]);

        return $this->actingAs($admin)->post(route('admin.appointments.status', $appointment), ['status' => 'confirmed']);
    }

    public function test_the_site_and_the_management_apply_the_same_breaks_from_request_to_confirmation(): void
    {
        $this->mondayMorning();
        $this->twoWindowsWithDifferentBreaks('2026-12-01');

        // 1. Demande publique à 10 h, dans la plage avec pause.
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-01 10:00')]))->assertRedirect();

        // 2. 10 h 30 n'est plus proposé ni accepté : la pause de 30 minutes du rendez-vous de 10 h s'applique.
        $this->assertVideoListOffers('2026-12-01 10:30', false);
        $this->assertVideoListOffers('2026-12-01 11:00', true);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-01 10:30'), 'email' => 'autre@example.test']))->assertSessionHasErrors('desired_at');

        // 3. La gestion confirme le rendez-vous de 10 h sans le compter contre lui-même.
        $appointment = Appointment::query()->sole();
        $this->confirm($appointment)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $appointment->fresh()->status);
    }

    public function test_the_result_does_not_depend_on_the_booking_order(): void
    {
        $this->mondayMorning();
        $this->twoWindowsWithDifferentBreaks('2026-12-02');

        // 10 h 30 d'abord (plage sans pause), puis 10 h (plage avec pause) : refusé, la plus grande pause s'applique.
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-02 10:30')]))->assertRedirect();
        // Le téléphone n'a pas d'horaires réglés : il suit les horaires publiés, sans pause, et peut proposer 10 h.
        // On regarde donc la liste de la visio seulement.
        $this->assertVideoListOffers('2026-12-02 10:00', false);
        $this->assertVideoListOffers('2026-12-02 11:00', true);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-02 10:00'), 'email' => 'autre@example.test']))->assertSessionHasErrors('desired_at');

        $this->confirm(Appointment::query()->sole())->assertSessionHasNoErrors();
        $this->assertSame('confirmed', Appointment::query()->sole()->status);
    }

    public function test_the_management_refuses_exactly_what_the_site_would_refuse(): void
    {
        $this->mondayMorning();
        $this->twoWindowsWithDifferentBreaks('2026-12-03');
        // Deux demandes déjà en attente à 10 h et 10 h 30 (par exemple avant un changement d'horaires).
        $lead = $this->lead();
        foreach (['10:00', '10:30'] as $time) {
            $start = CarbonImmutable::parse('2026-12-03 '.$time, 'Europe/Paris');
            Appointment::create(['lead_id' => $lead->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => 'pending', 'confirmation_mode' => 'manual']);
        }

        foreach (Appointment::query()->get() as $appointment) {
            $this->confirm($appointment)->assertSessionHasErrors('status');
            $this->assertSame('pending', $appointment->fresh()->status);
        }
    }

    /* ---------- Passage à l'heure d'été : bornes qui n'existent pas (relecture 121f) ---------- */

    public function test_a_configured_closing_time_inside_the_spring_forward_gap_stops_at_the_jump(): void
    {
        $this->travelToParis('2027-03-25 07:00');
        // Dimanche 28/03/2027 : de 2 h 00 à 3 h 00, l'heure n'existe pas. Fermeture prévue à 2 h 30.
        $this->rule('2027-03-28', 'remote', '01:00:00', '02:30:00');

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2027-03-28T00:00Z"', false) // 1 h 00
            ->assertSee('value="2027-03-28T00:30Z"', false) // 1 h 30, finit à l'instant du saut
            ->assertDontSee('value="2027-03-28T01:00Z"', false) // 3 h 00 (heure d'été) : après la fermeture
            ->assertDontSee('value="2027-03-28T01:30Z"', false);

        $this->post('/rendez-vous', $this->payload(['desired_at' => '2027-03-28T01:00Z']))->assertSessionHasErrors('desired_at');
    }

    public function test_a_configured_opening_time_inside_the_spring_forward_gap_starts_at_the_jump(): void
    {
        $this->travelToParis('2027-03-25 07:00');
        // Ouverture prévue à 2 h 30, qui n'existe pas : la plage ouvre à 3 h 00 (heure d'été).
        $this->rule('2027-03-28', 'remote', '02:30:00', '04:00:00');

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2027-03-28T01:00Z"', false) // 3 h 00
            ->assertSee('value="2027-03-28T01:30Z"', false) // 3 h 30
            ->assertSee('<span>03h00</span>', false)
            ->assertDontSee('value="2027-03-28T00:30Z"', false);
    }

    public function test_published_hours_follow_the_same_rule_for_the_spring_forward_gap(): void
    {
        $this->travelToParis('2027-03-25 07:00');
        $schedule = config('emet.phone_schedule');
        $schedule[0] = ['enabled' => true, 'start' => '01:00', 'end' => '02:30']; // dimanche
        config(['emet.phone_schedule' => $schedule]);

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2027-03-28T00:00Z"', false)
            ->assertSee('value="2027-03-28T00:30Z"', false)
            ->assertDontSee('value="2027-03-28T01:00Z"', false);
    }

    /* ---------- Heure répétée de l'automne : libellé commun et bornes explicites (point B, 121h) ---------- */

    public function test_the_remaining_repeated_slot_keeps_its_occurrence_label(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '01:00:00', '04:00:00');

        // Le premier « 2 h 30 » (heure d'été) est pris : le second garde sa mention « heure d'hiver ».
        $this->post('/rendez-vous', $this->payload(['desired_at' => '2026-10-25T00:30Z']))->assertRedirect();

        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="2026-10-25T00:30Z"', false)
            ->assertSee('value="2026-10-25T01:30Z"', false)
            ->assertSee('02h30 (heure d’hiver)')
            ->assertDontSee('02h30 (heure d’été)');
    }

    public function test_emails_and_management_show_which_repeated_hour_was_booked(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '01:00:00', '04:00:00');

        $this->post('/rendez-vous', $this->payload(['desired_at' => '2026-10-25T00:30Z', 'email' => 'ete@example.test']))->assertRedirect();
        $this->post('/rendez-vous', $this->payload(['desired_at' => '2026-10-25T01:30Z', 'email' => 'hiver@example.test']))->assertRedirect();

        $summaries = DB::table('outbound_notifications')->where('template', 'rendez_vous_recu')->orderBy('id')->pluck('payload')
            ->map(fn (string $payload): array => json_decode($payload, true))
            ->filter(fn (array $payload): bool => $payload['audience'] === 'client')
            ->pluck('summary')->values()->all();
        $this->assertCount(2, $summaries);
        $this->assertStringContainsString('Date : dimanche 25 octobre 2026 à 2 h 30 (heure d’été), heure de Paris', $summaries[0]);
        $this->assertStringContainsString('Date : dimanche 25 octobre 2026 à 2 h 30 (heure d’hiver), heure de Paris', $summaries[1]);

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.section', 'rendez-vous'))->assertOk()
            ->assertSee('25/10/2026 02:30 (heure d’été)')
            ->assertSee('25/10/2026 02:30 (heure d’hiver)');
    }

    public function test_a_closing_time_in_the_repeated_hour_covers_both_occurrences(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        // Fermeture à 2 h 30 la nuit du 25/10/2026 : la dernière occurrence (heure d'hiver, 01:30 UTC) est retenue.
        $this->rule('2026-10-25', 'remote', '01:00:00', '02:30:00');

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2026-10-24T23:00Z"', false) // 1 h 00
            ->assertSee('value="2026-10-25T00:30Z"', false) // 2 h 30, heure d'été
            ->assertSee('value="2026-10-25T01:00Z"', false) // 2 h 00, heure d'hiver : finit à 2 h 30, heure d'hiver
            ->assertDontSee('value="2026-10-25T01:30Z"', false); // 2 h 30, heure d'hiver : finirait après la fermeture
    }

    public function test_an_opening_time_in_the_repeated_hour_uses_the_first_occurrence(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '02:30:00', '04:00:00');

        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2026-10-25T00:30Z"', false) // 2 h 30, heure d'été : ouverture
            ->assertDontSee('value="2026-10-25T00:00Z"', false) // 2 h 00, heure d'été : avant l'ouverture
            ->assertSee('02h30 (heure d’été)');
    }

    public function test_an_unavailability_entered_during_the_repeated_hour_uses_explicit_occurrences(): void
    {
        $this->travelToParis('2026-10-22 07:00');
        $this->rule('2026-10-25', 'remote', '01:00:00', '04:00:00');
        $admin = User::factory()->create(['is_admin' => true]);

        // Indisponibilité de 2 h 00 à 2 h 30 la nuit du 25/10/2026 : début = première occurrence, fin = dernière.
        $this->actingAs($admin)->post(route('admin.availability.blocks.store'), [
            'starts_at' => '2026-10-25T02:00',
            'ends_at' => '2026-10-25T02:30',
            'label' => 'Test heure répétée',
        ])->assertRedirect();

        $this->assertSame('2026-10-25 00:00:00', DB::table('availability_blocks')->value('starts_at')); // 2 h 00, heure d'été
        $this->assertSame('2026-10-25 01:30:00', DB::table('availability_blocks')->value('ends_at')); // 2 h 30, heure d'hiver

        // Tout ce que l'horloge affiche entre 2 h 00 et 2 h 30 est bloqué, aux deux passages.
        $this->get('/rendez-vous')->assertOk()
            ->assertSee('value="2026-10-24T23:30Z"', false) // 1 h 30, heure d'été : finit à 2 h 00
            ->assertDontSee('value="2026-10-25T00:00Z"', false)
            ->assertDontSee('value="2026-10-25T00:30Z"', false)
            ->assertDontSee('value="2026-10-25T01:00Z"', false)
            ->assertSee('value="2026-10-25T01:30Z"', false); // 2 h 30, heure d'hiver : après la fin

        $this->actingAs($admin)->get(route('admin.section', 'calendrier'))->assertOk()
            ->assertSee('25/10/2026 02:00 (heure d’été) – 25/10/2026 02:30 (heure d’hiver)');

        // Saut du printemps : une heure inexistante est ramenée à l'instant du saut.
        $this->assertSame('2027-03-28 01:00:00', ParisTime::fromLocalInput('2027-03-28T02:30', 'first')->format('Y-m-d H:i:s'));
    }

    /* ---------- Indisponibilités : validées après leur conversion en UTC (121m) ---------- */

    private function storeBlock(string $from, string $to): TestResponse
    {
        $admin = User::factory()->create(['is_admin' => true]);

        return $this->actingAs($admin)->from(route('admin.section', 'calendrier'))
            ->post(route('admin.availability.blocks.store'), ['starts_at' => $from, 'ends_at' => $to]);
    }

    public function test_an_unavailability_inside_the_spring_gap_is_refused_because_both_bounds_meet(): void
    {
        $this->travelToParis('2027-03-25 07:00');

        // 02 h 10 et 02 h 50 n'existent pas le 28/03/2027 : les deux bornes deviennent 03 h 00 (01:00 UTC).
        $this->storeBlock('2027-03-28T02:10', '2027-03-28T02:50')
            ->assertSessionHasErrors('ends_at')
            ->assertSessionDoesntHaveErrors('starts_at');
        $this->assertDatabaseCount('availability_blocks', 0);
    }

    public function test_an_unavailability_starting_in_the_spring_gap_is_accepted_once_converted(): void
    {
        $this->travelToParis('2027-03-25 07:00');

        // 02 h 30 (inexistante) devient 03 h 00 = 01:00 UTC ; 03 h 15 = 01:15 UTC : 15 minutes.
        $this->storeBlock('2027-03-28T02:30', '2027-03-28T03:15')->assertSessionHasNoErrors();
        $this->assertSame('2027-03-28 01:00:00', DB::table('availability_blocks')->value('starts_at'));
        $this->assertSame('2027-03-28 01:15:00', DB::table('availability_blocks')->value('ends_at'));
    }

    public function test_an_unavailability_whose_first_repeated_occurrence_has_started_is_refused(): void
    {
        // Il est 02 h 10, heure d'hiver (01:10 UTC), la nuit du 25/10/2026 : la seconde fois que l'horloge passe 2 h.
        // L'ancien contrôle (« after:now » sur le texte) acceptait ce cas et enregistrait 00:30 UTC, déjà passé.
        $this->travelTo(CarbonImmutable::parse('2026-10-25 01:10', 'UTC'));

        // Le début « 02 h 30 » retient la première occurrence (00:30 UTC) : elle a déjà commencé.
        $this->storeBlock('2026-10-25T02:30', '2026-10-25T03:30')
            ->assertSessionHasErrors('starts_at');
        $this->assertDatabaseCount('availability_blocks', 0);

        // Même refus pendant la première occurrence elle-même (02 h 45, heure d'été = 00:45 UTC).
        $this->travelTo(CarbonImmutable::parse('2026-10-25 00:45', 'UTC'));
        $this->storeBlock('2026-10-25T02:30', '2026-10-25T03:30')
            ->assertSessionHasErrors('starts_at');
        $this->assertDatabaseCount('availability_blocks', 0);
        $this->travelTo(CarbonImmutable::parse('2026-10-25 01:10', 'UTC'));

        // Un début qui n'a pas commencé (03 h 00, après la seconde occurrence) reste accepté.
        $this->storeBlock('2026-10-25T03:00', '2026-10-25T03:30')->assertSessionHasNoErrors();
        $this->assertSame('2026-10-25 02:00:00', DB::table('availability_blocks')->value('starts_at'));
    }

    /** @return array<string, array{string, string, string}> */
    public static function invalidUnavailabilities(): array
    {
        return [
            'format français refusé' => ['01/12/2026 10:00', '2026-12-01T11:00', 'starts_at'],
            'heure impossible' => ['2026-12-01T10:00', '2026-12-01T25:00', 'ends_at'],
            'début passé' => ['2026-11-30T06:00', '2026-11-30T09:00', 'starts_at'],
            'fin égale au début' => ['2026-12-01T10:00', '2026-12-01T10:00', 'ends_at'],
            'fin avant le début' => ['2026-12-01T10:00', '2026-12-01T09:30', 'ends_at'],
        ];
    }

    /** @return array<string, array{string, string, string}> */
    public static function impossibleLocalTimes(): array
    {
        return [
            '60 secondes (cas Codex)' => ['2026-12-02T10:00:60', '2026-12-02T11:00', 'starts_at'],
            '99 secondes' => ['2026-12-02T10:00:99', '2026-12-02T11:00', 'starts_at'],
            '60 minutes' => ['2026-12-02T10:60', '2026-12-02T11:00', 'starts_at'],
            '24 heures' => ['2026-12-02T10:00', '2026-12-02T24:00', 'ends_at'],
            '30 février' => ['2027-02-30T10:00', '2027-02-30T11:00', 'starts_at'],
            '13e mois' => ['2026-13-02T10:00', '2026-12-02T11:00', 'starts_at'],
        ];
    }

    #[DataProvider('impossibleLocalTimes')]
    public function test_an_impossible_local_time_is_refused_before_conversion_and_nothing_is_written(string $from, string $to, string $field): void
    {
        $this->mondayMorning(); // lundi 30/11/2026, 07 h 00 à Paris

        $this->storeBlock($from, $to)->assertSessionHasErrors($field);
        $this->assertDatabaseCount('availability_blocks', 0);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'indisponibilite_creee']);
    }

    public function test_the_jump_fallback_is_reserved_to_the_real_spring_gap(): void
    {
        $day = CarbonImmutable::parse('2026-12-02', 'Europe/Paris');

        // Une valeur hors bornes n'est plus « rabattue » sur un faux saut : elle est refusée.
        foreach (['10:00:60', '10:60', '24:00', '9:00', '10:00:00:00'] as $time) {
            try {
                ParisTime::instantFor($day, $time);
                $this->fail("{$time} aurait dû être refusé.");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }

        $this->assertFalse(ParisTime::isValidLocalInput('2026-12-02T10:00:60'));
        $this->assertTrue(ParisTime::isValidLocalInput('2026-12-02T10:00:59'));
        $this->assertSame('2026-12-02 09:00:59', ParisTime::fromLocalInput('2026-12-02T10:00:59')->format('Y-m-d H:i:s'));

        // Le vrai saut du 28/03/2027 : de 02:00:00 à 02:59:59, l'heure n'existe pas et devient l'instant du saut (01:00 UTC).
        $spring = CarbonImmutable::parse('2027-03-28', 'Europe/Paris');
        $this->assertSame('2027-03-28 01:00:00', ParisTime::instantFor($spring, '02:00')->format('Y-m-d H:i:s'));
        $this->assertSame('2027-03-28 01:00:00', ParisTime::instantFor($spring, '02:59:59')->format('Y-m-d H:i:s'));
        $this->assertSame('2027-03-28 00:59:00', ParisTime::instantFor($spring, '01:59')->format('Y-m-d H:i:s'));
        $this->assertSame('2027-03-28 01:00:00', ParisTime::instantFor($spring, '03:00')->format('Y-m-d H:i:s'));
    }

    /* ---------- Statut d'un rendez-vous : transitions permises, sous le verrou (121r) ---------- */

    private function appointmentAt(string $parisTime, string $status = 'pending'): Appointment
    {
        $start = CarbonImmutable::parse($parisTime, 'Europe/Paris');

        return Appointment::create(['lead_id' => $this->lead()->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => $status, 'confirmation_mode' => 'manual']);
    }

    private function setStatus(Appointment $appointment, string $status): TestResponse
    {
        $admin = User::factory()->create(['is_admin' => true]);

        return $this->actingAs($admin)->from(route('admin.section', 'rendez-vous'))
            ->post(route('admin.appointments.status', $appointment), ['status' => $status]);
    }

    private function assertNoStatusEmail(): void
    {
        $this->assertSame(0, DB::table('outbound_notifications')->whereIn('template', ['rendez_vous_confirme', 'rendez_vous_refuse', 'rendez_vous_annule'])->count());
    }

    public function test_a_past_request_cannot_be_confirmed_and_no_email_is_queued(): void
    {
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00');

        // Cas Codex : la demande du 2 décembre, confirmée le 3.
        $this->travelToParis('2026-12-03 09:00');
        $this->setStatus($appointment, 'confirmed')->assertSessionHasErrors('status');
        $this->assertSame('pending', $appointment->fresh()->status);
        $this->assertNoStatusEmail();
        $this->assertDatabaseMissing('audit_logs', ['action' => 'changement_statut']);

        // Le refus vaut dès que le début est atteint, à la minute près.
        $other = $this->appointmentAt('2026-12-03 11:00');
        $this->travelToParis('2026-12-03 11:00');
        $this->setStatus($other, 'confirmed')->assertSessionHasErrors('status');
        $this->assertSame('pending', $other->fresh()->status);
        $this->assertNoStatusEmail();
    }

    /** @return array<string, array{string}> */
    public static function changesAfterTheStart(): array
    {
        return ['refuser' => ['declined'], 'annuler' => ['cancelled']];
    }

    #[DataProvider('changesAfterTheStart')]
    public function test_a_started_appointment_cannot_be_declined_or_cancelled(string $status): void
    {
        $pending = $this->appointmentAt('2026-12-02 10:00');
        $confirmed = $this->appointmentAt('2026-12-02 14:00', 'confirmed');
        $this->travelToParis('2026-12-02 15:00');

        $this->setStatus($pending, $status)->assertSessionHasErrors('status');
        $this->setStatus($confirmed, 'cancelled')->assertSessionHasErrors('status');
        $this->assertSame('pending', $pending->fresh()->status);
        $this->assertSame('confirmed', $confirmed->fresh()->status);
        $this->assertNoStatusEmail();
    }

    public function test_confirming_twice_sends_a_single_email(): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00');

        $this->setStatus($appointment, 'confirmed')->assertSessionHasNoErrors();
        // Second clic, ou second onglet resté sur l'ancien état : refusé, sans second e-mail.
        $this->setStatus($appointment, 'confirmed')->assertSessionHasErrors('status');

        $this->assertSame('confirmed', $appointment->fresh()->status);
        $this->assertSame(1, DB::table('outbound_notifications')->where('template', 'rendez_vous_confirme')->count());
        $this->assertSame(1, DB::table('audit_logs')->where('action', 'changement_statut')->count());
    }

    /** @return array<string, array{string, string, bool}> */
    public static function statusTransitions(): array
    {
        return [
            'en attente → confirmé' => ['pending', 'confirmed', true],
            'en attente → refusé' => ['pending', 'declined', true],
            'en attente → annulé' => ['pending', 'cancelled', true],
            'confirmé → annulé' => ['confirmed', 'cancelled', true],
            'confirmé → refusé' => ['confirmed', 'declined', false],
            'refusé → confirmé' => ['declined', 'confirmed', false],
            'refusé → annulé' => ['declined', 'cancelled', false],
            'annulé → confirmé' => ['cancelled', 'confirmed', false],
            'annulé → refusé' => ['cancelled', 'declined', false],
            'refusé → refusé' => ['declined', 'declined', false],
            'annulé → annulé' => ['cancelled', 'cancelled', false],
        ];
    }

    #[DataProvider('statusTransitions')]
    public function test_only_allowed_status_transitions_are_applied(string $from, string $to, bool $allowed): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00', $from);

        $response = $this->setStatus($appointment, $to);

        if ($allowed) {
            $response->assertSessionHasNoErrors();
            $this->assertSame($to, $appointment->fresh()->status);
            $this->assertSame(1, DB::table('outbound_notifications')->whereIn('template', ['rendez_vous_confirme', 'rendez_vous_refuse', 'rendez_vous_annule'])->count());
        } else {
            $response->assertSessionHasErrors('status');
            $this->assertSame($from, $appointment->fresh()->status);
            $this->assertNoStatusEmail();
        }
    }

    public function test_the_management_only_offers_the_status_changes_that_will_be_accepted(): void
    {
        $this->travelToParis('2026-12-02 12:00');
        $past = $this->appointmentAt('2026-12-02 10:00');
        $pending = $this->appointmentAt('2026-12-03 10:00');
        $confirmed = $this->appointmentAt('2026-12-03 14:00', 'confirmed');
        $declined = $this->appointmentAt('2026-12-04 10:00', 'declined');
        $admin = User::factory()->create(['is_admin' => true]);

        $page = $this->actingAs($admin)->get(route('admin.section', 'rendez-vous'))->assertOk()->getContent();
        $formFor = fn (Appointment $appointment): bool => str_contains($page, 'action="'.route('admin.appointments.status', $appointment).'"');

        $this->assertFalse($formFor($past));
        $this->assertTrue($formFor($pending));
        $this->assertTrue($formFor($confirmed));
        $this->assertFalse($formFor($declined));
        $this->assertStringContainsString('Rendez-vous commencé ou passé', $page);
        $this->assertStringContainsString('Statut définitif', $page);

        // Le rendez-vous confirmé ne propose que l'annulation.
        $this->assertSame(1, preg_match('#action="'.preg_quote(route('admin.appointments.status', $confirmed), '#').'".*?</form>#s', $page, $form));
        $this->assertStringContainsString('value="cancelled"', $form[0]);
        $this->assertStringNotContainsString('value="confirmed"', $form[0]);
        $this->assertStringNotContainsString('value="declined"', $form[0]);

        // Le tableau de bord ne compte et ne liste plus la demande passée comme « à confirmer ».
        $dashboard = $this->get(route('admin.section', 'tableau-de-bord'))->assertOk();
        $this->assertSame(1, Appointment::query()->awaitingDecision()->count());
        $dashboard->assertSee('03/12/2026 10:00')->assertDontSee('02/12/2026 10:00');
    }

    public function test_a_status_change_waits_for_the_calendar_lock(): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00');

        // Une réservation ou une confirmation est en cours sur ce jour : l'annulation attend, rien ne change.
        $held = \Illuminate\Support\Facades\Cache::lock('emet-calendar-2026-12-02', 15);
        $this->assertTrue($held->get());

        try {
            $this->setStatus($appointment, 'cancelled')->assertSessionHasErrors('status');
        } finally {
            $held->release();
        }

        $this->assertSame('pending', $appointment->fresh()->status);
        $this->assertNoStatusEmail();

        $this->setStatus($appointment, 'cancelled')->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $appointment->fresh()->status);
    }

    /* ---------- Tout ou rien : rendez-vous, audit et e-mails dans une seule transaction (121t, point 1) ---------- */

    /** Simule une file des e-mails indisponible : toute écriture dans outbound_notifications échoue. */
    private function breakTheEmailQueue(): void
    {
        DB::statement("CREATE TRIGGER emet_test_queue_down BEFORE INSERT ON outbound_notifications BEGIN SELECT RAISE(ABORT, 'file des e-mails indisponible'); END");
    }

    private function repairTheEmailQueue(): void
    {
        DB::statement('DROP TRIGGER emet_test_queue_down');
    }

    public function test_a_booking_is_not_kept_when_its_emails_cannot_be_queued_and_a_retry_works(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->mondayMorning();
        $this->rule('2026-12-01', 'remote', '09:00:00', '12:00:00');

        $this->breakTheEmailQueue();
        // Pas d'erreur 500 : le visiteur est invité à réessayer.
        $this->post('/rendez-vous', $this->payload())->assertRedirect()->assertSessionHasErrors('desired_at');
        $this->assertStringContainsString('réessayez', session('errors')->first('desired_at'));

        // Rien n'a été gardé : ni prospect, ni créneau occupé, ni e-mail.
        $this->assertDatabaseCount('appointments', 0);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('outbound_notifications', 0);

        // La file revient : le même créneau est toujours libre et le nouvel essai réussit, e-mails en file.
        $this->repairTheEmailQueue();
        $this->get('/rendez-vous')->assertSee('value="'.self::slot('2026-12-01 10:30').'"', false);
        $this->post('/rendez-vous', $this->payload())->assertRedirect(route('requests.thanks', ['type' => 'appointment']));
        $this->assertDatabaseCount('appointments', 1);
        $this->assertSame(1, DB::table('outbound_notifications')->where('template', 'rendez_vous_recu')->count());
    }

    public function test_a_status_change_is_not_kept_when_its_email_cannot_be_queued_and_a_retry_works(): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00');

        $this->breakTheEmailQueue();
        // Pas d'erreur 500 : la gestion invite à réessayer.
        $this->setStatus($appointment, 'confirmed')->assertRedirect()->assertSessionHasErrors('status');
        $this->assertStringContainsString('réessayez', session('errors')->first('status'));

        // Ni statut « confirmed », ni audit, ni e-mail.
        $this->assertSame('pending', $appointment->fresh()->status);
        $this->assertDatabaseMissing('audit_logs', ['action' => 'changement_statut']);
        $this->assertNoStatusEmail();

        $this->repairTheEmailQueue();
        $this->setStatus($appointment, 'confirmed')->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $appointment->fresh()->status);
        $this->assertSame(1, DB::table('audit_logs')->where('action', 'changement_statut')->count());
        $this->assertSame(1, DB::table('outbound_notifications')->where('template', 'rendez_vous_confirme')->count());
    }

    public function test_queued_emails_are_sent_only_when_the_caller_delivers_them(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $this->mondayMorning();
        $appointment = $this->appointmentAt('2026-12-02 10:00', 'confirmed');
        $notifications = app(DeliverSubmissionNotifications::class);

        // Transaction annulée après la mise en file : la ligne disparaît et aucun e-mail n'est parti.
        try {
            $notifications->queueOnly(fn () => DB::transaction(function () use ($notifications, $appointment): void {
                $notifications->appointmentStatusChanged($appointment, 'confirmed');
                throw new \RuntimeException('annulation');
            }));
        } catch (\RuntimeException) {
        }

        Mail::assertNothingSent();
        $this->assertDatabaseCount('outbound_notifications', 0);

        // Transaction validée : l'e-mail attend en file, sans être envoyé…
        [, $queued] = $notifications->queueOnly(fn () => DB::transaction(fn () => $notifications->appointmentStatusChanged($appointment, 'confirmed')));
        $this->assertCount(1, $queued);
        Mail::assertNothingSent();
        $this->assertSame('pending', DB::table('outbound_notifications')->value('status'));

        // … jusqu'à ce que l'appelant le livre, après avoir libéré son verrou.
        $notifications->deliverQueued($queued);
        Mail::assertSent(SubmissionReceived::class);

        // En dehors de queueOnly(), l'envoi reste immédiat (devis, demandes, assistant…).
        $notifications->appointmentStatusChanged($appointment, 'confirmed');
        Mail::assertSentCount(2);
    }

    /* ---------- L'envoi SMTP ne tient plus le verrou du jour (121w, point 2) ---------- */

    /** Transport e-mail de test, lent : $duringSend s'exécute pendant l'envoi du premier e-mail. */
    private function useSlowMailTransport(callable $duringSend): void
    {
        $once = false;
        Mail::extend('lent', fn () => new class(function () use (&$once, $duringSend): void {
            if (! $once) {
                $once = true;
                $duringSend();
            }
        }) extends \Symfony\Component\Mailer\Transport\AbstractTransport {
            public function __construct(private \Closure $duringSend)
            {
                parent::__construct();
            }

            protected function doSend(\Symfony\Component\Mailer\SentMessage $message): void
            {
                ($this->duringSend)();
            }

            public function __toString(): string
            {
                return 'lent://test';
            }
        });
        config(['mail.mailers.lent' => ['transport' => 'lent'], 'mail.default' => 'lent']);
    }

    public function test_a_second_booking_of_the_same_day_is_accepted_while_the_first_email_is_being_sent(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->mondayMorning();
        $this->rule('2026-12-01', 'remote', '09:00:00', '12:00:00');

        $second = 'pas tenté';
        $this->useSlowMailTransport(function () use (&$second): void {
            // Pendant l'envoi de l'accusé de réception de 10 h 30, une autre personne demande 11 h 00, le même jour.
            $second = app(\App\Actions\BookAppointment::class)->handle(
                $this->payload(['desired_at' => self::slot('2026-12-01 11:00'), 'email' => 'deuxieme@example.test']),
                '127.0.0.2',
            );
        });

        $this->post('/rendez-vous', $this->payload())->assertRedirect(route('requests.thanks', ['type' => 'appointment']));

        $this->assertInstanceOf(Appointment::class, $second, 'La deuxième demande ne doit pas être refusée pendant l’envoi.');
        $this->assertSame(
            [self::slot('2026-12-01 10:30'), self::slot('2026-12-01 11:00')],
            Appointment::query()->orderBy('starts_at')->get()->map(fn (Appointment $a): string => PublicAppointmentSlots::slotValue($a->starts_at))->all(),
        );
        $this->assertGreaterThan(0, DB::table('outbound_notifications')->where('status', 'accepted_by_transport')->count());
    }

    public function test_a_booking_of_the_same_day_is_accepted_while_a_confirmation_email_is_being_sent(): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-02', 'remote', '09:00:00', '12:00:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00');

        $booked = 'pas tenté';
        $this->useSlowMailTransport(function () use (&$booked): void {
            // Pendant l'envoi de la confirmation, une demande publique arrive pour 11 h 00, le même jour.
            $booked = app(\App\Actions\BookAppointment::class)->handle(
                $this->payload(['desired_at' => self::slot('2026-12-02 11:00'), 'email' => 'public@example.test']),
                '127.0.0.3',
            );
        });

        $this->setStatus($appointment, 'confirmed')->assertSessionHasNoErrors();

        $this->assertSame('confirmed', $appointment->fresh()->status);
        $this->assertInstanceOf(Appointment::class, $booked, 'La demande publique ne doit pas être refusée pendant l’envoi de la confirmation.');
    }

    /* ---------- Rappels : marqueur et e-mail dans la même transaction (121w, point 1) ---------- */

    public function test_a_reminder_lost_to_a_queue_failure_is_created_again_on_the_next_run(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $this->travelToParis('2026-12-01 10:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00', 'confirmed');

        // La file des e-mails est en panne : rien n'est marqué, rien n'est envoyé, la commande ne plante pas.
        $this->breakTheEmailQueue();
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);
        $this->assertNull($appointment->fresh()->reminder_attempted_at);
        $this->assertDatabaseCount('outbound_notifications', 0);
        Mail::assertNothingSent();

        // La file revient : le passage suivant crée et envoie le rappel, une seule fois.
        $this->repairTheEmailQueue();
        $this->travelToParis('2026-12-01 10:15');
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

        $this->assertNotNull($appointment->fresh()->reminder_attempted_at);
        $this->assertSame(1, DB::table('outbound_notifications')->where('template', 'rendez_vous_rappel')->count());
        Mail::assertSentCount(1);
    }

    /* ---------- Reprise des e-mails : pas d'annonce après le début du rendez-vous (121t, point 2) ---------- */

    private function queuedEmail(Appointment $appointment, string $template): int
    {
        return DB::table('outbound_notifications')->insertGetId([
            'lead_id' => $appointment->lead_id,
            'recipient' => 'client@example.test',
            'template' => $template,
            'status' => 'failed',
            'payload' => json_encode(['reference_id' => $appointment->id, 'audience' => 'client', 'summary' => 'Rendez-vous'], JSON_THROW_ON_ERROR),
            'attempt_count' => 1,
            'next_attempt_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_a_late_confirmation_email_is_not_sent_once_the_appointment_has_started(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();

        // Cas Codex : confirmé à 10 h 25 pour 10 h 30, transport en panne ; reprise à 10 h 35.
        $this->travelToParis('2026-12-02 10:25');
        $appointment = $this->appointmentAt('2026-12-02 10:30', 'confirmed');
        $id = $this->queuedEmail($appointment, 'rendez_vous_confirme');

        $this->travelToParis('2026-12-02 10:35');
        $results = app(DeliverSubmissionNotifications::class)->retryDue();

        Mail::assertNothingSent();
        $this->assertSame(1, $results['needs_review']);
        $row = DB::table('outbound_notifications')->find($id);
        $this->assertSame('failed', $row->status);
        $this->assertNull($row->next_attempt_at);
        $this->assertStringContainsString('déjà commencé', $row->failure_reason);
    }

    /** @return array<string, array{string, string, bool}> */
    public static function lateAppointmentEmails(): array
    {
        return [
            'accusé de réception' => ['pending', 'rendez_vous_recu', false],
            'confirmation' => ['confirmed', 'rendez_vous_confirme', false],
            'rappel' => ['confirmed', 'rendez_vous_rappel', false],
            // Un refus ou une annulation reste une information utile, même en retard.
            'refus' => ['declined', 'rendez_vous_refuse', true],
            'annulation' => ['cancelled', 'rendez_vous_annule', true],
        ];
    }

    #[DataProvider('lateAppointmentEmails')]
    public function test_only_emails_that_announce_the_appointment_stop_at_its_start(string $status, string $template, bool $sentLate): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $this->travelToParis('2026-12-02 09:00');
        $appointment = $this->appointmentAt('2026-12-02 10:30', $status);

        // Avant le début : l'e-mail part.
        $this->queuedEmail($appointment, $template);
        app(DeliverSubmissionNotifications::class)->retryDue();
        Mail::assertSentCount(1);
        // Le faux transport des tests ne renvoie pas d'accusé : on retire cette première ligne pour ne compter que la suivante.
        DB::table('outbound_notifications')->delete();

        // Au début exact du rendez-vous : seuls le refus et l'annulation partent encore.
        $this->travelToParis('2026-12-02 10:30');
        $this->queuedEmail($appointment, $template);
        app(DeliverSubmissionNotifications::class)->retryDue();
        Mail::assertSentCount($sentLate ? 2 : 1);
    }

    /* ---------- Rappels : planifiés, et un seul par rendez-vous (décision du cerveau, 121u) ---------- */

    public function test_appointment_reminders_run_at_every_scheduler_pass_without_overlapping(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('app:send-appointment-reminders')
            ->assertExitCode(0);

        $event = collect(app(\Illuminate\Console\Scheduling\Schedule::class)->events())
            ->first(fn ($event): bool => str_contains((string) $event->command, 'app:send-appointment-reminders'));

        $this->assertNotNull($event, 'La commande des rappels doit être planifiée.');
        // À chaque passage du planificateur, quelle que soit la cadence du déclencheur IONOS.
        $this->assertSame('* * * * *', $event->expression);
        $this->assertTrue($event->withoutOverlapping, 'Deux exécutions des rappels ne doivent jamais se chevaucher.');
    }

    public function test_two_reminder_runs_in_a_row_send_a_single_reminder(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $this->travelToParis('2026-12-01 10:00');
        $appointment = $this->appointmentAt('2026-12-02 10:00', 'confirmed'); // dans 24 heures : dans la fenêtre de 23 à 25 h

        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);
        $this->travelToParis('2026-12-01 10:15'); // exécution suivante du planificateur : toujours dans la fenêtre
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

        Mail::assertSentCount(1);
        $this->assertSame(1, DB::table('outbound_notifications')->where('template', 'rendez_vous_rappel')->count());
        $this->assertNotNull($appointment->fresh()->reminder_attempted_at);
    }

    /* ---------- Téléphone : validé et normalisé côté serveur (121t, point 3) ---------- */

    /** @return array<string, array{string, string}> */
    public static function validPhones(): array
    {
        return [
            'mobile collé' => ['0612345678', '+33612345678'],
            'mobile avec espaces' => ['06 12 34 56 78', '+33612345678'],
            'avec points' => ['04.94.12.34.56', '+33494123456'],
            'avec tirets' => ['06-12-34-56-78', '+33612345678'],
            '+33' => ['+33 6 12 34 56 78', '+33612345678'],
            '+33 (0)' => ['+33 (0)6 12 34 56 78', '+33612345678'],
            '0033' => ['0033 6 12 34 56 78', '+33612345678'],
            'Royaume-Uni' => ['+44 20 7946 0958', '+442079460958'],
            'Belgique en 00' => ['0032 2 123 45 67', '+3221234567'],
            'Suisse' => ['+41 44 668 18 00', '+41446681800'],
        ];
    }

    #[DataProvider('validPhones')]
    public function test_a_valid_phone_is_accepted_and_stored_in_international_format(string $typed, string $stored): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-01', 'remote', '09:00:00', '12:00:00');

        $this->post('/rendez-vous', $this->payload(['phone' => $typed]))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($stored, Lead::query()->sole()->phone);
        $this->assertDatabaseCount('appointments', 1);
    }

    /** @return array<string, array{string, string}> */
    public static function invalidPhones(): array
    {
        return [
            'injoignable (cas Codex), téléphone' => ['injoignable', 'phone'],
            'injoignable, visio' => ['injoignable', 'remote'],
            'trop court' => ['06 12 34', 'phone'],
            'trop long' => ['06 12 34 56 78 9', 'phone'],
            'sans 0 ni indicatif' => ['612345678', 'phone'],
            '+33 trop court' => ['+33 6 12 34 56', 'phone'],
            'indicatif seul' => ['+33', 'phone'],
            'international trop court' => ['+44 123', 'phone'],
            'international trop long' => ['+44 1234 5678 9012 345', 'phone'],
            'lettres mêlées' => ['06 12 AB 56 78', 'phone'],
            'deux +' => ['++33612345678', 'phone'],
        ];
    }

    #[DataProvider('invalidPhones')]
    public function test_an_invalid_phone_books_nothing(string $typed, string $channel): void
    {
        $this->mondayMorning();
        $this->rule('2026-12-01', 'remote', '09:00:00', '12:00:00');

        $this->post('/rendez-vous', $this->payload(['phone' => $typed, 'appointment_type' => $channel]))->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('appointments', 0);
        $this->assertDatabaseCount('leads', 0);
        $this->assertDatabaseCount('outbound_notifications', 0);
    }

    /* ---------- Gestion : les rendez-vous à venir d'abord (121t, amélioration) ---------- */

    public function test_the_appointment_list_shows_upcoming_appointments_first(): void
    {
        $this->travelToParis('2026-12-02 12:00');
        $this->appointmentAt('2026-11-28 10:00', 'confirmed');
        $this->appointmentAt('2026-12-05 10:00');
        $this->appointmentAt('2026-12-01 10:00');
        $this->appointmentAt('2026-12-03 10:00');
        $admin = User::factory()->create(['is_admin' => true]);

        $page = $this->actingAs($admin)->get(route('admin.section', 'rendez-vous'))->assertOk()->getContent();
        preg_match_all('#(\d{2}/\d{2}/2026) 10:00#', $page, $dates);

        // À venir, du plus proche au plus lointain, puis passés, du plus récent au plus ancien.
        $this->assertSame(['03/12/2026', '05/12/2026', '01/12/2026', '28/11/2026'], $dates[1]);
    }

    #[DataProvider('invalidUnavailabilities')]
    public function test_an_invalid_unavailability_is_refused(string $from, string $to, string $field): void
    {
        $this->mondayMorning(); // lundi 30/11/2026, 07 h 00 à Paris

        $this->storeBlock($from, $to)->assertSessionHasErrors($field);
        $this->assertDatabaseCount('availability_blocks', 0);
    }

    public function test_paris_time_conversion_is_explicit(): void
    {
        $fallBack = CarbonImmutable::parse('2026-10-25', 'Europe/Paris');
        $this->assertSame('2026-10-25T00:30Z', PublicAppointmentSlots::slotValue(ParisTime::instantFor($fallBack, '02:30', 'first')));
        $this->assertSame('2026-10-25T01:30Z', PublicAppointmentSlots::slotValue(ParisTime::instantFor($fallBack, '02:30', 'last')));
        $this->assertSame('2026-10-25T09:00Z', PublicAppointmentSlots::slotValue(ParisTime::instantFor($fallBack, '10:00', 'last')));

        $springForward = CarbonImmutable::parse('2027-03-28', 'Europe/Paris');
        $this->assertSame('2027-03-28T01:00Z', PublicAppointmentSlots::slotValue(ParisTime::instantFor($springForward, '02:30', 'first')));
        $this->assertSame('2027-03-28T01:00Z', PublicAppointmentSlots::slotValue(ParisTime::instantFor($springForward, '02:30', 'last')));

        $this->assertSame('25/10/2026 à 02h30 (heure d’été)', ParisTime::format(CarbonImmutable::parse('2026-10-25 00:30', 'UTC')));
        $this->assertSame('25/10/2026 à 02h30 (heure d’hiver)', ParisTime::format(CarbonImmutable::parse('2026-10-25 01:30', 'UTC')));
        $this->assertSame('25/10/2026 à 03h30', ParisTime::format(CarbonImmutable::parse('2026-10-25 02:30', 'UTC')));
    }

    /* ---------- Heures : UTC en base, Paris à l'affichage ---------- */

    /** @return array<string, array{string, string, string}> */
    public static function bookings(): array
    {
        return [
            'hiver' => ['2026-11-30 07:00', '2026-12-01 10:30', '2026-12-01 09:30:00'],
            'été' => ['2027-06-14 07:00', '2027-06-15 10:30', '2027-06-15 08:30:00'],
            'veille du passage à l’heure d’hiver (25/10/2026)' => ['2026-10-22 07:00', '2026-10-23 10:00', '2026-10-23 08:00:00'],
            'lendemain du passage à l’heure d’hiver' => ['2026-10-22 07:00', '2026-10-26 10:00', '2026-10-26 09:00:00'],
            'veille du passage à l’heure d’été (28/03/2027)' => ['2027-03-25 07:00', '2027-03-26 10:00', '2027-03-26 09:00:00'],
            'lendemain du passage à l’heure d’été' => ['2027-03-25 07:00', '2027-03-29 10:00', '2027-03-29 08:00:00'],
        ];
    }

    #[DataProvider('bookings')]
    public function test_a_booked_slot_is_stored_in_utc_and_shown_at_the_chosen_paris_time(string $now, string $parisSlot, string $storedUtc): void
    {
        $this->travelToParis($now);
        $value = self::slot($parisSlot);

        $this->post('/rendez-vous', $this->payload(['desired_at' => $value]))->assertRedirect();

        $appointment = Appointment::query()->sole();
        $this->assertSame($storedUtc, DB::table('appointments')->value('starts_at'));
        $this->assertSame('UTC', $appointment->starts_at->getTimezone()->getName());
        $this->assertSame($parisSlot, $appointment->starts_at->setTimezone('Europe/Paris')->format('Y-m-d H:i'));
        $this->assertSame(30, (int) $appointment->starts_at->diffInMinutes($appointment->ends_at));

        // Le créneau pris n'est plus proposé.
        $this->get('/rendez-vous')->assertOk()->assertDontSee('value="'.$value.'"', false);
    }

    public function test_the_two_utc_hours_of_the_fall_back_night_stay_distinct(): void
    {
        // Nuit du 25/10/2026 : 00:30 UTC et 01:30 UTC s'affichent tous deux « 02:30 » à Paris,
        // mais restent deux instants différents, dans le bon ordre.
        $leadId = $this->lead()->id;
        DB::table('appointments')->insert([
            ['lead_id' => $leadId, 'appointment_type' => 'remote', 'duration_minutes' => 60, 'starts_at' => '2026-10-25 00:30:00', 'ends_at' => '2026-10-25 01:30:00', 'status' => 'confirmed', 'confirmation_mode' => 'manual'],
            ['lead_id' => $leadId, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => '2026-10-25 01:30:00', 'ends_at' => '2026-10-25 02:00:00', 'status' => 'confirmed', 'confirmation_mode' => 'manual'],
        ]);

        [$first, $second] = Appointment::query()->orderBy('starts_at')->get()->all();

        $this->assertSame('02:30 +02:00', $first->starts_at->setTimezone('Europe/Paris')->format('H:i P'));
        $this->assertSame('02:30 +01:00', $second->starts_at->setTimezone('Europe/Paris')->format('H:i P'));
        $this->assertTrue($first->starts_at->lt($second->starts_at));
        $this->assertTrue($first->ends_at->gt($first->starts_at), 'Un rendez-vous qui traverse le changement d’heure finit après avoir commencé.');
        $this->assertSame(60, (int) $first->starts_at->diffInMinutes($first->ends_at));

        // Réenregistrer les modèles ne change rien : aucune heure n'est confondue.
        $first->status = 'pending';
        $first->save();
        $second->status = 'pending';
        $second->save();
        $this->assertSame(['2026-10-25 00:30:00', '2026-10-25 01:30:00'], DB::table('appointments')->orderBy('id')->pluck('starts_at')->all());
        $this->assertSame(['2026-10-25 01:30:00', '2026-10-25 02:00:00'], DB::table('appointments')->orderBy('id')->pluck('ends_at')->all());
    }

    public function test_dates_written_from_paris_times_are_stored_in_utc(): void
    {
        $block = AvailabilityBlock::create([
            'starts_at' => CarbonImmutable::parse('2027-03-28 03:30', 'Europe/Paris'), // juste après le passage à l'heure d'été
            'ends_at' => CarbonImmutable::parse('2027-03-28 04:00', 'Europe/Paris'),
        ]);

        $this->assertSame('2027-03-28 01:30:00', DB::table('availability_blocks')->value('starts_at'));
        $this->assertSame('03:30', $block->fresh()->starts_at->setTimezone('Europe/Paris')->format('H:i'));
    }

    public function test_existing_rows_already_written_in_utc_need_no_conversion(): void
    {
        $this->mondayMorning();
        // Écrit comme le faisait l'ancien code : 10 h 30 à Paris = 09:30 UTC en hiver.
        DB::table('availability_blocks')->insert(['starts_at' => '2026-12-01 09:30:00', 'ends_at' => '2026-12-01 10:00:00']);

        $this->get('/rendez-vous')->assertOk()
            ->assertDontSee('value="'.self::slot('2026-12-01 10:30').'"', false)
            ->assertSee('value="'.self::slot('2026-12-01 10:00').'"', false);
        $this->post('/rendez-vous', $this->payload(['desired_at' => self::slot('2026-12-01 10:30')]))->assertSessionHasErrors('desired_at');
        $this->assertSame('10:30', AvailabilityBlock::query()->sole()->starts_at->setTimezone('Europe/Paris')->format('H:i'));
    }

    /** @return array<string, array{string, string, bool}> */
    public static function reminders(): array
    {
        return [
            // [heure de Paris du rendez-vous, heure de Paris de l'envoi, rappel attendu]
            'hiver, 24 h avant' => ['2026-12-01 10:30', '2026-11-30 10:30', true],
            'été, 24 h avant' => ['2027-06-15 10:30', '2027-06-14 10:30', true],
            'à cheval sur l’heure d’hiver : même heure la veille = 25 h' => ['2026-10-26 10:00', '2026-10-25 10:00', true],
            'à cheval sur l’heure d’hiver : 24 h réelles' => ['2026-10-25 10:00', '2026-10-24 11:00', true],
            'à cheval sur l’heure d’été : même heure la veille = 23 h' => ['2027-03-29 10:00', '2027-03-28 10:00', true],
            'trop tôt (26 h avant)' => ['2026-12-01 10:30', '2026-11-30 08:30', false],
            'trop tard (22 h avant)' => ['2026-12-01 10:30', '2026-11-30 12:30', false],
        ];
    }

    #[DataProvider('reminders')]
    public function test_reminders_are_sent_23_to_25_real_hours_ahead(string $appointmentAt, string $runAt, bool $expected): void
    {
        $start = CarbonImmutable::parse($appointmentAt, 'Europe/Paris');
        $appointment = Appointment::create(['lead_id' => $this->lead()->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => 'confirmed', 'confirmation_mode' => 'manual']);

        $this->travelToParis($runAt);
        $this->artisan('app:send-appointment-reminders')->assertExitCode(0);

        $this->assertSame($expected, $appointment->fresh()->reminder_attempted_at !== null);
    }

    /* ---------- Purge ---------- */

    /** @return array<string, array{string}> */
    public static function pastStatuses(): array
    {
        return ['passé, resté à confirmer' => ['pending'], 'passé, confirmé' => ['confirmed']];
    }

    #[DataProvider('pastStatuses')]
    public function test_past_appointments_no_longer_block_the_purge(string $status): void
    {
        config(['emet.retention.enabled' => true]);
        $this->mondayMorning();

        $stale = Lead::create(['name' => 'Ancien', 'email' => 'ancien@example.test', 'status' => 'rendez_vous_a_confirmer', 'source' => 'rendez_vous', 'last_inbound_contact_at' => now()->subYears(4)]);
        Appointment::create(['lead_id' => $stale->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => now()->subYears(4), 'ends_at' => now()->subYears(4)->addMinutes(30), 'status' => $status, 'confirmation_mode' => 'manual']);

        $upcoming = Lead::create(['name' => 'À venir', 'email' => 'avenir@example.test', 'status' => 'rendez_vous_a_confirmer', 'source' => 'rendez_vous', 'last_inbound_contact_at' => now()->subYears(4)]);
        Appointment::create(['lead_id' => $upcoming->id, 'appointment_type' => 'remote', 'duration_minutes' => 30, 'starts_at' => now()->addDays(2), 'ends_at' => now()->addDays(2)->addMinutes(30), 'status' => $status, 'confirmation_mode' => 'manual']);

        $this->artisan('app:prune-expired-submissions', ['--execute' => true]);

        $this->assertDatabaseMissing('leads', ['id' => $stale->id]);
        $this->assertDatabaseHas('leads', ['id' => $upcoming->id]);
    }
}
