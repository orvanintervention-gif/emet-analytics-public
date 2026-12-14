@php
    $logoPath = public_path('images/emet-analytics-logo.png');
    if (! is_readable($logoPath)) {
        $logoPath = base_path('../public/images/emet-analytics-logo.png');
    }

    $copy = match ($template) {
        'devis_recu' => ['title' => 'Votre demande de comparaison est reçue', 'intro' => 'Nous revenons vers vous sous 24 heures ouvrées pour vous indiquer la suite de l’étude. La réception du devis ne présume ni remise ni équivalence de périmètre.'],
        'rappel_recu' => ['title' => 'Votre demande de rappel est reçue', 'intro' => 'Nous vous rappelons dans la journée les jours ouvrés. Une demande reçue en dehors des horaires indiqués sur le site est traitée le prochain jour ouvré.'],
        'rendez_vous_recu' => ['eyebrow' => 'Accusé de réception', 'title' => 'Votre demande de rendez-vous est bien reçue', 'intro' => 'Le créneau ci-dessous n’est pas encore confirmé. Nous revenons vers vous sous 24 heures ouvrées pour le confirmer ou vous proposer une autre date. Aucun paiement n’est demandé.', 'next' => 'Vous n’avez rien à faire pour l’instant. Pour modifier ou annuler votre demande, répondez simplement à cet e-mail.'],
        'rendez_vous_confirme' => ['eyebrow' => 'Confirmation de rendez-vous', 'title' => 'Votre rendez-vous est confirmé', 'intro' => 'Nous avons le plaisir de vous confirmer ce rendez-vous. Aucun paiement n’est demandé.', 'next' => 'Pour le modifier ou l’annuler, répondez simplement à cet e-mail.'],
        'rendez_vous_refuse' => ['eyebrow' => 'Réponse à votre demande', 'title' => 'Ce créneau n’est pas disponible', 'intro' => 'Nous ne pouvons pas confirmer le créneau que vous avez demandé, et nous en sommes désolés.', 'next' => 'Pour convenir d’un autre moment, répondez simplement à cet e-mail : nous vous proposerons une autre date.'],
        'rendez_vous_annule' => ['eyebrow' => 'Annulation de rendez-vous', 'title' => 'Votre rendez-vous est annulé', 'intro' => 'Le rendez-vous ci-dessous est annulé.', 'next' => 'Si vous souhaitez en fixer un autre, répondez simplement à cet e-mail.'],
        'rendez_vous_rappel' => ['eyebrow' => 'Rappel de rendez-vous', 'title' => 'Votre rendez-vous approche', 'intro' => 'Voici le rappel de votre rendez-vous avec ÉMET.', 'next' => 'Pour le modifier ou l’annuler, répondez simplement à cet e-mail.'],
        'demande_informations' => ['title' => 'Une précision sur votre projet', 'intro' => 'Émet vous contacte au sujet de votre demande.'],
        'confirmation_commande' => ['title' => 'Confirmation de commande', 'intro' => 'Vous trouverez ci-dessous les éléments confirmés par Émet.'],
        'demande_acompte' => ['title' => 'Informations sur l’acompte', 'intro' => 'Les modalités éventuelles sont précisées ci-dessous. Aucun prélèvement automatique n’est effectué par cet email.'],
        'validation_etape' => ['title' => 'Validation d’une étape', 'intro' => 'Émet vous transmet une étape du projet pour examen.'],
        'livraison' => ['title' => 'Livraison du projet', 'intro' => 'Les éléments et modalités de livraison sont précisés ci-dessous.'],
        'debut_garantie' => ['title' => 'Informations sur la garantie', 'intro' => 'La période et les conditions applicables doivent être confirmées dans les éléments ci-dessous.'],
        'demande_avis' => ['title' => 'Votre retour sur le projet', 'intro' => 'Si vous le souhaitez, vous pouvez partager votre expérience avec Émet.'],
        'autorisation_publication' => ['title' => 'Autorisation de publication', 'intro' => 'Aucune publication ne sera faite sans votre accord explicite.'],
        default => ['title' => 'Votre demande est bien reçue', 'intro' => 'Merci pour votre message. Nous revenons vers vous sous 24 heures ouvrées avec une première réponse sur la suite à donner.'],
    };

    // L'en-tête dit ce qu'est l'e-mail : un rappel n'est pas un accusé de réception.
    $eyebrow = $isEmet ? 'Notification interne' : ($copy['eyebrow'] ?? match ($template) {
        'devis_recu', 'rappel_recu', 'demande_recue' => 'Accusé de réception',
        'demande_informations', 'confirmation_commande', 'demande_acompte', 'validation_etape', 'livraison', 'debut_garantie', 'demande_avis', 'autorisation_publication' => 'Suivi de votre projet',
        default => 'Accusé de réception',
    });
    $isAppointment = str_starts_with($template, 'rendez_vous_');
    // Le site ne demande ni la civilité ni le nom de famille seul : on salue sans prénom, toujours au vouvoiement.
    $greeting = 'Bonjour,';
@endphp
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $isEmet ? 'Nouvelle demande ÉMET' : $copy['title'] }}</title></head>
<body style="margin:0;padding:0;background:#eef0f5;color:#101b2e;font-family:Arial,Helvetica,sans-serif">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#eef0f5"><tr><td align="center" style="padding:28px 12px">
        <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="width:100%;max-width:600px;border-collapse:collapse">
            <tr><td style="padding:25px 32px;background:#0b1629;border-radius:16px 16px 0 0">
                <span style="display:inline-block;padding:3px 10px;border-radius:9px;background:#f4f7fb">
                    @if (is_readable($logoPath))
                        <img src="{{ $message->embed($logoPath) }}" width="168" alt="ÉMET Analytics" style="display:block;width:168px;max-width:100%;height:auto;border:0">
                    @else
                        <strong style="color:#0b1629;font-size:16px;letter-spacing:.08em">ÉMET ANALYTICS</strong>
                    @endif
                </span>
            </td></tr>
            <tr><td style="padding:36px 32px;background:#ffffff;border:1px solid #dfe3ea;border-top:0">
                <p style="margin:0 0 12px;color:#51647e;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase">{{ $eyebrow }}</p>
                <h1 style="margin:0 0 20px;color:#0b1629;font-family:Georgia,serif;font-size:29px;font-weight:400;line-height:1.2">{{ $isEmet ? 'Nouvelle demande à traiter' : $copy['title'] }}</h1>
                @unless ($isEmet)
                    <p style="margin:0 0 12px;color:#35435a;font-size:16px;line-height:1.65">{{ $greeting }}</p>
                @endunless
                <p style="margin:0 0 24px;color:#35435a;font-size:16px;line-height:1.65">{{ $isEmet ? 'Une nouvelle demande est disponible dans l’espace de gestion ÉMET.' : $copy['intro'] }}</p>
                <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#f3f5f8;border:1px solid #e2e6ed;border-radius:10px"><tr><td style="padding:20px 22px">
                    <p style="margin:0 0 10px;color:#51647e;font-size:13px">{{ $isAppointment ? 'Référence du rendez-vous' : 'Référence de la demande' }} : <strong style="color:#0b1629">{{ $referenceId }}</strong></p>
                    {{-- Le texte (qui peut venir du visiteur) est toujours affiché tel quel, sans aucun lien. --}}
                    <p style="margin:0;color:#101b2e;font-size:15px;line-height:1.6;white-space:pre-line">{{ $summary }}</p>
                    @if ($isEmet && ! empty($adminUrl))
                        {{-- Seul le lien produit par le serveur est cliquable. --}}
                        <p style="margin:14px 0 0;color:#101b2e;font-size:15px;line-height:1.6">Voir dans la gestion : <a href="{{ $adminUrl }}" style="color:#0b3d77;text-decoration:underline">{{ $adminUrl }}</a></p>
                    @endif
                </td></tr></table>
                @if ($isEmet)
                    <p style="margin:22px 0 0;color:#51647e;font-size:13px;line-height:1.5">Cette notification ne constitue ni un devis définitif ni une confirmation de rendez-vous.</p>
                @elseif (! empty($copy['next']))
                    <p style="margin:22px 0 0;color:#101b2e;font-size:15px;line-height:1.6">{{ $copy['next'] }}</p>
                @endif
                @if ($isAppointment && ! $isEmet)
                    <p style="margin:24px 0 0;color:#35435a;font-size:14px;line-height:1.6">Vous pouvez aussi nous écrire à <a href="mailto:{{ config('emet.contact_email') }}" style="color:#0b3d77;text-decoration:underline">{{ config('emet.contact_email') }}</a>.</p>
                @else
                    <p style="margin:24px 0 0;color:#35435a;font-size:14px;line-height:1.6">Une question ? Répondez directement à ce message ou écrivez à <a href="mailto:{{ config('emet.contact_email') }}" style="color:#0b3d77;text-decoration:underline">{{ config('emet.contact_email') }}</a>.</p>
                @endif
            </td></tr>
            <tr><td style="padding:22px 32px;background:#0b1629;border-radius:0 0 16px 16px;color:#c9d2e2;font-size:12px;line-height:1.5">ÉMET Analytics · une activité exploitée par ORVAN INTERVENTION</td></tr>
        </table>
    </td></tr></table>
</body>
</html>
