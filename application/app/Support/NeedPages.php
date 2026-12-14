<?php

namespace App\Support;

/**
 * Lot 3 (29/11) : les pages « besoin » du lot de dimanche (LOT_CODE_DIMANCHE_SOIR.md, points 1 et 2).
 * Sans montant : le prix renvoie vers la page de l'offre. Les preuves renvoient vers ORVAN en ligne,
 * /orvan-en-chiffres et le dépôt public de preuves.
 */
class NeedPages
{
    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        $offer = [
            'title' => 'Le prix',
            'text' => 'Édition Fondateur : une application à votre nom, avec une IA et trois fonctions métier définies avec vous. Livrée en 7 à 15 jours après validation écrite du périmètre. Pour un autre périmètre : sur devis.',
        ];
        $closing = 'Les métiers ne sont que des exemples : l’application s’adapte à presque toutes les activités de services.';

        return [
            'de-la-demande-au-devis' => [
                'slug' => 'de-la-demande-au-devis',
                'route' => 'needs.quote',
                'meta_title' => 'De la demande au devis, sans ressaisir | ÉMET Analytics',
                'meta_description' => 'Votre client décrit son besoin, la demande arrive complète, et le devis se calcule. Voyez la mécanique en ligne sur ORVAN et dans nos preuves techniques.',
                'eyebrow' => 'Demandes et devis',
                'title' => 'La demande qui devient un devis',
                'answer' => 'Pour aller vite, la demande doit arriver complète, vos prestations et vos prix doivent déjà être enregistrés, et les totaux doivent se calculer seuls. Un logiciel de devis tout fait peut suffire. Une application sur mesure a du sens quand le devis doit suivre vos règles à vous et rester lié à la demande et au reste de votre travail.',
                'steps' => [
                    ['label' => 'Étape 1, la demande', 'text' => 'Le client choisit sa prestation, indique la quantité et la distance : le prix se calcule devant lui. Vous recevez une demande complète, que vous suivez étape par étape.', 'demo' => 'demande-avec-prix', 'external_url' => 'https://orvan-intervention.fr/', 'button' => 'Voir ORVAN en ligne'],
                    ['label' => 'Étape 2, le devis et les preuves', 'text' => 'Une fois les prestations, règles et conditions enregistrées, chaque calcul reste cohérent et vérifiable. Consultez nos chiffres datés et nos relevés techniques publics.', 'demo' => 'devis', 'route' => 'projects.orvan.figures', 'button' => 'Voir ORVAN en chiffres'],
                ],
                'note' => 'ORVAN applique cette mécanique en ligne. Dans votre application, le périmètre écrit précise comment la demande alimente le devis.',
                'enough' => ['title' => 'Quand un logiciel tout fait suffit', 'text' => 'Des devis simples, avec peu de règles particulières.'],
                'not_enough' => ['title' => 'Quand il ne suffit plus', 'items' => [
                    'vos prix suivent des règles qu’il ne sait pas appliquer ;',
                    'vous recopiez les mêmes informations d’un outil à l’autre ;',
                    'le suivi après le devis se fait de tête ou dans un tableur.',
                ]],
                'real_world' => null,
                'offer' => $offer,
                'closing' => $closing,
            ],
            'planning-interventions-sans-conflit' => [
                'slug' => 'planning-interventions-sans-conflit',
                'route' => 'needs.planning',
                'meta_title' => 'Un planning d’interventions sans conflit | ÉMET Analytics',
                'meta_description' => 'Un planning qui refuse une journée trop chargée ou une équipe sans la bonne compétence, et dit pourquoi. Vérifiez nos réalisations et preuves publiques.',
                'eyebrow' => 'Planning et interventions',
                'title' => 'Un planning d’interventions qui ne se contredit pas',
                'answer' => 'Les conflits se découvrent trop tard quand le planning est dans la tête ou dans un tableur qui accepte tout. La solution : un planning qui connaît la charge de chaque journée et les compétences de chaque équipe, et qui refuse ce qui ne tient pas.',
                'steps' => [
                    ['label' => 'En ligne sur ORVAN', 'text' => 'ORVAN coordonne les demandes, les compétences, les zones et les créneaux d’intervention dans un même dossier vérifié par plus de 1 000 tests automatiques.', 'demo' => 'planning', 'route' => 'projects.orvan.figures', 'button' => 'Voir ORVAN en chiffres'],
                    ['label' => 'Relevés techniques publics', 'text' => 'Consultez les preuves techniques publiques de nos applications et de leurs tests automatisés.', 'demo' => 'planning-preuves', 'external_url' => 'https://github.com/orvanintervention-gif/preuves-techniques', 'button' => 'Consulter le dépôt de preuves'],
                ],
                'note' => null,
                'enough' => ['title' => 'Quand un agenda partagé suffit', 'text' => 'Peu d’intervenants, peu de contraintes.'],
                'not_enough' => ['title' => 'Quand il ne suffit plus', 'items' => [
                    'il faut vérifier les compétences avant d’affecter ;',
                    'les journées débordent sans que personne le voie ;',
                    'il faut recopier la demande du client dans l’agenda.',
                ]],
                'real_world' => 'Dans une vraie application, chaque intervenant peut voir ses missions sur son téléphone et le client peut suivre l’avancement.',
                'offer' => $offer,
                'closing' => $closing,
            ],
        ];
    }

    /** La page « besoin » qui prolonge une démonstration du Lab, s'il y en a une. */
    public static function forDemo(string $demo): ?array
    {
        foreach (self::all() as $page) {
            foreach ($page['steps'] as $step) {
                if ($step['demo'] === $demo) {
                    return $page;
                }
            }
        }

        return null;
    }
}
