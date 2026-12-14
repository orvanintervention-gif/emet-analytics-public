<?php

namespace Tests\Feature;

use App\Support\LabExamples;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Galerie des 20 exemples du Lab (121v) : chaque exemple reprend une vraie fonction de Martha,
 * et la mention IA n'apparaît que si le chat de Martha prépare vraiment cette fonction.
 */
class LabExamplesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Actions que le chat de Martha prépare (martha-core e2cf5af, src/runtime.ts:1225, marthaEverydayChatActions,
     * toutes en accès « PROPOSE » : une personne valide).
     */
    private const MARTHA_CHAT_ACTIONS = [
        'CUSTOMER_CREATE', 'CUSTOMER_UPDATE', 'CUSTOMER_QUOTE_PREPARE', 'CUSTOMER_ORDER_CREATE',
        'EXT_PHYSICAL_CHAIN_ORDER_RESERVE', 'EXT_PHYSICAL_CHAIN_MANUFACTURING_PLAN', 'EXT_PHYSICAL_CHAIN_COMPONENTS_RESERVE',
        'EXT_PHYSICAL_CHAIN_COMPONENTS_CONSUME', 'EXT_PHYSICAL_CHAIN_OUTPUT_RECEIVE', 'EXT_PHYSICAL_CHAIN_DISPATCH',
        'EXT_PHYSICAL_CHAIN_DELIVERY', 'EXT_PHYSICAL_CHAIN_CANCEL', 'INVOICE_DRAFT_CREATE', 'BUDGET_CREATE',
        'DOCUMENT_UPLOAD_SESSION_CREATE', 'SCHEDULER_APPOINTMENT_CREATE', 'SCHEDULER_TASK_STATUS_UPDATE',
        'HUMAN_TEAM_MEMBER_CREATE', 'HUMAN_TEAM_MEMBER_UPDATE', 'EXT_PRODUCT_CREATE', 'EXT_PRODUCT_RELATION_ADD',
        'EXT_PRODUCT_IMPORT_PREVIEW', 'EXT_PRODUCT_PACKAGING_ADD', 'EXT_INVENTORY_WAREHOUSE_CREATE', 'EXT_INVENTORY_LOCATION_CREATE',
        'EXT_INVENTORY_POLICY_CONFIGURE', 'EXT_INVENTORY_MOVEMENT_PREVIEW', 'EXT_INVENTORY_MOVEMENT_COMMIT',
        'EXT_COMMERCE_CHANNEL_CREATE', 'EXT_COMMERCE_LISTING_CREATE', 'EXT_COMMERCE_CART_CREATE', 'EXT_COMMERCE_POS_OPEN',
        'EXT_PROCUREMENT_SUPPLIER_CREATE', 'EXT_PROCUREMENT_RFQ_CREATE', 'EXT_PROCUREMENT_QUOTE_CREATE', 'EXT_PROCUREMENT_PO_CREATE',
        'EXT_PROCUREMENT_PO_APPROVE', 'EXT_PROCUREMENT_PO_REJECT', 'EXT_PROCUREMENT_RECEIPT_CREATE', 'EXT_PROCUREMENT_INVOICE_MATCH',
        'EXT_PROCUREMENT_SUPPLIER_STATUS', 'EXT_PROCUREMENT_CONTINUITY', 'EXT18_PROJECT_CREATE', 'EXT18_TASK_CREATE',
        'MAINTENANCE_WORK_ORDER_CREATE', 'MAINTENANCE_WORK_ORDER_SCHEDULE', 'UI37_INCIDENT_REPORT_CHAT', 'UI37_INCIDENT_ASSIGN_CHAT',
        'UI46_AUTOMATION_CREATE_CHAT', 'UI46_AUTOMATION_ACTIVATE_CHAT', 'HUMAN_WORK_CREATE', 'CORE20_DECISION_CONTEST_CHAT',
        'EXT24_EVENT_CREATE', 'EXT24_REGISTRATION_CREATE', 'EXT25_EXTENSION_CREATE', 'CONNECTOR_TEST_REQUEST_CHAT',
        'CONNECTOR_ACTIVATE_CHAT', 'CONNECTOR_REVOKE_CHAT', 'LOGISTICS_SHIPMENT_CREATE_CHAT', 'LOGISTICS_RETURN_CREATE_CHAT',
    ];

    /** Filtre du chat de Martha (src/kernel/chat-action-tools.ts:38) : factures, paiements, paie, comptabilité… fermés. */
    private const MARTHA_CHAT_BLOCKED = '/(?:PAYROLL|EXT[_-]?16|BANK_|ACCOUNTING|BILLING|FINANC(?:E|IAL)|REVENUE|INVOICE|MONEY|CASH|WALLET|REFUND|ASSET_TRANSFER|PAYOUT|DISBURSE|(?:^|_)PAYMENT_|ACCOUNT_(?:REGISTER|CREATE|LINK|CONNECT|DISCONNECT)|SECRET_BINDING|PROVIDER_CREDENTIAL)/i';

    public function test_the_lab_hub_redirects_temporarily_while_examples_data_stays_preserved(): void
    {
        $this->get('/lab')
            ->assertStatus(302)
            ->assertRedirect(route('projects.orvan.figures'))
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertCount(20, LabExamples::all(), 'Les 20 exemples restent conservés dans le dépôt pour la refonte future.');
        $this->assertCount(20, LabExamples::published());
        $this->assertSame(14, count(array_filter(LabExamples::all(), fn (array $example): bool => $example['ai'] !== null)));

        // Formulations de Codex, vérifiées dans le script conservé.
        $script = (string) file_get_contents(public_path('js/lab-screens.js'));
        $this->assertStringContainsString('elle n’est pas envoyée par cet écran', $script);
        $this->assertDoesNotMatchRegularExpression('/demande de prix (a été )?envoyée/i', $script);
        $this->assertStringContainsString('sa ligne est reprise', $script);
        $this->assertStringContainsString("'Fiche créée'", $script);
        $this->assertStringContainsString('enregistrée pour validation : le solde ne change pas encore', $script);
        $this->assertStringContainsString('les points ne changent pas', $script);
    }

    /**
     * L'action PRÉCISE promise par chaque mention IA, carte par carte (relecture Codex 121x), et les actions du chat
     * de Martha qui la justifient (libellés de marthaEverydayChatActions en commentaire).
     */
    private const EXPECTED_AI = [
        'fiche-client' => ['de créer ou de mettre à jour la fiche', ['CUSTOMER_CREATE', 'CUSTOMER_UPDATE']], // Créer / Mettre à jour une fiche client
        'devis' => ['de préparer le devis', ['CUSTOMER_QUOTE_PREPARE']], // Préparer un devis
        'commande-client' => ['de préparer la commande, puis de la confirmer en réservant le stock', ['CUSTOMER_ORDER_CREATE', 'EXT_PHYSICAL_CHAIN_ORDER_RESERVE']], // Brouillon de commande ; Confirmer et réserver son stock
        'agenda-equipe' => ['de préparer un rendez-vous interne', ['SCHEDULER_APPOINTMENT_CREATE']], // Préparer un rendez-vous (sans participant ni confirmation séparée)
        'projet-taches' => ['d’ajouter une tâche à un projet existant', ['EXT18_TASK_CREATE']], // Créer une tâche dans un projet
        'demandes-internes' => ['de créer la demande à l’équipe', ['HUMAN_WORK_CREATE']], // Demander une clarification à l'équipe
        'mission-incident' => ['de signaler un incident sur la mission et de le confier à une personne', ['UI37_INCIDENT_REPORT_CHAT', 'UI37_INCIDENT_ASSIGN_CHAT']], // Signaler un incident ; Affecter une personne
        'maintenance' => ['de préparer le bon d’intervention et de le planifier', ['MAINTENANCE_WORK_ORDER_CREATE', 'MAINTENANCE_WORK_ORDER_SCHEDULE']], // l'intervenant se choisit dans le module
        'stock' => ['de préparer un mouvement de stock, puis de le confirmer', ['EXT_INVENTORY_MOVEMENT_PREVIEW', 'EXT_INVENTORY_MOVEMENT_COMMIT']], // Préparer / Confirmer un mouvement
        'catalogue-produits' => ['de créer une fiche produit, d’y ajouter un conditionnement ou de la relier à un autre produit', ['EXT_PRODUCT_CREATE', 'EXT_PRODUCT_PACKAGING_ADD', 'EXT_PRODUCT_RELATION_ADD']],
        'fournisseurs' => ['de préparer la demande de prix ou d’enregistrer une offre reçue', ['EXT_PROCUREMENT_RFQ_CREATE', 'EXT_PROCUREMENT_QUOTE_CREATE']], // la comparaison se fait dans le module
        'commande-fournisseur' => ['de préparer la commande fournisseur, de la valider ou d’enregistrer sa réception', ['EXT_PROCUREMENT_PO_CREATE', 'EXT_PROCUREMENT_PO_APPROVE', 'EXT_PROCUREMENT_RECEIPT_CREATE']],
        'expedition' => ['d’enregistrer le départ de la commande, puis sa livraison', ['EXT_PHYSICAL_CHAIN_DISPATCH', 'EXT_PHYSICAL_CHAIN_DELIVERY']], // Expédier et sortir le stock ; Enregistrer la livraison
        'equipe' => ['d’ajouter une personne à l’équipe ou de modifier son rôle', ['HUMAN_TEAM_MEMBER_CREATE', 'HUMAN_TEAM_MEMBER_UPDATE']],
    ];

    /** @param  array<string, mixed>  $example */
    #[DataProvider('examples')]
    public function test_each_card_promises_exactly_the_action_the_martha_chat_prepares(array $example): void
    {
        if (! isset(self::EXPECTED_AI[$example['slug']])) {
            $this->assertNull($example['ai'], $example['slug'].' : aucune mention IA attendue.');
            $this->assertSame([], $example['ai_actions']);

            return;
        }

        [$phrase, $actions] = self::EXPECTED_AI[$example['slug']];
        $this->assertSame($phrase, $example['ai'], $example['slug'].' : la mention nomme l’action précise.');
        $this->assertSame($actions, $example['ai_actions']);

        foreach ($actions as $action) {
            $this->assertContains($action, self::MARTHA_CHAT_ACTIONS, $example['slug'].' : '.$action.' est préparée par le chat.');
            $this->assertSame(0, preg_match(self::MARTHA_CHAT_BLOCKED, $action), $example['slug'].' : '.$action.' n’est pas fermée au chat.');
            $this->assertStringContainsString($action, $example['martha'], $example['slug'].' : '.$action.' est bien la fonction citée.');
        }
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function examples(): array
    {
        $cases = [];

        foreach (LabExamples::all() as $example) {
            $cases[$example['slug']] = [$example];
        }

        return $cases;
    }

    /**
     * Vérification directe contre le code de Martha (relecture Codex 121z) : la liste des actions du chat, son filtre
     * et l'accès « PROPOSE » déclaré par chaque manifeste. Le chemin se règle avec MARTHA_CORE_PATH ; sans le code de
     * Martha sur la machine, le test est ignoré (la liste recopiée ci-dessus reste vérifiée).
     */
    public function test_ai_actions_are_checked_against_the_martha_source_code(): void
    {
        $root = getenv('MARTHA_CORE_PATH') ?: 'C:/Users/pierr/Documents/Codex/2026-08-17/echerche-approfondie-faisabilit-maximale-de-martha/work/martha-core-neon';
        $runtime = is_file($root.'/src/runtime.ts') ? file_get_contents($root.'/src/runtime.ts') : false;
        $tools = is_file($root.'/src/kernel/chat-action-tools.ts') ? file_get_contents($root.'/src/kernel/chat-action-tools.ts') : false;

        if ($runtime === false || $tools === false) {
            $this->markTestSkipped('Code de Martha absent sur cette machine (réglez MARTHA_CORE_PATH).');
        }

        // 1. Les actions que le chat de Martha prépare au quotidien.
        $this->assertSame(1, preg_match('/const marthaEverydayChatActions[^=]*=\s*\[(.*?)\n\];/s', $runtime, $block));
        preg_match_all("/actionType: '([A-Z0-9_]+)'/", $block[1], $chatActions);
        // 2. Le filtre qui ferme au chat les factures, paiements, paie, comptabilité…
        $this->assertSame(1, preg_match('/const NEVER_EXPOSE_ACTION = (\/.+\/[a-z]*);/', $tools, $filter));
        $this->assertSame(1, preg_match($filter[1], 'INVOICE_DRAFT_CREATE'), 'Les factures restent fermées au chat.');

        // Certaines actions sont enregistrées par une fonction commune de Martha, qui fixe elle-même chatAccess « PROPOSE ».
        $helper = 'registerM4bLocalProposalAction';
        $helperAt = strpos($runtime, 'const '.$helper.' = ');
        $this->assertNotFalse($helperAt);
        $this->assertStringContainsString("chatAccess: 'PROPOSE'", substr($runtime, $helperAt, 1500), 'La fonction commune déclare PROPOSE.');

        foreach (LabExamples::all() as $example) {
            foreach ($example['ai_actions'] as $action) {
                $this->assertContains($action, $chatActions[1], $example['slug'].' : '.$action.' est dans la liste du chat de Martha.');
                $this->assertSame(0, preg_match($filter[1], $action), $example['slug'].' : '.$action.' n’est pas fermée par le filtre.');

                // 3. Le manifeste de l'action déclare chatAccess « PROPOSE » (une personne valide).
                $declared = false;
                $offset = 0;
                while (($position = strpos($runtime, "actionType: '".$action."'", $offset)) !== false) {
                    $next = strpos($runtime, 'actionType:', $position + 12);
                    $manifest = substr($runtime, $position, ($next === false ? strlen($runtime) : $next) - $position);
                    $viaHelper = str_contains(substr($runtime, max(0, $position - 80), 80), $helper.'({');
                    $declared = $declared || $viaHelper || str_contains($manifest, "chatAccess: 'PROPOSE'");
                    $offset = $position + 1;
                }
                $this->assertTrue($declared, $example['slug'].' : le manifeste de '.$action.' déclare chatAccess PROPOSE.');
            }
        }
    }

    /** Le texte d'un exemple (titre, phrase, étapes), en minuscules, pour vérifier ce qu'il promet. */
    private static function textOf(string $slug): string
    {
        $example = collect(LabExamples::all())->firstWhere('slug', $slug);

        return mb_strtolower(json_encode(\Illuminate\Support\Arr::except($example, ['martha', 'ai_actions']), JSON_UNESCAPED_UNICODE));
    }

    /** @return list<string> */
    private static function fieldsOf(string $slug): array
    {
        $example = collect(LabExamples::all())->firstWhere('slug', $slug);

        return array_values(array_unique(array_merge(...array_map(fn (array $step): array => array_keys($step['set'] ?? []), $example['steps']))));
    }

    /** Les scénarios manuels n'utilisent que ce que le module de Martha fait vraiment (tableau de la relecture Codex 121x). */
    public function test_manual_scenarios_only_promise_what_the_martha_module_does(): void
    {
        $examples = collect(LabExamples::all())->keyBy('slug');

        // Fiche client : nom, e-mail, téléphone et statut. Pas de ville, de contact distinct ni de note.
        $this->assertSame(['Client', 'E-mail', 'Téléphone'], self::fieldsOf('fiche-client'));

        // Devis : s'arrête au brouillon chiffré.
        $this->assertSame('Brouillon chiffré', collect($examples['devis']['steps'])->last()['status']);
        $this->assertStringNotContainsString('envoyer', self::textOf('devis'));

        // Facture : brouillon interne, total repris de la commande, ni lignes reprises ni émission.
        $this->assertEmpty(array_filter($examples['facture']['steps'], fn (array $step): bool => isset($step['line'])));
        $this->assertContains('Total repris', self::fieldsOf('facture'));
        $this->assertStringContainsString('brouillon interne', self::textOf('facture'));
        $this->assertStringNotContainsString('émission', self::textOf('facture'));

        // Tableau de bord : on le consulte, on ne le « publie » pas.
        $this->assertStringNotContainsString('publier', self::textOf('tableau-de-bord'));
        $this->assertStringContainsString('consulter le tableau', self::textOf('tableau-de-bord'));

        // Intervention et expédition : une référence de preuve ; le module n'envoie pas de colis et ne capture pas la signature.
        foreach (['intervention-site', 'expedition'] as $slug) {
            $this->assertStringContainsString('référence de preuve', self::textOf($slug), $slug);
            $this->assertStringNotContainsString('colis', self::textOf($slug), $slug);
            $this->assertStringNotContainsString('signature du client enregistrée', self::textOf($slug), $slug);
        }

        // Expédition : la référence de preuve est saisie AVANT l'enregistrement de la livraison, qui clôt la commande.
        $shipping = $examples['expedition']['steps'];
        $proofAt = collect($shipping)->search(fn (array $step): bool => isset($step['set']['Preuve']));
        $closedAt = collect($shipping)->search(fn (array $step): bool => str_contains((string) ($step['status'] ?? ''), 'clôturée'));
        $this->assertNotFalse($proofAt);
        $this->assertNotFalse($closedAt);
        $this->assertLessThanOrEqual($closedAt, $proofAt, 'La preuve vient avant (ou avec) la livraison.');
        $this->assertSame($closedAt, count($shipping) - 1, 'La clôture est la dernière étape.');

        // Commande fournisseur : on choisit l'offre, puis le brouillon est créé avec sa ligne déjà reprise ; pas d'étape « Ajouter la ligne ».
        $purchase = $examples['commande-fournisseur']['steps'];
        $this->assertStringContainsString('offre', mb_strtolower($purchase[0]['action']));
        $this->assertArrayHasKey('line', $purchase[1]);
        $this->assertSame('Brouillon', $purchase[1]['status']);
        $this->assertEmpty(array_filter($purchase, fn (array $step): bool => str_contains(mb_strtolower($step['action']), 'ajouter la ligne')));

        // Fournisseurs : la demande de prix est préparée, pas envoyée.
        $this->assertStringNotContainsString('envoyée', self::textOf('fournisseurs'));
        $this->assertStringContainsString('demande de prix préparée', self::textOf('fournisseurs'));

        // Équipe : fiche créée, ni invitation ni promesse d'accès limité.
        $this->assertStringNotContainsString('invitée', self::textOf('equipe'));
        $this->assertStringNotContainsString('accès', self::textOf('equipe'));
        $this->assertStringContainsString('fiche créée', self::textOf('equipe'));

        // Congés : la demande est enregistrée pour validation.
        $this->assertSame('Enregistrée pour validation', $examples['conges']['steps'][0]['status']);

        // Fidélité : utiliser des points et utiliser un bon sont deux étapes distinctes ; le bon ne touche pas aux points.
        $pointsStep = collect($examples['fidelite']['steps'])->first(fn (array $step): bool => str_contains($step['action'], 'points') && ($step['delta'] ?? 0) < 0);
        $couponStep = collect($examples['fidelite']['steps'])->first(fn (array $step): bool => str_contains($step['action'], 'bon'));
        $this->assertNotNull($pointsStep);
        $this->assertNotNull($couponStep);
        $this->assertArrayNotHasKey('delta', $couponStep);
    }

    /** @param  array<string, mixed>  $example */
    #[DataProvider('examples')]
    public function test_each_example_is_complete_and_honest(array $example): void
    {
        $this->assertArrayHasKey($example['category'], LabExamples::categories());
        $this->assertNotEmpty($example['steps']);

        foreach ($example['steps'] as $step) {
            $this->assertNotSame('', trim((string) ($step['action'] ?? '')), $example['slug'].' : chaque étape a un bouton.');
        }

        // Rien sur la prise de rendez-vous en ligne, aucun client réel nommé.
        $text = mb_strtolower(json_encode($example, JSON_UNESCAPED_UNICODE));
        foreach (['en ligne', 'réserver un créneau', 'prendre rendez-vous', 'réservation'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $text, $example['slug']);
        }

        if (isset($example['counter']['threshold'])) {
            $this->assertNotEmpty($example['counter']['alert'] ?? '', $example['slug'].' : un seuil a son message.');
        }
    }

    public function test_slugs_are_unique_and_categories_are_valid(): void
    {
        $examples = LabExamples::all();
        $this->assertSame(count($examples), count(array_unique(array_column($examples, 'slug'))));
        foreach (array_count_values(array_column($examples, 'category')) as $key => $count) {
            $this->assertArrayHasKey($key, LabExamples::categories());
        }
    }
}
