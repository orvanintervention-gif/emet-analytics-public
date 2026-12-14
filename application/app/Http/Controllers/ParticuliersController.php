<?php

namespace App\Http\Controllers;

use App\Support\MachineVideo;
use Illuminate\View\View;

/**
 * ÉMET Particuliers (décisions de Sasha du 30/11/2026, fichiers 161 et 162) et la page de la vidéo
 * « La machine du cerveau ».
 */
class ParticuliersController extends Controller
{
    public function index(): View
    {
        return view('site.particuliers', [
            'metaTitle' => 'Votre environnement d’IA, construit autour de votre vie | ÉMET Analytics',
            'metaDescription' => 'Votre IA installée avec vous, à distance sécurisée partout en France, sur place en option près de Tourves : vidéos, photos, réseaux, e-mails, agenda, projets, voyages. Une seule offre sur mesure, de 290 € à 590 €, sur devis au prix ferme, sans abonnement. TVA non applicable.',
            'videoJsonLd' => MachineVideo::jsonLd(route('particuliers')),
        ]);
    }

    public function terms(): View
    {
        return view('site.particuliers-cgv', [
            'metaTitle' => 'Conditions générales de vente : ÉMET Particuliers',
            'metaDescription' => 'Les conditions de vente d’ÉMET Particuliers : offre sur mesure sur devis au prix ferme, paiement, droit de rétractation de 14 jours et formulaire, données personnelles, médiation de la consommation.',
        ]);
    }

    public function machine(): View
    {
        return view('site.machine', [
            'metaTitle' => MachineVideo::TITLE,
            'metaDescription' => 'Filmé en direct sur l’ordinateur du fondateur d’ÉMET Analytics : un cerveau (Claude, d’Anthropic) pilote des agents IA de Google, d’OpenAI et d’Anthropic. Récapitulatif écrit scène par scène.',
            'videoJsonLd' => MachineVideo::jsonLd(route('machine')),
        ]);
    }
}
