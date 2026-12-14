<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Le sprint « 7 jours ouvrés, 7 micro-applications » (liste finale du cerveau, 29/11).
 * Chaque appli est mise en ligne la veille au soir (pour le clip du STUDIO) ; elle n'est listée et indexée
 * qu'à partir de midi le jour de sa sortie. Données fictives ; rien de ce que le visiteur saisit n'est gardé.
 */
class SprintApps
{
    private const TIMEZONE = 'Europe/Paris';

    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return [
            'devis-options-marge' => [
                'slug' => 'devis-options-marge',
                'number' => 1,
                'releases_at' => '2026-12-02 12:00:00',
                'title' => 'Le devis à options, avec la marge visible',
                'problem' => '« Je fais des remises au feeling, et je découvre trop tard que je n’ai rien gagné. »',
                'summary' => 'Le client coche ses options et voit son prix. Vous, vous voyez en même temps votre marge, en euros et en pourcentage, et le prix minimum pour tenir la marge que vous visez.',
                'meta_description' => 'Un devis à options qui montre votre marge pendant que vous le préparez, et le prix minimum pour la tenir. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, vos coûts d’achat et votre taux horaire sont déjà enregistrés, et le devis part avec votre marque, sans jamais montrer la marge au client.',
            ],
            'fichier-clients-relances' => [
                'slug' => 'fichier-clients-relances',
                'number' => 2,
                'releases_at' => '2026-12-03 12:00:00',
                'title' => 'Le fichier clients qui prépare vos relances',
                'problem' => '« J’oublie de relancer les devis, et je ne sais plus qui j’ai appelé. »',
                'summary' => 'Chaque client a sa fiche et son historique. Ceux à relancer remontent tout seuls, le message de relance est préparé à partir de l’historique, et c’est vous qui validez.',
                'meta_description' => 'Un fichier clients avec historique, qui fait remonter les relances et prépare le message : vous validez. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, l’IA rédige la relance à partir de l’historique réel du client, et rien ne part sans votre validation.',
            ],
            'stock-seuil-alerte' => [
                'slug' => 'stock-seuil-alerte',
                'number' => 3,
                'releases_at' => '2026-12-07 12:00:00',
                'title' => 'Le stock qui prépare votre bon de commande',
                'problem' => '« Je m’aperçois qu’il manque un article le jour où j’en ai besoin. »',
                'summary' => 'Chaque article a son seuil d’alerte. Dès qu’un stock passe dessous, l’article s’ajoute au bon de commande préparé, regroupé par fournisseur, avec la quantité proposée.',
                'meta_description' => 'Un suivi de stock avec seuil d’alerte qui prépare le bon de commande par fournisseur. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, chaque sortie de stock vient d’une intervention ou d’une vente, et le bon de commande part au fournisseur après votre validation.',
            ],
            'planning-trajets' => [
                'slug' => 'planning-trajets',
                'number' => 4,
                'releases_at' => '2026-12-08 12:00:00',
                'title' => 'Le planning qui refuse les doublons et compte la route',
                'problem' => '« La même demande arrive deux fois, et mes équipes perdent leur journée sur la route. »',
                'summary' => 'Vous placez les missions de demain. Le planning repère la demande en double, refuse un créneau qui ne laisse pas le temps de la route, dit pourquoi, et trouve le créneau le plus tôt avec le moins de route.',
                'meta_description' => 'Un planning d’interventions qui refuse les doublons, compte le temps de route entre deux missions et propose le meilleur créneau. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, les temps de route se calculent depuis les vraies adresses, comme le prix d’ORVAN se calcule avec les distances de l’IGN.',
            ],
            'portail-suivi-demande' => [
                'slug' => 'portail-suivi-demande',
                'number' => 5,
                'releases_at' => '2026-12-09 12:00:00',
                'title' => 'Le portail « où en est ma demande ? »',
                'problem' => '« Mes clients m’appellent dix fois pour savoir où en est leur demande. »',
                'summary' => 'À gauche, ce que voit votre client ; à droite, votre côté. Chaque étape que vous validez apparaît aussitôt chez lui, avec la date prévue, et ses questions arrivent chez vous.',
                'meta_description' => 'Un portail de suivi où votre client voit l’avancement de sa demande et pose ses questions, sans vous appeler. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, votre client suit sa demande par un lien personnel et sécurisé, comme le suivi d’ORVAN, et reçoit un message à chaque étape.',
            ],
            'fiche-intervention' => [
                'slug' => 'fiche-intervention',
                'number' => 6,
                'releases_at' => '2026-12-10 12:00:00',
                'title' => 'La fiche d’intervention sur téléphone, avec le compte rendu',
                'problem' => '« Mes intervenants notent sur un carnet, et je retape tout le soir. »',
                'summary' => 'L’intervenant démarre la mission sur son téléphone, coche les points à faire, note ce qu’il a constaté, et fait valider le client. Le compte rendu arrive au bureau aussitôt, sans être retapé.',
                'meta_description' => 'Une fiche d’intervention sur téléphone : points à faire, constat, validation du client, et le compte rendu arrive au bureau. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, les photos et la signature sont jointes au dossier, et le compte rendu sert directement à la facture, comme dans ORVAN.',
            ],
            'assistant-demande' => [
                'slug' => 'assistant-demande',
                'number' => 7,
                'uses_ai' => true,
                'releases_at' => '2026-12-14 12:00:00',
                'title' => 'L’IA prépare la fiche et le devis, vous validez',
                'problem' => '« Les demandes arrivent en vrac par message, et je dois tout remettre en forme. »',
                'summary' => 'Collez une demande écrite librement : l’IA en tire une fiche (le besoin, le lieu, le délai, ce qui manque) et un brouillon de devis à partir de votre catalogue. Rien ne part sans votre validation.',
                'meta_description' => 'Une IA qui lit une demande libre et prépare la fiche et le brouillon de devis, que vous validez. Démonstration sans inscription.',
                'real_world' => 'Dans une vraie application, l’IA utilise votre propre catalogue et vos règles de prix, et la fiche validée devient une vraie demande, suivie jusqu’à la facture.',
            ],
        ];
    }

    public static function isReleased(array $app, ?CarbonImmutable $now = null): bool
    {
        $now ??= CarbonImmutable::now(self::TIMEZONE);

        return $now->greaterThanOrEqualTo(CarbonImmutable::parse($app['releases_at'], self::TIMEZONE));
    }

    /** @return array<string, array<string, mixed>> */
    public static function released(?CarbonImmutable $now = null): array
    {
        return array_filter(self::all(), fn (array $app): bool => self::isReleased($app, $now));
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
