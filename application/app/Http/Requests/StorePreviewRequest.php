<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * « La recevoir à vos couleurs » (plan 119, jour 14) : le visiteur DEMANDE l'aperçu d'une démonstration à sa marque.
 * Traitement manuel : un agent le prépare, Sasha le valide, l'envoi part d'IONOS. Aucune relance.
 */
class StorePreviewRequest extends FormRequest
{
    /** Les démonstrations du Lab qui proposent l'aperçu. */
    public const DEMOS = ['demande-avec-prix', 'devis', 'planning'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website' => ['prohibited'], // champ piège, invisible pour les personnes
            'demo' => ['required', 'string', 'in:'.implode(',', self::DEMOS)],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'activity' => ['required', 'string', 'min:2', 'max:160'],
            'site_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'brand_name' => ['nullable', 'string', 'max:40'],
            'brand_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'consent_preview' => ['accepted'],
        ];
    }

    /** En cas d'erreur, on revient directement sur le formulaire, pas en haut de la démonstration. */
    protected function getRedirectUrl(): string
    {
        return strtok(parent::getRedirectUrl(), '#').'#lab-preview-form';
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'consent_preview.accepted' => 'Cochez la case pour que nous puissions vous envoyer l’aperçu.',
            'site_url.url' => 'Indiquez l’adresse complète de votre site, par exemple https://www.exemple.fr.',
        ];
    }
}
