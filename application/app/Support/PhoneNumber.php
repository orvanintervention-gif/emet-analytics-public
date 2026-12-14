<?php

namespace App\Support;

/**
 * Numéro de téléphone saisi sur le site : validé et normalisé côté serveur au format international (E.164).
 *
 * Accepté :
 * - format français : « 06 12 34 56 78 », « 06.12.34.56.78 », « 0612345678 » → +33612345678 ;
 * - « +33 6 12 34 56 78 », « +33 (0)6 12 34 56 78 », « 0033 6 12 34 56 78 » → +33612345678 ;
 * - international : « +44 20 7946 0958 », « 0044 20 7946 0958 » → +442079460958.
 *
 * Refusé : lettres (« injoignable »), numéro français qui n'a pas 10 chiffres, numéro sans indicatif
 * qui ne commence pas par 0, numéro international de moins de 8 ou de plus de 15 chiffres.
 */
class PhoneNumber
{
    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        // Séparateurs admis : espaces (y compris insécables), points, tirets, barres obliques, parenthèses.
        $compact = preg_replace('/[\s\x{00A0}\x{202F}.\-\/()]+/u', '', trim($value));

        if ($compact === null || $compact === '' || preg_match('/^\+?\d+$/', $compact) !== 1) {
            return null;
        }

        if (str_starts_with($compact, '00')) {
            $compact = '+'.substr($compact, 2);
        }

        // France : « +33 (0)6… » s'écrit aussi avec le 0 national entre parenthèses.
        if (preg_match('/^\+330([1-9]\d{8})$/', $compact, $parts) === 1) {
            return '+33'.$parts[1];
        }

        if (preg_match('/^0([1-9]\d{8})$/', $compact, $parts) === 1) {
            return '+33'.$parts[1];
        }

        if (str_starts_with($compact, '+33')) {
            return preg_match('/^\+33[1-9]\d{8}$/', $compact) === 1 ? $compact : null;
        }

        // Autres pays : indicatif puis numéro, 8 à 15 chiffres au total (norme E.164).
        return preg_match('/^\+[1-9]\d{7,14}$/', $compact) === 1 ? $compact : null;
    }
}
