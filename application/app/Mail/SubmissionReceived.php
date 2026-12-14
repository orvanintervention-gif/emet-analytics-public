<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubmissionReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $template,
        public int $referenceId,
        public string $summary,
        public string $audience,
        public ?string $replyToAddress = null,
        // Lien vers la fiche dans la gestion, produit par le serveur (e-mail interne seulement).
        public ?string $adminUrl = null,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: $this->replyToAddress ? [new Address($this->replyToAddress)] : [],
            subject: $this->audience === 'emet' ? 'Nouvelle demande Émet à traiter' : match ($this->template) {
                'devis_recu' => 'Émet a bien reçu votre demande de comparaison',
                'rappel_recu' => 'Émet a bien reçu votre demande de rappel',
                'rendez_vous_recu' => 'Émet a bien reçu votre demande de rendez-vous',
                'rendez_vous_confirme' => 'Votre rendez-vous avec Émet est confirmé',
                'rendez_vous_refuse' => 'Votre demande de rendez-vous — Émet',
                'rendez_vous_annule' => 'Votre rendez-vous avec Émet est annulé',
                'rendez_vous_rappel' => 'Rappel de votre rendez-vous avec Émet',
                'demande_informations' => 'Une précision sur votre projet — Émet',
                'confirmation_commande' => 'Confirmation de commande — Émet',
                'demande_acompte' => 'Informations sur l’acompte — Émet',
                'validation_etape' => 'Validation d’une étape de votre projet — Émet',
                'livraison' => 'Livraison de votre projet — Émet',
                'debut_garantie' => 'Informations sur la garantie — Émet',
                'demande_avis' => 'Votre retour sur le projet — Émet',
                'autorisation_publication' => 'Autorisation de publication — Émet',
                default => 'Émet a bien enregistré votre demande',
            },
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-received',
            with: [
                'referenceId' => $this->referenceId,
                'summary' => $this->summary,
                'isEmet' => $this->audience === 'emet',
                'template' => $this->template,
                'adminUrl' => $this->audience === 'emet' ? $this->adminUrl : null,
            ],
        );
    }
}
