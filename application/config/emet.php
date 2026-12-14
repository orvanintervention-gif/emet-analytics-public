<?php

return [
    'founder_pricing' => [
        'timezone' => 'Europe/Paris',
        'launch_label' => 'lundi 16 novembre 2026',
        'stages' => [
            ['price' => 2190, 'starts_at' => '2026-11-16 00:00:00', 'ends_at' => '2027-02-22 00:00:00', 'period_label' => '16 novembre 2026 – 21 février 2027'],
            ['price' => 2690, 'starts_at' => '2027-02-22 00:00:00', 'ends_at' => '2027-03-16 00:00:00', 'period_label' => '22 février – 15 mars 2027'],
            ['price' => 2990, 'starts_at' => '2027-03-16 00:00:00', 'ends_at' => '2027-04-08 00:00:00', 'period_label' => '16 mars – 7 avril 2027'],
            ['price' => 3290, 'starts_at' => '2027-04-08 00:00:00', 'ends_at' => '2027-04-30 00:00:00', 'period_label' => '8 – 29 avril 2027'],
            ['price' => 3490, 'starts_at' => '2027-04-30 00:00:00', 'ends_at' => null, 'period_label' => 'À partir du 30 avril 2027'],
        ],
    ],
    'contact_email' => env('EMET_CONTACT_EMAIL') ?: 'contact@emet-analytics.com',
    'notification_email' => env('EMET_NOTIFICATION_EMAIL') ?: (env('EMET_CONTACT_EMAIL') ?: 'contact@emet-analytics.com'),
    'phone' => env('EMET_PHONE'),
    // Numéro WhatsApp public, au format international (le 07 71 46 80 87 déjà affiché sur le site).
    // EMET_WHATSAPP_NUMBER peut le remplacer ; une valeur vide masque le bouton.
    'whatsapp_number' => env('EMET_WHATSAPP_NUMBER', '33771468087'),
    'whatsapp_message' => 'Bonjour, je viens du site ÉMET Analytics.',
    // Prise de rendez-vous publique (/rendez-vous). Éteinte : la page n'est plus proposée et les boutons
    // « Prendre rendez-vous » deviennent « Être rappelé » (demande en ligne existante), WhatsApp restant affiché.
    // Éteinte par défaut tant que la relecture de Codex n'a pas validé les rendez-vous : passer à true pour l'allumer.
    'public_booking_enabled' => (bool) env('EMET_PUBLIC_BOOKING_ENABLED', false),
    // Délai minimal entre la demande et le premier créneau proposé (heures). La confirmation est manuelle :
    // l'équipe doit pouvoir traiter la demande avant le début du rendez-vous. S'applique aux horaires réglés
    // dans la gestion comme aux horaires de repli, à l'affichage comme à l'enregistrement.
    'appointment_min_notice_hours' => (int) env('EMET_APPOINTMENT_MIN_NOTICE_HOURS', 24),

    // Modes proposés au public (décision de Sasha, 26/11 : par téléphone seulement ; il propose lui-même une visio
    // s'il le faut). Valeurs possibles : phone, remote, séparées par des virgules.
    'public_appointment_channels' => array_values(array_filter(array_map('trim', explode(',', (string) env('EMET_PUBLIC_APPOINTMENT_CHANNELS', 'phone'))))),

    // Part des créneaux libres affichés grisés « Indisponible » (jamais « complet » : aucune fausse réservation).
    // Le même créneau reste grisé à chaque visite ; une journée garde toujours au moins un créneau libre.
    'appointment_unavailable_percent' => (int) env('EMET_APPOINTMENT_UNAVAILABLE_PERCENT', 35),
    'phone_schedule' => [
        0 => ['enabled' => false, 'start' => null, 'end' => null],
        1 => ['enabled' => true, 'start' => '10:00', 'end' => '18:00'],
        2 => ['enabled' => true, 'start' => '10:00', 'end' => '18:00'],
        3 => ['enabled' => true, 'start' => '10:00', 'end' => '18:00'],
        4 => ['enabled' => true, 'start' => '10:00', 'end' => '18:00'],
        5 => ['enabled' => true, 'start' => '08:00', 'end' => '12:00'],
        6 => ['enabled' => false, 'start' => null, 'end' => null],
    ],
    'tracking' => [
        'google_analytics_id' => env('EMET_GA4_MEASUREMENT_ID'),
        'google_ads_id' => env('EMET_GOOGLE_ADS_ID'),
        'google_ads_conversion_label' => env('EMET_GOOGLE_ADS_CONVERSION_LABEL'),
        'meta_pixel_id' => env('EMET_META_PIXEL_ID'),
    ],
    'public_indexable' => (bool) env('EMET_PUBLIC_INDEXABLE', false),
    'assistant' => [
        'enabled' => (bool) env('EMET_ASSISTANT_ENABLED', false),
        'openai_api_key' => env('EMET_OPENAI_API_KEY'),
        'model' => env('EMET_ASSISTANT_MODEL', 'gpt-6-luna'),
        'daily_request_limit' => (int) env('EMET_ASSISTANT_DAILY_REQUEST_LIMIT', 200),
    ],
    // Sprint, application 7 : l'IA réelle, côté serveur, avec un plafond d'appels par jour (sinon : simulation annoncée).
    'sprint_ai' => [
        'enabled' => (bool) env('EMET_SPRINT_AI_ENABLED', true),
        'model' => env('EMET_SPRINT_AI_MODEL', env('EMET_ASSISTANT_MODEL', 'gpt-6-luna')),
        'daily_limit' => (int) env('EMET_SPRINT_AI_DAILY_LIMIT', 100),
    ],
    'admin_assistant' => [
        'openai_enabled' => (bool) env('EMET_ADMIN_ASSISTANT_OPENAI_ENABLED', false),
        'data_sharing_approved' => (bool) env('EMET_ADMIN_ASSISTANT_DATA_SHARING_APPROVED', false),
        'model' => env('EMET_ADMIN_ASSISTANT_MODEL', env('EMET_ASSISTANT_MODEL', 'gpt-6-luna')),
    ],
    'retention' => [
        'enabled' => (bool) env('EMET_RETENTION_ENABLED', false),
        'closed_lead_days' => (int) env('EMET_CLOSED_LEAD_RETENTION_DAYS', 365),
        'closed_attachment_days' => (int) env('EMET_CLOSED_ATTACHMENT_RETENTION_DAYS', 90),
        'stale_prospect_retention_days' => (int) env('EMET_STALE_PROSPECT_RETENTION_DAYS', env('EMET_STALE_PROSPECT_REVIEW_DAYS', 1095)),
        'max_per_run' => (int) env('EMET_RETENTION_BATCH_SIZE', 50),
    ],
    'legal' => [
        'publisher' => env('EMET_LEGAL_PUBLISHER') ?: 'ORVAN INTERVENTION, SASU au capital de 100 €',
        'address' => env('EMET_LEGAL_ADDRESS') ?: '16 rue Paul Rougiers, 83170 Tourves, France',
        'registration' => env('EMET_LEGAL_REGISTRATION') ?: 'SIREN 105 379 374 · SIRET 105 379 374 00017 · RCS Draguignan 105 379 374',
        'vat' => env('EMET_LEGAL_VAT') ?: 'TVA non applicable, article 293 B du CGI',
        'publication_director' => env('EMET_PUBLICATION_DIRECTOR') ?: 'Sasha Bellalou',
        'host' => env('EMET_HOST') ?: 'IONOS SARL · 7 place de la Gare · 57200 Sarreguemines · France · Tél. 0805 54 21 80',
    ],
];
