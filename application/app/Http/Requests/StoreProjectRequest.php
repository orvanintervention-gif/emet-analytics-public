<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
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
        $requestType = (string) $this->route('type');
        $isFounderRequest = $requestType === 'founder';
        $isCustomRequest = $requestType === 'custom';
        $isProblemRequest = in_array($requestType, ['project', 'idea', 'custom', 'environment', 'other'], true);
        $founderModules = ['Clients / CRM', 'Prospects / pipeline', 'Projets et tâches', 'Planning', 'Documents', 'Catalogue et offres', 'Commandes et suivi', 'Support', 'Missions et interventions', 'Équipe et prestataires'];
        $featureRules = ['string', 'max:120', 'distinct'];
        $descriptionRules = ['required', 'string', 'min:20', 'max:5000'];
        $problemRules = ['nullable', 'string', 'max:3000'];

        if ($isProblemRequest) {
            $descriptionRules = ['nullable', 'string', 'max:5000'];
            $problemRules = ['required', 'string', 'max:3000'];
        }

        if ($isFounderRequest) {
            $featureRules[] = Rule::in($founderModules);
        }

        return [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:35'],
            'profile' => ['required', 'in:Entreprise,Indépendant,Association'],
            'company_name' => [$isFounderRequest ? 'required' : 'nullable', 'string', 'max:200'],
            'activity' => ['nullable', 'string', 'max:180'],
            'solution_type' => ['nullable', 'string', 'max:140'],
            'application_name' => ['nullable', 'string', 'max:120'],
            'brand_colors' => ['nullable', 'string', 'max:160'],
            'integration' => ['nullable', 'string', 'max:180'],
            'hosting_mode' => ['nullable', Rule::in(['autonome', 'gere'])],
            'routine_description' => ['nullable', 'string', 'max:1000'],
            'import_description' => ['nullable', 'string', 'max:1200'],
            'description' => $descriptionRules,
            'problem' => $problemRules,
            'users_context' => ['nullable', 'string', 'max:2000'],
            'workflow' => ['nullable', 'string', 'max:2000'],
            'tools' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'array', $isFounderRequest ? 'max:3' : ($isCustomRequest ? 'max:19' : 'max:20')],
            'features.*' => $featureRules,
            'timing' => ['nullable', 'string', 'max:100'],
            'budget' => ['nullable', 'string', 'max:120'],
            'preference' => ['nullable', 'string', 'in:Appel,Email,Rendez-vous dans le Var,Visioconférence,Déplacement en PACA,À discuter'],
            'estimate_answers' => ['nullable', 'array'],
            'estimate_answers.type' => ['nullable', 'string', 'max:120'],
            'estimate_answers.activity' => ['nullable', 'string', 'max:180'],
            'estimate_answers.users' => ['nullable', 'string', 'max:120'],
            'estimate_answers.user_count' => ['nullable', 'string', 'max:120'],
            'estimate_answers.existing' => ['nullable', 'string', 'max:120'],
            'estimate_answers.tools' => ['nullable', 'string', 'max:1000'],
            'estimate_answers.unusual' => ['nullable', 'string', 'max:120'],
            'estimate_answers.preference' => ['nullable', 'string', 'in:Appel,Email,Rendez-vous dans le Var,Visioconférence,Déplacement en PACA,À discuter'],
            'estimate_answers.features' => ['nullable', 'array', 'max:12'],
            'estimate_answers.features.*' => ['string', 'max:120'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'extensions:pdf,jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'problem.required' => 'Décrivez le problème ou le travail que vous souhaitez améliorer.',
        ];
    }
}
