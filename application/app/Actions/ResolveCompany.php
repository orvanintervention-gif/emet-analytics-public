<?php

namespace App\Actions;

use App\Models\Company;

class ResolveCompany
{
    /** @param array<string, mixed> $data */
    public function handle(array $data): ?Company
    {
        $name = trim((string) ($data['company_name'] ?? ''));

        if (($data['profile'] ?? null) !== 'Entreprise' || $name === '') {
            return null;
        }

        $normalizedName = mb_strtolower($name);

        return Company::query()->whereRaw('LOWER(name) = ?', [$normalizedName])->first()
            ?? Company::create([
                'name' => $name,
                'activity' => $data['activity'] ?? null,
            ]);
    }
}
