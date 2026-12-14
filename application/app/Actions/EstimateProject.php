<?php

namespace App\Actions;

use App\Models\EstimatorRule;

class EstimateProject
{
    /** @param array<string, mixed> $answers
     * @return array{complexity: string, estimate_min: string|null, estimate_max: string|null, delivery_hint: string|null, requires_human_validation: bool}
     */
    public function evaluate(array $answers): array
    {
        foreach (EstimatorRule::query()->where('is_active', true)->orderByDesc('priority')->orderBy('id')->get() as $rule) {
            if ($this->matches($rule->conditions ?? [], $answers)) {
                return [
                    'complexity' => $rule->complexity,
                    'estimate_min' => $rule->estimate_min,
                    'estimate_max' => $rule->estimate_max,
                    'delivery_hint' => $rule->delivery_hint,
                    'requires_human_validation' => $rule->requires_human_validation,
                ];
            }
        }

        return [
            'complexity' => 'a_cadrer',
            'estimate_min' => null,
            'estimate_max' => null,
            'delivery_hint' => null,
            'requires_human_validation' => true,
        ];
    }

    /** @param array<string, mixed> $conditions
     * @param  array<string, mixed>  $answers
     */
    private function matches(array $conditions, array $answers): bool
    {
        if (($conditions['always'] ?? false) === true) {
            return true;
        }

        foreach (($conditions['answers'] ?? []) as $key => $expected) {
            if (($answers[$key] ?? null) !== $expected) {
                return false;
            }
        }

        $featureCount = count($answers['features'] ?? []);

        if (isset($conditions['min_features']) && $featureCount < $conditions['min_features']) {
            return false;
        }

        if (isset($conditions['max_features']) && $featureCount > $conditions['max_features']) {
            return false;
        }

        return true;
    }
}
