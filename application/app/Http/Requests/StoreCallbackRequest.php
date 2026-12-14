<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Le formulaire « Être rappelé » de /particuliers (texte de la partie 6 du dossier 161) : prénom, téléphone, créneau, accord. */
    public function isParticuliers(): bool
    {
        return $this->input('origin') === 'particuliers';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isParticuliers()) {
            return [
                'website' => ['prohibited'],
                'origin' => ['required', 'in:particuliers'],
                'first_name' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'string', 'max:35'],
                'preferred_slot' => ['required', 'in:matin,après-midi,soir'],
                'reason' => ['nullable', 'string', 'max:1000'],
                'consent_callback' => ['accepted'],
            ];
        }

        return [
            'website' => ['prohibited'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:35'],
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'consent_callback.accepted' => 'Cochez la case pour accepter d’être rappelé(e).',
            'preferred_slot.required' => 'Choisissez un créneau.',
        ];
    }
}
