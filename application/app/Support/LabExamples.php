<?php

namespace App\Support;

/**
 * ÉMET Lab : les 20 exemples de la galerie.
 *
 * Chaque exemple reprend une fonction qui existe dans le code de Martha (martha-core, commit e2cf5af du 23/11/2026,
 * lu sans modification). La référence interne est dans « martha » ; elle n'est pas affichée telle quelle.
 *
 * - Les étapes du scénario manuel n'utilisent que les champs et les étapes que le module de Martha gère vraiment
 *   (relecture Codex 121x).
 * - « ai » est null, ou la formulation EXACTE de ce que le chat de Martha prépare pour cette carte ; « ai_actions »
 *   donne les actions du chat qui le justifient (liste marthaEverydayChatActions de src/runtime.ts, accès « PROPOSE »,
 *   non fermées par le filtre de src/kernel/chat-action-tools.ts). Les factures sont fermées au chat : pas de mention.
 * - Toutes les données sont fictives et présentées comme telles. Aucun client réel, aucun chiffre de résultat.
 * - Rien ne concerne la prise de rendez-vous en ligne : l'agenda présenté est l'agenda interne de l'équipe.
 *
 * Une étape peut : changer le statut (status), renseigner des champs (set), ajouter une ligne chiffrée (line),
 * faire varier un compteur (delta) et ajouter une entrée au journal (log).
 */
class LabExamples
{
    public const BANNER = 'Ce sont des exemples : nos applications s’adaptent à presque tous les métiers.';

    /** La mention IA d'une carte, avec l'action précise que le chat prépare. */
    public static function aiSentence(string $action): string
    {
        return 'Ici en manuel. Relié à l’assistant IA, il suffit de lui demander '.$action.' : il prépare, vous validez.';
    }

    /**
     * Les exemples MONTRÉS sur le site : seulement ceux qui ont un vrai écran d'application. Les scénarios en liste
     * d'étapes ne sont plus publiés (décision de Sasha, 25/11) ; les autres exemples arrivent par lots, écran par écran.
     *
     * @return list<array<string, mixed>>
     */
    public static function published(): array
    {
        return array_values(array_filter(self::all(), fn (array $example): bool => ! empty($example['screen'])));
    }

    /** @return array<string, string> */
    public static function categories(): array
    {
        return [
            'clients' => 'Clients et ventes',
            'organisation' => 'Organisation',
            'terrain' => 'Terrain et interventions',
            'stock' => 'Stock, achats, livraisons',
            'equipe' => 'Équipe',
        ];
    }

    /**
     * @return list<array{slug: string, category: string, title: string, summary: string, ai: ?string, ai_actions: list<string>, martha: string,
     *     counter?: array{label: string, value: int, unit: string, threshold?: int, alert?: string},
     *     steps: list<array<string, mixed>>}>
     */
    public static function all(): array
    {
        return [
            /* ---------- Clients et ventes ---------- */
            [
                'slug' => 'fiche-client',
                'category' => 'clients',
                // Écran d'application interactif (resources/views/site/lab/screens/fiche-client.blade.php).
                'screen' => 'fiche-client',
                'goals' => ['Passez la fiche en « Client actif »', 'Ajoutez une étiquette', 'Ouvrez l’onglet Historique'],
                'title' => 'La fiche client',
                'summary' => 'Le nom, l’e-mail, le téléphone et le statut d’un client, au même endroit.',
                'ai' => 'de créer ou de mettre à jour la fiche',
                'ai_actions' => ['CUSTOMER_CREATE', 'CUSTOMER_UPDATE'],
                'martha' => 'src/kernel/customers.ts · displayName, email, phone, tags, status (PROSPECT, ACTIVE…) · CUSTOMER_CREATE, CUSTOMER_UPDATE · /api/customers',
                'steps' => [
                    ['action' => 'Créer la fiche', 'status' => 'Prospect', 'set' => ['Client' => 'Client exemple'], 'log' => 'Fiche client créée.'],
                    ['action' => 'Ajouter l’e-mail', 'set' => ['E-mail' => 'contact@client-exemple.test'], 'log' => 'E-mail ajouté.'],
                    ['action' => 'Ajouter le téléphone', 'set' => ['Téléphone' => 'Numéro d’exemple'], 'log' => 'Téléphone ajouté.'],
                    ['action' => 'Passer en client actif', 'status' => 'Client actif', 'log' => 'Statut mis à jour.'],
                ],
            ],
            [
                'slug' => 'devis',
                'category' => 'clients',
                // Écran d'application interactif (resources/views/site/lab/screens/devis.blade.php).
                'screen' => 'devis',
                'goals' => ['Changez une quantité', 'Ajoutez une ligne du catalogue', 'Passez la TVA ou une remise', 'Marquez le devis comme chiffré'],
                'title' => 'Le devis',
                'summary' => 'Les lignes s’ajoutent et le total se calcule tout seul : un brouillon chiffré, prêt à relire.',
                'ai' => 'de préparer le devis',
                'ai_actions' => ['CUSTOMER_QUOTE_PREPARE'],
                'martha' => 'src/kernel/quotes.ts · CUSTOMER_QUOTE_PREPARE (brouillon) · /api/quotes',
                'steps' => [
                    ['action' => 'Créer le devis', 'status' => 'Brouillon', 'set' => ['Client' => 'Client exemple'], 'log' => 'Devis créé en brouillon.'],
                    ['action' => 'Ajouter une prestation', 'line' => ['label' => 'Prestation exemple', 'qty' => 2, 'unit_cents' => 8000], 'log' => 'Ligne ajoutée.'],
                    ['action' => 'Ajouter le déplacement', 'line' => ['label' => 'Déplacement exemple', 'qty' => 1, 'unit_cents' => 3000], 'status' => 'Brouillon chiffré', 'log' => 'Brouillon chiffré, prêt à relire.'],
                ],
            ],
            [
                'slug' => 'commande-client',
                'category' => 'clients',
                'title' => 'La commande client',
                'summary' => 'Une commande préparée, puis confirmée : le stock correspondant est réservé.',
                'ai' => 'de préparer la commande, puis de la confirmer en réservant le stock',
                'ai_actions' => ['CUSTOMER_ORDER_CREATE', 'EXT_PHYSICAL_CHAIN_ORDER_RESERVE'],
                'martha' => 'src/kernel/customer-orders.ts · CUSTOMER_ORDER_CREATE, EXT_PHYSICAL_CHAIN_ORDER_RESERVE · /api/customer-orders',
                'screen' => 'commande-client',
                'goals' => ['Ajoutez un article au brouillon', 'Confirmez la commande : le stock est réservé'],
                'steps' => [
                    ['action' => 'Préparer la commande', 'status' => 'Brouillon', 'set' => ['Client' => 'Client exemple'], 'log' => 'Brouillon de commande créé.'],
                    ['action' => 'Ajouter un article', 'line' => ['label' => 'Article exemple', 'qty' => 3, 'unit_cents' => 2500], 'log' => 'Article ajouté.'],
                    ['action' => 'Confirmer la commande', 'status' => 'Confirmée', 'set' => ['Stock' => 'Réservé pour cette commande'], 'log' => 'Commande confirmée, stock réservé.'],
                ],
            ],
            [
                'slug' => 'facture',
                'category' => 'clients',
                'title' => 'La facture brouillon',
                'summary' => 'Un brouillon interne préparé depuis la commande, avec son total, que vous vérifiez avant toute facturation.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/invoices.ts · INVOICE_DRAFT_CREATE (brouillon interne, fermé au chat) · /api/invoices',
                'screen' => 'facture',
                'goals' => ['Préparez le brouillon depuis la commande', 'Reprenez le total de la commande'],
                'steps' => [
                    ['action' => 'Préparer le brouillon', 'status' => 'Brouillon interne', 'set' => ['Client' => 'Client exemple', 'Origine' => 'Commande exemple'], 'log' => 'Brouillon de facture préparé depuis la commande.'],
                    ['action' => 'Reprendre le total de la commande', 'set' => ['Total repris' => '75 €'], 'log' => 'Total repris de la commande. Aucune facture n’est émise.'],
                ],
            ],
            [
                'slug' => 'service-client',
                'category' => 'clients',
                'title' => 'Le service client et la satisfaction',
                'summary' => 'Chaque demande d’un client est suivie jusqu’à sa résolution, puis le client donne une note.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/customer-service-operations.ts · EXT19_SERVICE_*, EXT19_SIGNAL_RECORD (CSAT 1 à 5, NPS 0 à 10) · /api/ext19/service, /api/ext19/signals',
                'screen' => 'service-client',
                'goals' => ['Attribuez la demande à une personne', 'Marquez-la comme résolue', 'Enregistrez la note du client'],
                'steps' => [
                    ['action' => 'Enregistrer la demande', 'status' => 'Nouvelle', 'set' => ['Client' => 'Client exemple', 'Objet' => 'Question sur une intervention'], 'log' => 'Demande enregistrée.'],
                    ['action' => 'Attribuer à une personne', 'status' => 'En cours', 'set' => ['Suivie par' => 'Personne exemple'], 'log' => 'Demande attribuée.'],
                    ['action' => 'Marquer comme résolue', 'status' => 'Résolue', 'log' => 'Réponse apportée au client.'],
                    ['action' => 'Enregistrer la note du client', 'set' => ['Satisfaction' => 'Note de 1 à 5 donnée par le client'], 'log' => 'Note de satisfaction enregistrée.'],
                ],
            ],

            /* ---------- Organisation ---------- */
            [
                'slug' => 'agenda-equipe',
                'category' => 'organisation',
                'title' => 'L’agenda de l’équipe',
                'summary' => 'Les rendez-vous de l’équipe, saisis par l’entreprise, avec qui y va et quand.',
                'ai' => 'de préparer un rendez-vous interne',
                'ai_actions' => ['SCHEDULER_APPOINTMENT_CREATE'],
                'martha' => 'src/kernel/scheduler.ts · SCHEDULER_APPOINTMENT_CREATE · /api/calendar, /api/scheduler',
                'screen' => 'agenda-equipe',
                'goals' => ['Ajoutez un rendez-vous à l’agenda', 'Ajoutez un participant', 'Confirmez le rendez-vous'],
                'steps' => [
                    ['action' => 'Ajouter un rendez-vous', 'status' => 'À confirmer', 'set' => ['Objet' => 'Visite chez Client exemple', 'Quand' => 'Mardi, 10 h'], 'log' => 'Rendez-vous ajouté à l’agenda.'],
                    ['action' => 'Ajouter un participant', 'set' => ['Participant' => 'Équipe A'], 'log' => 'Équipe A ajoutée.'],
                    ['action' => 'Confirmer', 'status' => 'Confirmé', 'log' => 'Rendez-vous confirmé dans l’agenda de l’équipe.'],
                ],
            ],
            [
                'slug' => 'projet-taches',
                'category' => 'organisation',
                'title' => 'Le projet et ses tâches',
                'summary' => 'Un chantier ou un dossier découpé en tâches, avec l’avancement qui se met à jour.',
                'ai' => 'd’ajouter une tâche à un projet existant',
                'ai_actions' => ['EXT18_TASK_CREATE'],
                'martha' => 'src/kernel/project-management.ts · EXT18_PROJECT_CREATE, EXT18_TASK_CREATE, EXT18_TASK_STATUS · /api/ext18/projects, /api/ext18/tasks',
                'screen' => 'projet-taches',
                'goals' => ['Ajoutez une tâche au projet', 'Terminez une tâche', 'Terminez toutes les tâches : le projet passe à « Terminé »'],
                'counter' => ['label' => 'Tâches terminées', 'value' => 0, 'unit' => 'sur 2'],
                'steps' => [
                    ['action' => 'Créer le projet', 'status' => 'En cours', 'set' => ['Projet' => 'Rénovation exemple'], 'log' => 'Projet créé.'],
                    ['action' => 'Ajouter deux tâches', 'set' => ['Tâches' => 'Préparer le matériel · Réaliser les travaux'], 'log' => 'Deux tâches ajoutées.'],
                    ['action' => 'Terminer « Préparer le matériel »', 'delta' => 1, 'log' => 'Première tâche terminée.'],
                    ['action' => 'Terminer « Réaliser les travaux »', 'delta' => 1, 'status' => 'Terminé', 'log' => 'Toutes les tâches sont terminées.'],
                ],
            ],
            [
                'slug' => 'demandes-internes',
                'category' => 'organisation',
                'title' => 'Les relances et demandes internes',
                'summary' => 'Une question posée à l’équipe ne se perd plus : elle est attribuée et suivie jusqu’à la réponse.',
                'ai' => 'de créer la demande à l’équipe',
                'ai_actions' => ['HUMAN_WORK_CREATE'],
                'martha' => 'src/kernel/human-work-queue.ts · HUMAN_WORK_CREATE, HUMAN_WORK_ASSIGN, HUMAN_WORK_RESOLVE · /api/human-work',
                'screen' => 'demandes-internes',
                'goals' => ['Posez la question à l’équipe', 'Attribuez-la', 'Enregistrez la réponse : la demande est close'],
                'steps' => [
                    ['action' => 'Poser la question', 'status' => 'Ouverte', 'set' => ['Question' => 'Quelle teinte pour Client exemple ?'], 'log' => 'Demande interne créée.'],
                    ['action' => 'Attribuer', 'set' => ['Attribuée à' => 'Équipe B'], 'log' => 'Demande attribuée à l’équipe B.'],
                    ['action' => 'Enregistrer la réponse', 'status' => 'Close', 'set' => ['Réponse' => 'Teinte exemple n° 2'], 'log' => 'Réponse reçue, demande close.'],
                ],
            ],
            [
                'slug' => 'tableau-de-bord',
                'category' => 'organisation',
                'title' => 'Le tableau de bord',
                'summary' => 'Les indicateurs que vous choisissez, réunis sur une seule page.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/bi-semantic-models.ts · EXT21_DASHBOARD_CREATE, EXT21_DASHBOARD_CARD_ADD, EXT21_DASHBOARD_VIEW · /api/ext21/dashboards',
                'screen' => 'tableau-de-bord',
                'goals' => ['Ajoutez « Demandes reçues »', 'Ajoutez « Devis en attente »', 'Consultez le tableau'],
                'steps' => [
                    ['action' => 'Créer le tableau de bord', 'status' => 'Créé', 'set' => ['Tableau' => 'Suivi de la semaine'], 'log' => 'Tableau de bord créé.'],
                    ['action' => 'Ajouter « Demandes reçues »', 'set' => ['Indicateur 1' => 'Demandes reçues'], 'log' => 'Indicateur ajouté.'],
                    ['action' => 'Ajouter « Devis en attente »', 'set' => ['Indicateur 2' => 'Devis en attente'], 'log' => 'Indicateur ajouté.'],
                    ['action' => 'Consulter le tableau', 'status' => 'Consulté', 'log' => 'Tableau de bord consulté.'],
                ],
            ],

            /* ---------- Terrain et interventions ---------- */
            [
                'slug' => 'mission-incident',
                'category' => 'terrain',
                'title' => 'La mission et l’incident',
                'summary' => 'Une mission suivie sur le terrain ; si un problème survient, il est signalé et confié à quelqu’un.',
                'ai' => 'de signaler un incident sur la mission et de le confier à une personne',
                'ai_actions' => ['UI37_INCIDENT_REPORT_CHAT', 'UI37_INCIDENT_ASSIGN_CHAT'],
                'martha' => 'src/runtime.ts · createMission, UI37_INCIDENT_REPORT_CHAT, UI37_INCIDENT_ASSIGN_CHAT · /api/missions',
                'screen' => 'mission-incident',
                'goals' => ['Démarrez la mission', 'Signalez un incident', 'Confiez-le à une personne'],
                'steps' => [
                    ['action' => 'Créer la mission', 'status' => 'Planifiée', 'set' => ['Mission' => 'Intervention chez Client exemple'], 'log' => 'Mission créée.'],
                    ['action' => 'Démarrer', 'status' => 'En cours', 'log' => 'Mission démarrée.'],
                    ['action' => 'Signaler un incident', 'status' => 'Incident signalé', 'set' => ['Incident' => 'Accès au local fermé'], 'log' => 'Incident signalé.'],
                    ['action' => 'Confier l’incident', 'status' => 'Incident pris en charge', 'set' => ['Pris en charge par' => 'Personne exemple'], 'log' => 'Incident confié à une personne de l’équipe.'],
                ],
            ],
            [
                'slug' => 'intervention-site',
                'category' => 'terrain',
                'title' => 'L’intervention sur site',
                'summary' => 'La liste de contrôle, les pièces, le temps passé, puis une référence de preuve en fin d’intervention.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/logistics.ts · FieldServiceJob (checklist, partsRefs, laborMinutes, customerSignatureRef : une référence, pas de capture) · /api/logistics/field-jobs',
                'screen' => 'intervention-site',
                'goals' => ['Démarrez, puis cochez les deux contrôles', 'Notez la pièce et le temps passé', 'Terminez avec une référence de preuve'],
                'counter' => ['label' => 'Contrôles faits', 'value' => 0, 'unit' => 'sur 2'],
                'steps' => [
                    ['action' => 'Démarrer l’intervention', 'status' => 'En cours', 'set' => ['Client' => 'Client exemple'], 'log' => 'Intervention démarrée.'],
                    ['action' => 'Cocher « Couper l’alimentation »', 'delta' => 1, 'log' => 'Contrôle 1 fait.'],
                    ['action' => 'Cocher « Tester après réparation »', 'delta' => 1, 'log' => 'Contrôle 2 fait.'],
                    ['action' => 'Noter pièce et temps', 'set' => ['Pièce' => 'Pièce exemple', 'Temps passé' => '45 min'], 'log' => 'Pièce et temps enregistrés.'],
                    ['action' => 'Terminer avec une référence de preuve', 'status' => 'Terminée', 'set' => ['Preuve' => 'Référence de la signature du client'], 'log' => 'Intervention terminée, référence de preuve enregistrée.'],
                ],
            ],
            [
                'slug' => 'maintenance',
                'category' => 'terrain',
                'title' => 'La maintenance planifiée',
                'summary' => 'Un bon d’intervention préparé pour un équipement, puis placé à une date.',
                'ai' => 'de préparer le bon d’intervention et de le planifier',
                'ai_actions' => ['MAINTENANCE_WORK_ORDER_CREATE', 'MAINTENANCE_WORK_ORDER_SCHEDULE'],
                'martha' => 'src/kernel/maintenance.ts · MAINTENANCE_WORK_ORDER_CREATE, MAINTENANCE_WORK_ORDER_SCHEDULE · /api/maintenance/work-orders',
                'screen' => 'maintenance',
                'goals' => ['Préparez le bon d’intervention', 'Choisissez l’intervenant', 'Planifiez-le à une date'],
                'steps' => [
                    ['action' => 'Préparer le bon d’intervention', 'status' => 'Préparé', 'set' => ['Équipement' => 'Équipement exemple', 'Travaux' => 'Entretien annuel'], 'log' => 'Bon d’intervention préparé.'],
                    ['action' => 'Choisir l’intervenant', 'set' => ['Intervenant' => 'Équipe C'], 'log' => 'Intervenant choisi.'],
                    ['action' => 'Planifier', 'status' => 'Planifié', 'set' => ['Date' => 'Jeudi, 14 h'], 'log' => 'Intervention planifiée.'],
                ],
            ],

            /* ---------- Stock, achats, livraisons ---------- */
            [
                'slug' => 'stock',
                'category' => 'stock',
                'title' => 'Le stock et son seuil',
                'summary' => 'Les entrées et sorties mettent le stock à jour ; sous le seuil, le réapprovisionnement est signalé.',
                'ai' => 'de préparer un mouvement de stock, puis de le confirmer',
                'ai_actions' => ['EXT_INVENTORY_MOVEMENT_PREVIEW', 'EXT_INVENTORY_MOVEMENT_COMMIT'],
                'martha' => 'src/kernel/inventory.ts · EXT_INVENTORY_MOVEMENT_PREVIEW, EXT_INVENTORY_MOVEMENT_COMMIT, EXT_INVENTORY_POLICY_CONFIGURE · /api/inventory/movements/preview',
                'screen' => 'stock',
                'goals' => ['Préparez une sortie, puis confirmez-la', 'Passez sous le seuil de 5', 'Enregistrez une entrée'],
                'counter' => ['label' => 'Stock de l’article exemple', 'value' => 12, 'unit' => 'unités', 'threshold' => 5, 'alert' => 'Sous le seuil de 5 : réapprovisionnement à prévoir.'],
                'steps' => [
                    ['action' => 'Sortie de 4 unités', 'delta' => -4, 'log' => '4 unités sorties.'],
                    ['action' => 'Sortie de 5 unités', 'delta' => -5, 'log' => '5 unités sorties.'],
                    ['action' => 'Entrée de 10 unités', 'delta' => 10, 'log' => '10 unités reçues.'],
                ],
            ],
            [
                'slug' => 'catalogue-produits',
                'category' => 'stock',
                'title' => 'Le catalogue produits',
                'summary' => 'Chaque produit a sa fiche, ses conditionnements et ses produits associés.',
                'ai' => 'de créer une fiche produit, d’y ajouter un conditionnement ou de la relier à un autre produit',
                'ai_actions' => ['EXT_PRODUCT_CREATE', 'EXT_PRODUCT_PACKAGING_ADD', 'EXT_PRODUCT_RELATION_ADD'],
                'martha' => 'src/kernel/product-catalog.ts · EXT_PRODUCT_CREATE, EXT_PRODUCT_PACKAGING_ADD, EXT_PRODUCT_RELATION_ADD · /api/product-catalog',
                'screen' => 'catalogue-produits',
                'goals' => ['Créez la fiche produit', 'Ajoutez un conditionnement', 'Reliez un produit associé'],
                'steps' => [
                    ['action' => 'Créer la fiche produit', 'status' => 'Fiche créée', 'set' => ['Produit' => 'Produit exemple'], 'log' => 'Fiche produit créée.'],
                    ['action' => 'Ajouter un conditionnement', 'set' => ['Conditionnement' => 'Carton de 6'], 'log' => 'Conditionnement ajouté.'],
                    ['action' => 'Relier un produit associé', 'set' => ['Associé à' => 'Accessoire exemple'], 'log' => 'Produits reliés.'],
                ],
            ],
            [
                'slug' => 'fournisseurs',
                'category' => 'stock',
                'title' => 'Les fournisseurs et la demande de prix',
                'summary' => 'Une demande de prix préparée pour deux fournisseurs, puis leurs offres comparées.',
                'ai' => 'de préparer la demande de prix ou d’enregistrer une offre reçue',
                'ai_actions' => ['EXT_PROCUREMENT_RFQ_CREATE', 'EXT_PROCUREMENT_QUOTE_CREATE'],
                'martha' => 'src/runtime.ts (achats) · EXT_PROCUREMENT_SUPPLIER_CREATE, EXT_PROCUREMENT_RFQ_CREATE, EXT_PROCUREMENT_QUOTE_CREATE, EXT_PROCUREMENT_RFQ_COMPARE (module) · /api/procurement/suppliers, /api/procurement/rfqs',
                'screen' => 'fournisseurs',
                'goals' => ['Ajoutez les deux fournisseurs', 'Préparez la demande de prix', 'Enregistrez les offres, puis comparez'],
                'steps' => [
                    ['action' => 'Ajouter deux fournisseurs', 'set' => ['Fournisseurs' => 'Fournisseur A · Fournisseur B'], 'log' => 'Fournisseurs ajoutés.'],
                    ['action' => 'Préparer la demande de prix', 'status' => 'Demande de prix préparée', 'set' => ['Besoin' => '20 articles exemple'], 'log' => 'Demande de prix préparée.'],
                    ['action' => 'Enregistrer les offres reçues', 'set' => ['Offre A' => '410 €', 'Offre B' => '385 €'], 'log' => 'Deux offres enregistrées.'],
                    ['action' => 'Comparer', 'status' => 'Comparée', 'set' => ['Moins chère' => 'Fournisseur B'], 'log' => 'Offres comparées.'],
                ],
            ],
            [
                'slug' => 'commande-fournisseur',
                'category' => 'stock',
                'title' => 'La commande fournisseur et sa réception',
                'summary' => 'La commande est créée à partir de l’offre retenue, validée, puis la marchandise reçue est enregistrée.',
                'ai' => 'de préparer la commande fournisseur, de la valider ou d’enregistrer sa réception',
                'ai_actions' => ['EXT_PROCUREMENT_PO_CREATE', 'EXT_PROCUREMENT_PO_APPROVE', 'EXT_PROCUREMENT_RECEIPT_CREATE'],
                'martha' => 'src/runtime.ts (achats) · EXT_PROCUREMENT_PO_CREATE (depuis une offre fournisseur, lignes reprises), EXT_PROCUREMENT_PO_APPROVE, EXT_PROCUREMENT_RECEIPT_CREATE · /api/procurement/purchase-orders',
                'screen' => 'commande-fournisseur',
                'goals' => ['Créez la commande depuis une offre', 'Validez la commande', 'Enregistrez la réception'],
                'steps' => [
                    ['action' => 'Choisir l’offre du fournisseur B', 'set' => ['Offre retenue' => 'Fournisseur B'], 'log' => 'Offre du fournisseur B retenue.'],
                    ['action' => 'Créer la commande depuis l’offre', 'status' => 'Brouillon', 'line' => ['label' => 'Article exemple', 'qty' => 20, 'unit_cents' => 1925], 'log' => 'Brouillon créé, ligne reprise de l’offre.'],
                    ['action' => 'Valider la commande', 'status' => 'Validée', 'log' => 'Commande validée.'],
                    ['action' => 'Enregistrer la réception', 'status' => 'Reçue', 'set' => ['Réception' => '20 articles reçus'], 'log' => 'Réception enregistrée.'],
                ],
            ],
            [
                'slug' => 'expedition',
                'category' => 'stock',
                'title' => 'L’expédition et la preuve de livraison',
                'summary' => 'Le départ d’une commande sort le stock ; la livraison, enregistrée avec sa référence de preuve, clôt la commande.',
                'ai' => 'd’enregistrer le départ de la commande, puis sa livraison',
                'ai_actions' => ['EXT_PHYSICAL_CHAIN_DISPATCH', 'EXT_PHYSICAL_CHAIN_DELIVERY'],
                'martha' => 'src/runtime.ts (chaîne physique) · EXT_PHYSICAL_CHAIN_DISPATCH (sortie de stock), EXT_PHYSICAL_CHAIN_DELIVERY ; src/kernel/logistics.ts · LogisticsProof (référence) · /api/logistics/shipments',
                'screen' => 'expedition',
                'goals' => ['Enregistrez le départ : le stock sort', 'Saisissez la référence de preuve', 'Enregistrez la livraison : la commande est clôturée'],
                'steps' => [
                    ['action' => 'Enregistrer le départ', 'status' => 'Expédiée', 'set' => ['Commande' => 'Commande exemple', 'Stock' => 'Sorti pour cette commande'], 'log' => 'Départ enregistré, stock sorti.'],
                    ['action' => 'Saisir la référence de preuve', 'set' => ['Preuve' => 'Référence de la signature du destinataire'], 'log' => 'Référence de preuve saisie.'],
                    ['action' => 'Enregistrer la livraison', 'status' => 'Livrée, commande clôturée', 'log' => 'Livraison enregistrée avec sa référence de preuve, commande clôturée.'],
                ],
            ],

            /* ---------- Équipe (puis la fidélité, rangée avec les clients) ---------- */
            [
                'slug' => 'equipe',
                'category' => 'equipe',
                'title' => 'L’équipe et les rôles',
                'summary' => 'Chaque personne de l’équipe a sa fiche et son rôle.',
                'ai' => 'd’ajouter une personne à l’équipe ou de modifier son rôle',
                'ai_actions' => ['HUMAN_TEAM_MEMBER_CREATE', 'HUMAN_TEAM_MEMBER_UPDATE'],
                'martha' => 'src/ui/human-team.ts · HUMAN_TEAM_MEMBER_CREATE, HUMAN_TEAM_MEMBER_UPDATE · /api/team',
                'screen' => 'equipe',
                'goals' => ['Ajoutez une personne : sa fiche est créée', 'Donnez-lui un rôle'],
                'steps' => [
                    ['action' => 'Ajouter une personne', 'status' => 'Fiche créée', 'set' => ['Personne' => 'Personne exemple'], 'log' => 'Fiche créée dans l’équipe.'],
                    ['action' => 'Donner un rôle', 'set' => ['Rôle' => 'Intervenant'], 'log' => 'Rôle attribué.'],
                ],
            ],
            [
                'slug' => 'conges',
                'category' => 'equipe',
                'title' => 'Les congés et absences',
                'summary' => 'Une demande de congé enregistrée pour validation, la décision du responsable et le solde mis à jour.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/hr-operations.ts · EXT15_LEAVE_REQUEST, EXT15_LEAVE_DECIDE, EXT15_LEAVE_BALANCE_RECORD · /api/ext15/leaves',
                'screen' => 'conges',
                'goals' => ['Enregistrez une demande pour validation', 'Validez-la : le solde est mis à jour'],
                'counter' => ['label' => 'Solde de congés', 'value' => 10, 'unit' => 'jours'],
                'steps' => [
                    ['action' => 'Demander 3 jours', 'status' => 'Enregistrée pour validation', 'set' => ['Personne' => 'Personne exemple', 'Dates' => 'Du lundi au mercredi'], 'log' => 'Demande de congé enregistrée pour validation.'],
                    ['action' => 'Valider la demande', 'status' => 'Validée', 'delta' => -3, 'log' => 'Congé validé, solde mis à jour.'],
                ],
            ],
            [
                'slug' => 'fidelite',
                'category' => 'clients',
                'title' => 'La fidélité des clients',
                'summary' => 'Des points à chaque achat, des points à utiliser, et un bon de réduction à part.',
                'ai' => null,
                'ai_actions' => [],
                'martha' => 'src/kernel/loyalty.ts · membres, points (ajout, utilisation), coupons (utilisation), parrainage · /api/loyalty/*',
                'screen' => 'fidelite',
                'goals' => ['Inscrivez le client', 'Ajoutez puis utilisez des points', 'Utilisez le bon : les points ne changent pas'],
                'counter' => ['label' => 'Points du client exemple', 'value' => 0, 'unit' => 'points'],
                'steps' => [
                    ['action' => 'Inscrire le client', 'status' => 'Membre', 'set' => ['Client' => 'Client exemple'], 'log' => 'Client inscrit au programme.'],
                    ['action' => 'Ajouter les points d’un achat', 'delta' => 50, 'log' => '50 points ajoutés.'],
                    ['action' => 'Utiliser 30 points', 'delta' => -30, 'log' => '30 points utilisés.'],
                    ['action' => 'Utiliser un bon de réduction', 'set' => ['Bon' => 'Bon exemple utilisé'], 'log' => 'Bon de réduction utilisé (sans toucher aux points).'],
                ],
            ],
        ];
    }
}
