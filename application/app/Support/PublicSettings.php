<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicSettings
{
    /** @return array<string, mixed> */
    public function all(): array
    {
        $settings = [
            'contact_email' => config('emet.contact_email'),
            'phone' => config('emet.phone'),
            'response_hours' => null,
            'phone_hours' => null,
            'phone_schedule' => config('emet.phone_schedule', []),
            'travel_hours' => null,
            'var_zones' => [],
            'privacy_policy_version' => '2026-10-27-admin-assistant-v3',
            'legal_publisher' => config('emet.legal.publisher'),
            'legal_address' => config('emet.legal.address'),
            'legal_registration' => config('emet.legal.registration'),
            'legal_vat' => config('emet.legal.vat'),
            'publication_director' => config('emet.legal.publication_director'),
            'legal_host' => config('emet.legal.host'),
            'legal_publication_ready' => false,
            'privacy_publication_ready' => false,
            'terms_publication_ready' => false,
            'public_indexable' => config('emet.public_indexable'),
        ];

        if (! Schema::hasTable('settings')) {
            return $settings;
        }

        $savedSettings = DB::table('settings')->where('is_public', true)->pluck('value', 'key');

        foreach ($savedSettings as $key => $value) {
            $decodedValue = json_decode($value, true);
            $settings[$key] = json_last_error() === JSON_ERROR_NONE ? $decodedValue : $value;
        }

        return $settings;
    }
}
