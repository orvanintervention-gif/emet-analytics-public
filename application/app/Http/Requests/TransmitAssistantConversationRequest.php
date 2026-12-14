<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TransmitAssistantConversationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['name', 'email', 'phone', 'company_name'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => trim($this->input($field))]);
            }
        }
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => [$this->input('preferred_contact') === 'Appel' ? 'required' : 'nullable', 'string', 'max:35'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'preferred_contact' => ['required', 'in:Email,Appel'],
            'consent_contact' => ['required', 'accepted'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'error' => [
                'code' => 'invalid_request',
                'message' => 'Vérifiez vos coordonnées et l’accord de transmission.',
                'fields' => $validator->errors()->toArray(),
            ],
        ], 422)->header('Cache-Control', 'no-store'));
    }
}
