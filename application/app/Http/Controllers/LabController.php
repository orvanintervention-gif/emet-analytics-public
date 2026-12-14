<?php

namespace App\Http\Controllers;

use App\Support\LabExamples;
use App\Services\SprintRequestAnalyzer;
use App\Support\LabTools;
use App\Support\SprintApps;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

/**
 * ÉMET Lab : démonstrations publiques qui fonctionnent dans le navigateur.
 * Toutes les données affichées sont fictives et présentées comme telles.
 * Rien de ce que le visiteur saisit dans une démonstration n'est envoyé au serveur.
 *
 * Temporairement désactivé le 30/11/2026 (décision Sasha) : toutes les adresses /lab et /lab/*
 * redirigent en 302 vers /orvan-en-chiffres ; le code reste conservé ici pour la refonte future,
 * avec « noindex,nofollow » garanti sur chaque vue.
 */
class LabController extends Controller
{
    public function redirectToOrvanFigures(): RedirectResponse
    {
        return redirect()->route('projects.orvan.figures', status: 302)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
    /** @return array<string, array{slug: string, number: string, title: string, problem: string, summary: string, real_world: string}> */
    public static function demos(): array
    {
        return [
            'demande-avec-prix' => [
                'slug' => 'demande-avec-prix',
                'number' => '01',
                'title' => 'Une demande qui arrive avec son prix',
                'problem' => '« Les demandes arrivent incomplètes, et je dois rappeler pour chiffrer. »',
                'summary' => 'Votre client choisit sa prestation, indique la quantité et la distance : le prix se calcule devant lui. Vous recevez une demande complète, que vous suivez étape par étape.',
                'meta_description' => 'Votre client choisit sa prestation, la quantité et la distance : le prix se calcule devant lui, et vous recevez une demande complète.',
                'real_world' => 'Dans une vraie application, la distance se calcule automatiquement depuis l’adresse, comme sur ORVAN, notre plateforme en ligne.',
            ],
            'devis' => [
                'slug' => 'devis',
                'number' => '02',
                'title' => 'Un devis prêt en quelques clics',
                'problem' => '« Je passe mes soirées à refaire des devis à la main. »',
                'summary' => 'Les lignes, la remise, la TVA ou la franchise, l’échéancier : tout se calcule pendant que vous tapez, puis s’imprime proprement.',
                'real_world' => 'Dans une vraie application, vos prestations, vos prix et vos conditions sont déjà enregistrés : il ne reste qu’à choisir.',
            ],
            'planning' => [
                'slug' => 'planning',
                'number' => '03',
                'title' => 'Le planning des interventions',
                'problem' => '« Je cale les interventions de tête, et je découvre les conflits trop tard. »',
                'summary' => 'Placez les missions en attente sur la semaine. Le planning refuse une journée trop chargée ou une équipe qui n’a pas la bonne compétence, et dit pourquoi.',
                'real_world' => 'Dans une vraie application, chaque intervenant voit ses missions sur son téléphone et le client suit l’avancement.',
            ],
        ];
    }

    public function index(): View
    {
        // Seuls les exemples qui ont un vrai écran d'application sont publiés ; les catégories vides ne sont pas proposées.
        $examples = LabExamples::published();
        $counts = array_count_values(array_column($examples, 'category'));

        return view('site.lab.index', [
            'demos' => self::demos(),
            'sprintApps' => SprintApps::released(),
            'labTools' => LabTools::releasedInLab(),
            'examples' => $examples,
            'exampleCategories' => array_intersect_key(LabExamples::categories(), $counts),
            'exampleCounts' => $counts,
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'ÉMET Lab : essayez une application de gestion sans inscription',
            'metaDescription' => '20 exemples et 3 démonstrations d’application de gestion à essayer en un clic : fiche client, devis, planning, stock. Données fictives, sans inscription.',
        ]);
    }

    /** Lot 4 (29/11) : le générateur « votre application à vos couleurs en 30 s ». Rien n'est envoyé ni enregistré. */
    public function generator(): View
    {
        $examples = LabExamples::published();
        $counts = array_count_values(array_column($examples, 'category'));

        return view('site.lab.generator', [
            'examples' => $examples,
            'exampleCategories' => array_intersect_key(LabExamples::categories(), $counts),
            'exampleCounts' => $counts,
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Votre application à vos couleurs en 30 secondes | ÉMET Lab',
            'metaDescription' => 'Tapez le nom de votre entreprise, choisissez vos couleurs : 20 écrans d’application passent à votre marque. Rien n’est envoyé ni enregistré.',
        ]);
    }

    /**
     * Le sprint des 7 micro-applications. Avant midi le jour de sa sortie, l'appli répond (pour le clip du STUDIO),
     * mais elle n'est ni listée, ni indexée.
     */
    public function sprint(string $slug): View
    {
        $app = SprintApps::find($slug);
        abort_if($app === null, 404);

        return view('site.lab.sprint', [
            'app' => $app,
            'others' => array_filter(SprintApps::released(), fn (array $other): bool => $other['slug'] !== $slug),
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => $app['title'].' | ÉMET Lab',
            'metaDescription' => $app['meta_description'],
        ]);
    }

    /**
     * Sprint, application 7 : l'analyse d'une demande libre. Le texte n'est ni enregistré ni journalisé.
     * L'IA n'est appelée que sous le plafond d'appels du jour ; au-delà, ou si elle échoue, la simulation répond, et le dit.
     */
    public function sprintAnalyze(Request $request, SprintRequestAnalyzer $analyzer): JsonResponse
    {
        $validated = $request->validate(['text' => ['required', 'string', 'min:10', 'max:'.SprintRequestAnalyzer::MAX_LENGTH]], [
            'text.required' => 'Écrivez la demande à analyser.',
            'text.min' => 'Écrivez au moins une phrase (10 caractères).',
            'text.max' => 'La demande est trop longue : 800 caractères au plus.',
        ]);

        $globalKey = 'sprint-ai-global:'.now('Europe/Paris')->toDateString();
        $aiAllowed = config('emet.sprint_ai.enabled') && ! RateLimiter::tooManyAttempts($globalKey, max(0, (int) config('emet.sprint_ai.daily_limit')));
        if ($aiAllowed) {
            RateLimiter::hit($globalKey, 86400);
        }

        return response()->json($analyzer->analyze($validated['text'], (bool) $aiAllowed))->header('Cache-Control', 'private, no-store');
    }

    /** Le duel des ressaisies : public à sa date de sortie (avant, il répond mais n'est ni listé ni indexé). */
    public function duel(): View
    {
        return view('site.lab.duel', [
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Le duel des ressaisies : le même devis, deux fois | ÉMET Lab',
            'metaDescription' => 'Faites le même devis à la main, puis avec l’application : le chronomètre compte vos deux temps. Sans inscription, rien n’est enregistré.',
        ]);
    }

    /** Le diagnostic en 3 minutes : public à sa date de sortie. */
    public function diagnostic(): View
    {
        return view('site.lab.diagnostic', [
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Le diagnostic en 3 minutes : par quoi commencer | ÉMET Lab',
            'metaDescription' => 'Huit questions sur votre façon de travailler : où vous perdez du temps, et par quoi commencer. Rien n’est enregistré, aucune adresse demandée.',
        ]);
    }

    /** Le widget du diagnostic, à intégrer chez les partenaires : aucune session, aucun cookie, aucune donnée recueillie. */
    public function diagnosticWidget(): \Illuminate\Http\Response
    {
        return response()->view('site.lab.diagnostic-widget')
            ->header('Content-Security-Policy', 'frame-ancestors *')
            ->header('Cache-Control', 'private, max-age=3600') // « private » : chaque visiteur garde son propre jeton de CSP.
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function show(string $demo): View
    {
        $demos = self::demos();
        abort_unless(isset($demos[$demo]), 404);

        return view('site.lab.show', [
            'demo' => $demos[$demo],
            'demos' => $demos,
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => $demos[$demo]['title'].' — ÉMET Lab',
            'metaDescription' => $demos[$demo]['meta_description'] ?? $demos[$demo]['summary'],
        ]);
    }

    public function calculator(): View
    {
        return view('site.lab.calculator', [
            'page' => ['robots' => 'noindex,nofollow'],
            'metaTitle' => 'Combien vous coûte votre administratif ? — ÉMET Lab',
            'metaDescription' => 'Un calcul simple, sans inscription : le temps passé chaque mois à reprendre les demandes, faire les devis et tenir le planning, et ce qu’il représente.',
        ]);
    }
}
