<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Règle unique des dates du calendrier : la base garde l'heure universelle (UTC).
 *
 * - Écriture : toute date est convertie en UTC avant d'être enregistrée.
 *   Une chaîne sans fuseau est comprise comme une heure de Paris (le fuseau de l'application).
 * - Lecture : la valeur de la base est lue comme une heure UTC, et rendue en UTC.
 * - Les comparaisons et les requêtes se font donc en UTC ; la conversion à l'heure de Paris
 *   n'a lieu qu'à l'affichage (->setTimezone('Europe/Paris')).
 *
 * La date rendue est immuable : un setTimezone() d'affichage ne modifie pas l'attribut du modèle.
 *
 * @implements CastsAttributes<CarbonImmutable|null, mixed>
 */
class UtcDateTime implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?CarbonImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return CarbonImmutable::instance($value)->utc();
        }

        return CarbonImmutable::parse((string) $value, 'UTC');
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $date = $value instanceof DateTimeInterface
            ? CarbonImmutable::instance($value)
            : CarbonImmutable::parse((string) $value, (string) config('app.timezone', 'Europe/Paris'));

        return $date->utc()->format('Y-m-d H:i:s');
    }
}
