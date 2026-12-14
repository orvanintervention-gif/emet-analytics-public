<?php

namespace App\Support;

/**
 * Les aides au numérique relevées le 28/11/2026 (fichier 141, point 4), chacune avec sa source.
 * Elles servent à la page « Aides au numérique » et à son simulateur. Aucune aide n'est promise : seule la source fait foi.
 * « max_employees » reprend le plafond de salariés écrit dans « Pour qui » (null : la source ne donne pas de plafond chiffré).
 */
class DigitalAids
{
    public const CHECKED_ON = '28 novembre 2026';

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return [
            ['max_employees' => 49, 'area' => 'Pays de la Loire', 'name' => 'Pays de la Loire Investissement numérique', 'kind' => 'Subvention', 'what' => 'Logiciels et outils numériques, dont un logiciel ou une application métier développé selon le cahier des charges de l’entreprise.', 'amount' => '30 % des dépenses éligibles (comptées hors taxes, au moins 5 000 €), 40 % pour une solution éco-conçue ; aide plafonnée à 15 000 €.', 'who' => 'Entreprises de moins de 50 salariés, créées depuis plus de 2 ans, avec un chiffre d’affaires de 10 M€ au plus.', 'note' => 'Le dossier est déposé avant l’engagement des dépenses.', 'sources' => [['label' => 'Règlement (Région Pays de la Loire)', 'url' => 'https://www.paysdelaloire.fr/sites/default/files/aides/e6430c27-2274-11ea-998f-67dc6da911d7/_pays-de-la-loire-investissement-numeriqueriri-pdl_e6430c27_ri.pdf'], ['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/RnifIEyQwMDhXw/region-des-pays-de-la-loire/pays-de-la-loire-investissement-numerique-pdlin.html']]],
            ['max_employees' => 500, 'area' => 'Centre-Val de Loire', 'name' => 'CAP’TN Transformation numérique', 'kind' => 'Subvention', 'what' => 'Un volet conseil et un volet investissement numérique (programme de 24 mois au plus, avec un rapport d’étude de moins de 12 mois).', 'amount' => 'Volet investissement : jusqu’à 30 % des dépenses éligibles, pour une subvention comprise entre 10 000 et 200 000 €.', 'who' => 'Entreprises jusqu’à 500 salariés, immatriculées au registre national des entreprises, dans les secteurs listés par la Région.', 'note' => null, 'sources' => [['label' => 'Fiche France Num', 'url' => 'https://www.francenum.gouv.fr/aides-financieres/captn-transformation-numerique']]],
            ['max_employees' => null, 'area' => 'Centre-Val de Loire', 'name' => 'CAP Économie de proximité', 'kind' => 'Subvention', 'what' => 'Les investissements des petites entreprises de proximité.', 'amount' => 'Subvention de 800 à 20 000 €, jusqu’à 30 % des dépenses.', 'who' => 'PME artisanales et commerciales de proximité, et structures de l’économie sociale et solidaire.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/cRNPGZx2wMDhXw/region-centre-val-de-loire/cap-economie-de-proximite.html']]],
            ['max_employees' => 9, 'area' => 'Nouvelle-Aquitaine', 'name' => 'Les défis numériques des TPE', 'kind' => 'Accompagnement', 'what' => 'Un accompagnement à la transformation numérique, pas le logiciel lui-même.', 'amount' => 'Jusqu’à 4 jours d’intervention, sans reste à charge.', 'who' => 'TPE de moins de 10 salariés, avec moins de 2 M€ de chiffre d’affaires.', 'note' => null, 'sources' => [['label' => 'Fiche France Num', 'url' => 'https://www.francenum.gouv.fr/aides-financieres/programme-transformation-numerique-des-tpe-les-defis-numeriques'], ['label' => 'Fiche Infogreffe', 'url' => 'https://mesaidespubliques.infogreffe.fr/aides/nouvelle-aquitaine-programme-aide-transformation-numerique-tpe']]],
            ['max_employees' => 49, 'area' => 'Auvergne-Rhône-Alpes', 'name' => 'Atouts Numériques', 'kind' => 'Accompagnement', 'what' => 'Des conseils, dont un diagnostic de maturité numérique, pas le logiciel lui-même.', 'amount' => 'Accompagnement financé à 100 % par la Région et l’Union européenne (FEDER).', 'who' => 'TPE et PME de moins de 50 salariés.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/dicv3w/region-auvergne-rhone-alpes/mettre-en-oeuvre-un-projet-numerique-avec-atouts-numeriques.html']]],
            ['max_employees' => null, 'area' => 'Provence-Alpes-Côte d’Azur', 'name' => 'Move2Digital', 'kind' => 'Accompagnement', 'what' => 'Un soutien à l’adoption de l’intelligence artificielle, des objets connectés et de la cybersécurité.', 'amount' => 'Selon la fiche.', 'who' => 'PME autonomes dont le siège ou un établissement est dans la région.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/dQNP3w/region-sud/move2digital-adoption-de-technologies-ia-l-iot-et-cybersecurite.html']]],
            ['max_employees' => null, 'area' => 'Hauts-de-France', 'name' => 'Booster TPE Numérique (CCI)', 'kind' => 'Accompagnement', 'what' => 'Un accompagnement des petites entreprises dans leur numérique, pas le logiciel lui-même.', 'amount' => 'Pris en charge à 100 % jusqu’au 31/12/2026, pour les entreprises qui n’ont pas eu de Booster en 2025.', 'who' => 'TPE de la région.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/SFRPGSwMDA4v/cci-hauts-de-france/booster-tpe-numerique.html']]],
            ['max_employees' => null, 'area' => 'Guadeloupe', 'name' => 'Chèque TIC', 'kind' => 'Subvention', 'what' => 'Des prestations numériques réalisées par un prestataire.', 'amount' => 'Jusqu’à 80 % du montant du projet ; le chèque est valable 4 mois.', 'who' => 'Entreprises et associations, selon la fiche.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/VCRf3w/region-guadeloupe/cheque-tic.html']]],
            ['max_employees' => 49, 'area' => 'Toute la France', 'name' => 'Prêt Boost transformation numérique (Bpifrance)', 'kind' => 'Prêt', 'what' => 'Un prêt pour financer un projet numérique. Ce n’est pas une subvention : il se rembourse.', 'amount' => 'Selon la fiche.', 'who' => 'TPE et PME jusqu’à 49 salariés, créées depuis au moins 3 ans.', 'note' => null, 'sources' => [['label' => 'Fiche les-aides.fr', 'url' => 'https://les-aides.fr/aide/dHQvIEwMDA6P/bpifrance/pret-boost-transformation-numerique.html']]],
        ];
    }

    /** @return list<array<string, string>> */
    public static function closed(): array
    {
        return [
            ['name' => 'Chèque France Num (500 €)', 'text' => 'Aide de l’État de 2021, fermée.', 'url' => 'https://www.francenum.gouv.fr/aides-financieres/guides-et-conseils-financiers/cheque-france-num-aide-de-500-euros-pour-soutenir'],
            ['name' => 'Chèque numérique pour un commerce connecté (Île-de-France)', 'text' => 'Dépôt des demandes fermé depuis le 24 octobre 2025.', 'url' => 'https://www.iledefrance.fr/cheque-numerique'],
        ];
    }
}
