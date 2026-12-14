<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SendAssistantMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('message'))) {
            $this->merge(['message' => trim($this->input('message'))]);
        }
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'message' => ['required', 'string', 'min:1', 'max:2000'],
            'ai_notice_accepted' => ['required', 'accepted'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'error' => [
                'code' => 'invalid_request',
                'message' => 'Vérifiez le message et l’information sur le traitement par l’IA.',
                'fields' => $validator->errors()->toArray(),
            ],
        ], 422)->header('Cache-Control', 'no-store'));
    }
}
