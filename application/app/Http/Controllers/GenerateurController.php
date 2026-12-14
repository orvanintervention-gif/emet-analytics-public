<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Annonce du Générateur ÉMET, en construction (décision de Sasha du 07/12/2026) :
 * une annonce, pas une vente — aucun prix, aucune date, aucun bouton de commande.
 */
class GenerateurController extends Controller
{
    public function index(): View
    {
        return view('site.generateur', [
            'metaTitle' => 'Le Générateur ÉMET, en construction | ÉMET Analytics',
            'metaDescription' => 'ÉMET construit un générateur d’applications sur mesure : vous racontez votre métier, l’IA vous propose quatre maquettes, puis votre application s’imprime sous vos yeux. Où nous en sommes, sans enjoliver.',
        ]);
    }
}
