<?php

namespace Tests\Feature;

use App\Mail\SubmissionReceived;
use App\Models\Appointment;
use App\Models\Lead;
use App\Services\DeliverSubmissionNotifications;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Les 5 e-mails de rendez-vous, au niveau « grand produit » (demande du cerveau, 25/11/2026) :
 * un en-tête propre à chacun, le mode en français, une salutation sans prénom, la date et l'heure de Paris
 * en toutes lettres, ce que le client doit faire, et comment modifier ou annuler.
 */
class AppointmentEmailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.default' => 'smtp', 'emet.notification_email' => 'equipe@example.test']);
        Mail::fake();
        $this->travelTo(CarbonImmutable::parse('2026-11-30 09:00', 'Europe/Paris'));
    }

    private function appointment(string $type = 'remote', string $parisTime = '2026-12-01 10:30', string $status = 'confirmed'): Appointment
    {
        $lead = Lead::create(['name' => 'Camille Exemple', 'email' => 'client@example.test', 'phone' => '+33612345678', 'status' => 'rendez_vous_reserve', 'source' => 'rendez_vous']);
        $start = CarbonImmutable::parse($parisTime, 'Europe/Paris');

        return Appointment::create(['lead_id' => $lead->id, 'appointment_type' => $type, 'duration_minutes' => 30, 'starts_at' => $start, 'ends_at' => $start->addMinutes(30), 'status' => $status, 'confirmation_mode' => 'manual'])->load('lead');
    }

    /** Envoie l'e-mail du modèle demandé et rend son HTML (le client, pas l'équipe). */
    private function sentHtml(string $template, Appointment $appointment): string
    {
        $notifications = app(DeliverSubmissionNotifications::class);
        match ($template) {
            'rendez_vous_recu' => $notifications->forAppointment($appointment),
            'rendez_vous_confirme' => $notifications->appointmentStatusChanged($appointment, 'confirmed'),
            'rendez_vous_refuse' => $notifications->appointmentStatusChanged($appointment, 'declined'),
            'rendez_vous_annule' => $notifications->appointmentStatusChanged($appointment, 'cancelled'),
            'rendez_vous_rappel' => $notifications->forAppointmentReminder($appointment),
        };

        $mail = Mail::sent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->template === $template && $mail->audience === 'client')->first();
        $this->assertNotNull($mail, $template.' : un e-mail client est envoyé.');
        self::saveRender($template.'-'.$appointment->appointment_type.'-'.$appointment->starts_at->format('Ymd'), $mail->render());

        return html_entity_decode($mail->render(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /** Avec EMET_EMAIL_RENDER_DIR, enregistre le HTML de l'e-mail pour en faire une image (le logo joint devient logo.png). */
    private static function saveRender(string $name, string $html): void
    {
        $directory = getenv('EMET_EMAIL_RENDER_DIR');

        if ($directory && is_dir($directory)) {
            file_put_contents($directory.'/'.$name.'.html', preg_replace('/src="cid:[^"]+"/', 'src="logo.png"', $html));
        }
    }

    /** @return array<string, array{string, string, string, string, string, bool}> */
    public static function emails(): array
    {
        return [
            'accusé de réception' => ['rendez_vous_recu', 'pending', 'Accusé de réception', 'Votre demande de rendez-vous est bien reçue', 'Vous n’avez rien à faire pour l’instant. Pour modifier ou annuler votre demande, répondez simplement à cet e-mail.', true],
            'confirmation' => ['rendez_vous_confirme', 'confirmed', 'Confirmation de rendez-vous', 'Votre rendez-vous est confirmé', 'Pour le modifier ou l’annuler, répondez simplement à cet e-mail.', true],
            'rappel' => ['rendez_vous_rappel', 'confirmed', 'Rappel de rendez-vous', 'Votre rendez-vous approche', 'Pour le modifier ou l’annuler, répondez simplement à cet e-mail.', true],
            'refus' => ['rendez_vous_refuse', 'declined', 'Réponse à votre demande', 'Ce créneau n’est pas disponible', 'Pour convenir d’un autre moment, répondez simplement à cet e-mail : nous vous proposerons une autre date.', false],
            'annulation' => ['rendez_vous_annule', 'cancelled', 'Annulation de rendez-vous', 'Votre rendez-vous est annulé', 'Si vous souhaitez en fixer un autre, répondez simplement à cet e-mail.', false],
        ];
    }

    #[DataProvider('emails')]
    public function test_each_appointment_email_says_what_it_is_when_how_and_what_to_do(string $template, string $status, string $eyebrow, string $title, string $next, bool $withInstruction): void
    {
        $html = $this->sentHtml($template, $this->appointment('remote', '2026-12-01 10:30', $status));

        // 1. Son propre en-tête : un rappel n'est jamais un « accusé de réception ».
        $this->assertStringContainsString('>'.$eyebrow.'</p>', $html);
        if ($template !== 'rendez_vous_recu') {
            $this->assertStringNotContainsString('Accusé de réception', $html);
        }
        $this->assertStringContainsString($title, $html);

        // 2. La salutation : « Bonjour, », jamais le prénom ni le nom saisi en un seul champ.
        $this->assertStringContainsString('>Bonjour,</p>', $html);
        $this->assertStringNotContainsString('Camille', $html);

        // 3. La date et l'heure de Paris en toutes lettres, le mode en français, la durée.
        $this->assertStringContainsString('Date : mardi 1er décembre 2026 à 10 h 30, heure de Paris', $html);
        $this->assertStringContainsString('Mode : en visio', $html);
        $this->assertStringContainsString('Durée : 30 minutes', $html);
        $this->assertStringNotContainsString('remote', $html);
        $this->assertStringContainsString('Référence du rendez-vous', $html);

        // 4. Ce que le client doit faire, et comment modifier ou annuler.
        $this->assertStringContainsString($next, $html);
        $instruction = $template === 'rendez_vous_recu'
            ? 'À prévoir : Après confirmation, vous recevrez le lien de la visio par e-mail.'
            : 'À prévoir : Vous recevrez le lien de la visio par e-mail.';
        $this->assertSame($withInstruction, str_contains($html, $instruction), $template);
        $this->assertStringNotContainsString('environ 24 heures', $html, 'Le rappel ne promet pas de délai.');
        if ($template === 'rendez_vous_rappel') {
            $this->assertStringContainsString('Voici le rappel de votre rendez-vous avec ÉMET.', $html);
        }
    }

    public function test_a_phone_appointment_says_we_call_the_number_given(): void
    {
        $html = $this->sentHtml('rendez_vous_confirme', $this->appointment('phone'));

        $this->assertStringContainsString('Mode : par téléphone', $html);
        $this->assertStringContainsString('À prévoir : Nous vous appelons au numéro que vous nous avez indiqué.', $html);
        $this->assertStringNotContainsString('phone,', $html);
    }

    public function test_the_repeated_autumn_hour_names_its_occurrence_in_the_email(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-10-24 09:00', 'Europe/Paris'));
        $appointment = $this->appointment('remote', '2026-10-25 02:30');
        $appointment->update(['starts_at' => CarbonImmutable::parse('2026-10-25 01:30', 'UTC'), 'ends_at' => CarbonImmutable::parse('2026-10-25 02:00', 'UTC')]);

        $html = $this->sentHtml('rendez_vous_confirme', $appointment->fresh('lead'));

        $this->assertStringContainsString('Date : dimanche 25 octobre 2026 à 2 h 30 (heure d’hiver), heure de Paris', $html);
    }

    public function test_the_team_notification_says_who_asked_and_what_to_do(): void
    {
        app(DeliverSubmissionNotifications::class)->forAppointment($this->appointment('phone', '2026-12-01 10:30', 'pending'));

        $team = Mail::sent(SubmissionReceived::class, fn (SubmissionReceived $mail): bool => $mail->audience === 'emet')->first();
        $this->assertNotNull($team);
        self::saveRender('notification-equipe', $team->render());
        // Le lien vers la fiche est cliquable dans l'e-mail interne.
        $link = route('admin.leads.show', ['lead' => Lead::query()->sole()->id]);
        $this->assertStringContainsString('<a href="'.$link.'"', $team->render());
        $html = html_entity_decode($team->render(), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $this->assertStringContainsString('>Notification interne</p>', $html);
        $this->assertStringContainsString('Nouvelle demande de rendez-vous à confirmer dans la gestion.', $html);
        $this->assertStringContainsString('Prospect : Camille Exemple · client@example.test', $html);
        $this->assertStringContainsString('Téléphone : +33612345678', $html);
        $this->assertStringContainsString('Mode : par téléphone', $html);
        $this->assertStringContainsString('Voir dans la gestion : <a href="'.route('admin.leads.show', ['lead' => Lead::query()->sole()->id]).'"', $html);
        // L'équipe n'a pas de consigne destinée au client.
        $this->assertStringNotContainsString('À prévoir', $html);
        $this->assertStringNotContainsString('Bonjour,', $html);
    }

    public function test_other_emails_keep_a_header_that_matches_them(): void
    {
        $receipt = new SubmissionReceived('devis_recu', 1, 'Résumé', 'client');
        $delivery = new SubmissionReceived('livraison', 1, 'Résumé', 'client');

        $this->assertStringContainsString('>Accusé de réception</p>', $receipt->render());
        $this->assertStringContainsString('>Suivi de votre projet</p>', $delivery->render());
        $this->assertStringNotContainsString('Accusé de réception', $delivery->render());
    }
}
