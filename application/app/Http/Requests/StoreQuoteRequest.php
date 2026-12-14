<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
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
            'phone' => ['nullable', 'string', 'max:35'],
            'profile' => ['required', 'in:Entreprise,Indépendant,Association'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'activity' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'provider' => ['nullable', 'string', 'max:160'],
            'quoted_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'quote_date' => ['nullable', 'date', 'before_or_equal:today'],
            'objective' => ['required', 'in:second_avis,perimetre,amelioration,budget'],
            'quote_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'extensions:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'quote_transmission_consent' => ['accepted'],
        ];
    }
}
