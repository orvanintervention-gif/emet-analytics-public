<?php

namespace Database\Seeders;

use App\Models\EstimatorQuestion;
use App\Models\EstimatorRule;
use App\Models\Offer;
use App\Models\Project;
use App\Models\ServiceZone;
use App\Models\Solution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmetOperationsSeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            ['site-web', 'Site web ou plateforme', 'Site web', 'Présenter une activité, vendre un service ou rassembler des utilisateurs.', ['Pages de présentation', 'Espace client ou catalogue selon le besoin']],
            ['application', 'Application', 'Application', 'Un service adapté à des utilisateurs sur ordinateur ou mobile.', ['Parcours et comptes adaptés', 'Fonctions définies pendant le cadrage']],
            ['outil-metier', 'Outil métier', 'Outil interne', 'Suivre une activité, un processus ou des décisions.', ['Gestion et suivi d’activité', 'Tableau de bord selon les données disponibles']],
            ['portail-client', 'Portail client', 'Espace client', 'Donner accès à des informations et actions selon chaque client.', ['Accès authentifié', 'Données et documents selon les permissions']],
            ['reservation', 'Système de réservation', 'Réservation', 'Gérer les disponibilités, demandes et confirmations.', ['Calendrier configurable', 'Règles de conflit et notifications']],
            ['devis', 'Génération de devis', 'Devis', 'Qualifier une demande et préparer une proposition selon des règles définies.', ['Formulaires de demande', 'Validation humaine du prix définitif']],
            ['tableau-de-bord', 'Tableau de bord', 'Données', 'Rendre une activité et ses données plus lisibles.', ['Indicateurs définis avec le client', 'Sources et actualisation à cadrer']],
            ['integration', 'Intégration de logiciels', 'Intégration', 'Faire dialoguer des services ou des outils existants.', ['Étude des interfaces et permissions', 'Journalisation des échanges']],
            ['automatisation', 'Automatisation', 'Automatisation', 'Réduire les tâches répétitives quand cela est utile et vérifiable.', ['Déclencheurs et règles documentés', 'Étapes sensibles soumises à validation']],
            ['agent-ia', 'Agent IA métier', 'Intelligence artificielle', 'Intégrer une assistance IA dans un cadre défini.', ['Limites et données autorisées', 'Validation humaine prévue selon les actions']],
            ['plateforme', 'Plateforme sur mesure', 'Plateforme', 'Réunir plusieurs parcours, comptes et outils autour d’un service.', ['Fonctions et accès à définir', 'Architecture et sécurité au cadrage']],
            ['projet-inedit', 'Projet inédit', 'Projet libre', 'Décrire une idée qui ne rentre pas dans une catégorie existante.', ['Étude de faisabilité', 'Proposition de première étape']],
        ];

        foreach ($solutions as $index => [$slug, $name, $category, $description, $features]) {
            Solution::query()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'category' => $category,
                'short_description' => $description,
                'problem' => $description,
                'features' => $features,
                'tools' => [],
                'customization' => 'Les fonctions, outils et niveaux d’accès se déterminent après étude du besoin.',
                'estimate_min' => null,
                'estimate_max' => null,
                'delivery_hint' => 'Le délai est confirmé après cadrage.',
                'protocol' => ['Découverte', 'Faisabilité', 'Cadrage', 'Réalisation et tests', 'Transmission'],
                'exclusions' => ['Un prix ou un délai définitif sans validation humaine'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $questions = [
            ['type', 'Que souhaitez-vous créer ?', 'select', ['Site ou plateforme', 'Application', 'Outil métier', 'Réservation ou devis', 'Intégration ou automatisation', 'Projet inédit'], true],
            ['activity', 'Pour quelle activité ?', 'text', [], false],
            ['users', 'Qui utilisera la solution ?', 'select', ['Moi ou mon équipe', 'Mes clients', 'Le public', 'Plusieurs équipes ou organisations'], true],
            ['user_count', 'Combien de personnes pourraient l’utiliser ?', 'select', ['1 à 5', '6 à 20', '21 à 100', 'Plus de 100', 'Je ne sais pas encore'], true],
            ['existing', 'Disposez-vous déjà d’un site ou d’un outil ?', 'select', ['Non', 'Oui, à faire évoluer', 'Oui, à connecter', 'Je ne sais pas encore'], true],
            ['tools', 'Quels outils doivent être pris en compte ?', 'textarea', [], false],
            ['features', 'Quelles fonctions imaginez-vous ?', 'multi', ['Espace client', 'Paiement', 'Intelligence artificielle', 'Application mobile', 'Géolocalisation', 'Calcul automatique de prix', 'Emails ou notifications', 'Connexion à d’autres outils'], false],
            ['unusual', 'Le projet doit-il être entièrement inédit ?', 'select', ['Oui', 'Non', 'Je ne sais pas encore'], true],
            ['preference', 'Comment préférez-vous échanger ?', 'select', ['Appel', 'Email', 'Rendez-vous dans le Var', 'Visioconférence', 'À discuter'], true],
        ];

        foreach ($questions as $index => [$key, $label, $inputType, $options, $required]) {
            EstimatorQuestion::query()->updateOrCreate(['key' => $key], [
                'label' => $label,
                'input_type' => $inputType,
                'options' => $options,
                'is_required' => $required,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ([
            ['Cadrage simple', ['max_features' => 1], 'à_cadrer'],
            ['Étude de plusieurs fonctions', ['min_features' => 2, 'max_features' => 4], 'à_cadrer'],
            ['Étude technique approfondie', ['min_features' => 5], 'étude_technique'],
        ] as $index => [$name, $conditions, $complexity]) {
            EstimatorRule::query()->updateOrCreate(['name' => $name], [
                'conditions' => $conditions,
                'complexity' => $complexity,
                'estimate_min' => null,
                'estimate_max' => null,
                'delivery_hint' => 'Délai à confirmer après étude humaine.',
                'requires_human_validation' => true,
                'is_active' => true,
                'priority' => 10 - $index,
            ]);
        }

        Offer::query()->updateOrCreate(['slug' => 'immersion-emet'], [
            'name' => 'Immersion Emet',
            'description' => 'Observation, cartographie, identification des blocages, priorisation et recommandations.',
            'half_day_price' => 150,
            'full_day_price' => 300,
            'included_items' => ['Observation', 'Cartographie', 'Priorisation', 'Recommandations'],
            'is_bookable' => true,
            'payment_enabled' => false,
            'is_active' => true,
        ]);

        Offer::query()->updateOrCreate(['slug' => 'mission-sur-mesure'], [
            'name' => 'Mission sur mesure', 'description' => 'Conception et développement d’une solution numérique selon un périmètre validé.',
            'included_items' => ['Faisabilité', 'Cadrage', 'Réalisation', 'Transmission'], 'is_bookable' => false, 'payment_enabled' => false, 'is_active' => true,
        ]);

        Offer::query()->updateOrCreate(['slug' => 'agent-entreprise'], [
            'name' => 'Agent Entreprise', 'description' => 'Configuration d’un environnement de travail augmenté, avec règles, sécurité et validations humaines.',
            'included_items' => ['Comptes', 'Permissions', 'Intégrations', 'Formation', 'Documentation'], 'is_bookable' => false, 'payment_enabled' => false, 'is_active' => true,
        ]);

        $zones = ['Tourves', 'Saint-Maximin', 'Brignoles', 'Toulon', 'Draguignan', 'Aix-en-Provence', 'Marseille', 'Autre zone sur demande'];

        foreach ($zones as $index => $name) {
            ServiceZone::query()->updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'region' => 'Var et environs',
                'fee' => null,
                'travel_minutes' => null,
                'notes' => 'Zone proposée par le mandat; couverture et frais à valider.',
                'is_active' => false,
                'sort_order' => $index + 1,
            ]);
        }

        $orvan = Project::query()->firstOrCreate(['slug' => 'orvan-intervention'], [
            'name' => 'ORVAN Intervention',
            'category' => 'Plateforme métier',
            'description' => 'Une plateforme métier opérationnelle conçue et développée sur mesure.',
            'difficulty' => 'Un système conçu pour soutenir une activité d’intervention professionnelle.',
            'features' => ['Plateforme métier dédiée', 'Conception et développement sur mesure'],
            'demonstrates' => ['Un besoin opérationnel traduit en outil métier', 'La conception et le développement d’un système sur mesure'],
            'status' => 'production', 'publication_allowed' => true, 'is_published' => true, 'sort_order' => 1,
        ]);

        $martha = Project::query()->firstOrCreate(['slug' => 'martha'], [
            'name' => 'Martha',
            'category' => 'Application',
            'description' => 'Une application développée en parallèle par Emet Analytics, avec l’ambition de réunir les fonctions nécessaires au pilotage et à l’orchestration d’une entreprise.',
            'difficulty' => 'Projet produit interne en cours de développement.',
            'features' => [],
            'demonstrates' => ['Un produit numérique développé en parallèle', 'Un projet distinct des prestations Emet et isolé dans son propre environnement'],
            'status' => 'en_developpement', 'publication_allowed' => true, 'is_published' => true, 'sort_order' => 2,
        ]);

        foreach ([
            $orvan->id => 'Présentation factuelle de la réalisation ORVAN Intervention et de son statut opérationnel.',
            $martha->id => 'Présentation de Martha comme produit distinct en cours de développement.',
        ] as $projectId => $scope) {
            DB::table('publication_permissions')->insertOrIgnore([
                'project_id' => $projectId,
                'granted' => true,
                'scope' => $scope,
                'granted_at' => now(),
                'withdrawn_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ([
            'contact_email' => config('emet.contact_email'),
            'phone' => null,
            'response_hours' => 'Les demandes sont traitées pendant les jours ouvrés.',
            'phone_hours' => null,
            'travel_hours' => null,
            'privacy_policy_version' => 'draft-1',
            'legal_publication_ready' => false,
            'public_indexable' => false,
        ] as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => json_encode($value, JSON_THROW_ON_ERROR), 'is_public' => in_array($key, ['contact_email', 'phone', 'response_hours', 'phone_hours', 'travel_hours', 'public_indexable'], true), 'updated_at' => now(), 'created_at' => now()],
            );
        }
    }
}
