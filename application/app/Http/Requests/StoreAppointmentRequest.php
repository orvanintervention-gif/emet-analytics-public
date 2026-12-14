<?php

namespace App\Http\Requests;

use App\Actions\PublicAppointmentSlots;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            // Numéro appelable, validé et normalisé côté serveur (voir prepareForValidation et PhoneNumber).
            'phone' => ['nullable', 'string', 'max:35', function (string $attribute, mixed $value, \Closure $fail): void {
                if (PhoneNumber::normalize($value) === null) {
                    $fail('Indiquez un numéro de téléphone valide, par exemple 06 12 34 56 78 ou +33 6 12 34 56 78.');
                }
            }],
            'profile' => ['nullable', 'in:Entreprise,Indépendant,Association'],
            'company_name' => ['nullable', 'string', 'max:200'],
            // Seuls les modes proposés sur la page sont acceptés (par téléphone seulement, sauf réglage contraire).
            'appointment_type' => ['required', 'string', 'in:'.implode(',', PublicAppointmentSlots::publicChannels())],
            // La durée est fixée par le serveur ; une autre valeur envoyée est refusée.
            'duration_minutes' => ['nullable', 'integer', 'in:'.PublicAppointmentSlots::DURATION_MINUTES],
            'offer_slug' => ['nullable', 'string', 'max:100', 'regex:/^lab-[a-z-]+$/'],
            // Valeur d'un créneau proposé : un instant UTC, par exemple « 2026-12-01T09:30Z ».
            'desired_at' => ['required', 'string', 'regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}Z$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** Un numéro valide est enregistré au format international (+33612345678) ; un numéro invalide reste tel quel pour être refusé. */
    protected function prepareForValidation(): void
    {
        $normalized = PhoneNumber::normalize($this->input('phone'));

        if ($normalized !== null) {
            $this->merge(['phone' => $normalized]);
        }
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->input('appointment_type') === 'phone' && blank($this->input('phone'))) {
                $validator->errors()->add('phone', 'Indiquez un numéro auquel vous joindre pour cet appel.');
            }

            // La date n'est examinée qu'une fois son format validé : une valeur invalide ne provoque jamais d'erreur serveur.
            if ($validator->errors()->has('desired_at')) {
                return;
            }

            // Le créneau est vérifié pour le mode choisi : les horaires peuvent différer entre téléphone et visio.
            if ($validator->errors()->has('appointment_type')) {
                return;
            }

            if (! app(PublicAppointmentSlots::class)->isBookable($this->input('desired_at'), $this->input('appointment_type'))) {
                $validator->errors()->add('desired_at', 'Ce créneau n’est pas disponible pour ce mode de rendez-vous. Choisissez un créneau dans la liste proposée.');
            }
        }];
    }
}
