<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class FounderPricing
{
    /**
     * @return array{
     *     timezone: string,
     *     launch_label: string,
     *     is_prelaunch: bool,
     *     current: array<string, mixed>,
     *     stages: array<int, array<string, mixed>>
     * }
     */
    public static function data(): array
    {
        $timezone = (string) config('emet.founder_pricing.timezone', 'Europe/Paris');
        $configuredStages = (array) config('emet.founder_pricing.stages', []);
        $now = CarbonImmutable::now($timezone);
        $launchAt = CarbonImmutable::parse($configuredStages[0]['starts_at'], $timezone);
        $isPrelaunch = $now->lessThan($launchAt);
        $activeIndex = null;
        $stages = [];

        foreach ($configuredStages as $index => $stage) {
            $startsAt = CarbonImmutable::parse($stage['starts_at'], $timezone);
            $endsAt = isset($stage['ends_at']) ? CarbonImmutable::parse($stage['ends_at'], $timezone) : null;
            $isActive = $now->greaterThanOrEqualTo($startsAt) && ($endsAt === null || $now->lessThan($endsAt));

            if ($isActive) {
                $activeIndex = $index;
            }

            $isOpening = $isPrelaunch && $index === 0;
            $isFinal = $index === array_key_last($configuredStages);
            $stateLabel = match (true) {
                $isOpening => 'Tarif d’ouverture',
                $isActive && $isFinal => 'Tarif final stable',
                $isActive => 'Tarif en vigueur',
                $isFinal => 'Tarif final',
                $now->lessThan($startsAt) => 'À venir',
                default => 'Palier précédent',
            };

            $stages[] = [
                ...$stage,
                'price_label' => number_format((int) $stage['price'], 0, ',', ' '),
                'is_active' => $isActive,
                'is_opening' => $isOpening,
                'is_final' => $isFinal,
                'state_label' => $stateLabel,
            ];
        }

        $selectedIndex = $activeIndex ?? ($isPrelaunch ? 0 : max(0, count($stages) - 1));
        $increaseCount = max(0, count($stages) - 1);
        $currentPrice = (int) $stages[$selectedIndex]['price'];

        return [
            'timezone' => $timezone,
            'launch_label' => (string) config('emet.founder_pricing.launch_label', 'lundi 2 novembre 2026'),
            'is_prelaunch' => $isPrelaunch,
            'current' => $stages[$selectedIndex],
            'stages' => $stages,
            'final' => $stages[array_key_last($stages)],
            'stage_count' => count($stages),
            'stage_count_words' => self::countInWords(count($stages)),
            'increase_count' => $increaseCount,
            'increase_count_words' => self::countInWords($increaseCount),
            'installments' => self::installments($currentPrice),
        ];
    }

    /**
     * Échéancier publié (30 / 40 / 30 %), au centime, la dernière échéance absorbant l'arrondi.
     *
     * @return list<array{percent: int, amount: float, label: string}>
     */
    public static function installments(int $price): array
    {
        $totalCents = $price * 100;
        $allocated = 0;
        $parts = [];

        foreach ([30, 40, 30] as $index => $percent) {
            $cents = $index === 2 ? $totalCents - $allocated : (int) round($totalCents * $percent / 100);
            $allocated += $cents;
            $amount = $cents / 100;
            $parts[] = [
                'percent' => $percent,
                'amount' => $amount,
                'label' => number_format($amount, $cents % 100 === 0 ? 0 : 2, ',', ' '),
            ];
        }

        return $parts;
    }

    private static function countInWords(int $count): string
    {
        return [0 => 'aucun', 1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq', 6 => 'six', 7 => 'sept'][$count] ?? (string) $count;
    }

    public static function assistantContext(): string
    {
        $pricing = self::data();
        $stageLines = array_map(
            fn (array $stage): string => '- '.$stage['price_label'].' € : '.$stage['period_label'].($stage['is_final'] ? ' — tarif final stable.' : '.'),
            $pricing['stages'],
        );
        $currentLine = $pricing['is_prelaunch']
            ? 'L’ouverture officielle de l’offre est prévue le '.$pricing['launch_label'].' ; son tarif d’ouverture est de '.$pricing['current']['price_label'].' € (TVA non applicable). Les prises de contact, demandes de devis et commandes après acceptation d’un devis sont possibles dès maintenant.'
            : 'À la date actuelle, le tarif applicable est de '.$pricing['current']['price_label'].' € (TVA non applicable, '.$pricing['current']['period_label'].').';

        return "Calendrier officiel de l’Édition Fondateur (heure de Paris) :\n".$currentLine."\n".implode("\n", $stageLines)."\nLes dates sont fixes et les ".$pricing['increase_count_words']." hausses ne dépendent pas du nombre de clients. Présente le prix du palier applicable à la date actuelle et n’invente pas de tarif. La société bénéficie actuellement de la franchise en base : la TVA n’est pas applicable (art. 293 B du CGI) ; n’écris jamais « HT » ni « TTC ». Pour l’Édition Fondateur, la livraison est prévue en 7 à 15 jours après validation écrite du périmètre. La proposition confirme le périmètre retenu avant tout engagement. Modalités de paiement publiées : 30 % à la commande après acceptation du devis, 40 % à la présentation d’une version fonctionnelle en environnement de test, puis 30 % à la livraison après la recette prévue. Le règlement se fait par virement SEPA selon l’échéance portée sur chaque facture. Un formulaire ou échange avec l’assistant n’est pas une commande et ne déclenche aucun paiement. En cas d’arrêt d’un projet professionnel après commande, on décompte les prestations réalisées et les dépenses externes non annulables prévues au devis, puis on rembourse tout trop-perçu relatif aux prestations non réalisées. Les droits de rétractation et remboursements prévus par la loi s’appliquent lorsqu’ils concernent le client. Pour les détails, renvoie vers les Conditions commerciales et le devis accepté.";
    }
}
