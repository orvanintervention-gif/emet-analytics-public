<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminAssistantController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmetAssistantController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\ParticuliersController;
use App\Http\Controllers\PublicRequestController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

Route::redirect('/ce-que-nous-construisons', '/autre-projet', 301)->name('pages.construire');
Route::get('/solutions', [SiteController::class, 'capabilities'])->name('solutions.index');
Route::get('/solutions/{solution:slug}', [SiteController::class, 'solution'])->name('solutions.show');
Route::get('/application-emet', [SiteController::class, 'founderApplication'])->name('offers.founder');
Route::get('/application-emet/preparer', [SiteController::class, 'requestForm'])->defaults('type', 'founder')->name('requests.create.founder');
Route::get('/sur-mesure', [SiteController::class, 'customApplication'])->name('offers.custom');
Route::get('/sur-mesure/demande', [SiteController::class, 'requestForm'])->defaults('type', 'custom')->name('requests.create.custom');
Route::get('/creer-un-projet', [SiteController::class, 'requestForm'])->defaults('type', 'project')->name('requests.create.project');
Route::get('/idee-atypique', [SiteController::class, 'requestForm'])->defaults('type', 'idea')->name('requests.create.idea');
Route::get('/comparer-un-devis', [SiteController::class, 'requestForm'])->defaults('type', 'quote')->name('requests.create.quote');
Route::redirect('/estimateur', '/application-emet', 301)->name('estimator.create');
Route::get('/immersion-emet', [SiteController::class, 'page'])->defaults('slug', 'immersion-emet')->name('pages.immersion');
Route::redirect('/mission-sur-mesure', '/sur-mesure', 301)->name('pages.mission');
Route::get('/environnement-ia', [SiteController::class, 'page'])->defaults('slug', 'environnement-ia')->name('pages.environment');
Route::get('/environnement-ia/demande', [SiteController::class, 'requestForm'])->defaults('type', 'environment')->name('requests.create.environment');
Route::redirect('/agent-entreprise', '/environnement-ia', 301)->name('pages.agent');
Route::get('/autre-projet', [SiteController::class, 'page'])->defaults('slug', 'autre-projet')->name('pages.other');
Route::get('/autre-projet/demande', [SiteController::class, 'requestForm'])->defaults('type', 'other')->name('requests.create.other');
Route::get('/comment-on-travaille', [SiteController::class, 'howWeWork'])->name('pages.method');
Route::redirect('/methode-et-protocole', '/comment-on-travaille', 301);
Route::get('/autonomie', [SiteController::class, 'page'])->defaults('slug', 'autonomie')->name('pages.autonomy');
Route::get('/realisations', [SiteController::class, 'projects'])->name('projects.index');
Route::get('/orvan', [SiteController::class, 'project'])->defaults('slug', 'orvan-intervention')->name('projects.orvan');
Route::get('/martha', [SiteController::class, 'martha'])->name('projects.martha');
// Orvalead (14/12/2026) : page statique, déclarée avant /realisations/{slug} (aucune ligne en base à créer en production).
Route::get('/realisations/orvalead', [SiteController::class, 'orvalead'])->name('projects.orvalead');
Route::get('/orvan-en-chiffres', [SiteController::class, 'orvanFigures'])->name('projects.orvan.figures');
Route::get('/aides-numerique', [SiteController::class, 'digitalAids'])->name('pages.digital-aids');
Route::get('/aides-numerique/simulateur', [SiteController::class, 'digitalAidsSimulator'])->name('pages.digital-aids.simulator');
Route::get('/barometre-ressaisie', [SiteController::class, 'barometer'])->name('pages.barometer');
Route::get('/exemples', [SiteController::class, 'playables'])->name('playables.index');
Route::get('/exemples/{slug}', [SiteController::class, 'playable'])->where('slug', '[a-z0-9-]+')->name('playables.show');
Route::get('/tarifs', [SiteController::class, 'pricing'])->name('pages.pricing');
// ÉMET Particuliers et la vidéo « La machine du cerveau » (décisions de Sasha, 30/11/2026).
Route::get('/particuliers', [ParticuliersController::class, 'index'])->name('particuliers');
Route::get('/cgv-particuliers', [ParticuliersController::class, 'terms'])->name('particuliers.terms');
Route::get('/la-machine', [ParticuliersController::class, 'machine'])->name('machine');
// Annonce du Générateur ÉMET retirée le 09/12/2026 (décision de Sasha : trop loin de la finition pour l'annoncer).
// /generateur redirige vers l'accueil en 302 (réversible). GenerateurController et la vue site/generateur restent
// dans le dépôt : pour remettre l'annonce, rétablir Route::get('/generateur', [GenerateurController::class, 'index']).
Route::redirect('/generateur', '/', 302)->name('generateur');
Route::get('/de-la-demande-au-devis', [SiteController::class, 'need'])->defaults('slug', 'de-la-demande-au-devis')->name('needs.quote');
Route::get('/planning-interventions-sans-conflit', [SiteController::class, 'need'])->defaults('slug', 'planning-interventions-sans-conflit')->name('needs.planning');
Route::get('/comparatif', [SiteController::class, 'comparison'])->name('pages.comparison');
Route::get('/realisations/{slug}', [SiteController::class, 'project'])->name('projects.show');
Route::get('/var', [SiteController::class, 'page'])->defaults('slug', 'var')->name('pages.var');
Route::get('/rendez-vous', [SiteController::class, 'appointment'])->name('appointments.create');
Route::post('/rendez-vous', [PublicRequestController::class, 'storeAppointment'])->middleware('throttle:public-requests')->name('appointments.store');
// ÉMET Lab temporairement retiré (décision Sasha, 30/11/2026) : /lab et toutes ses sous-pages redirigent en 302
// vers /orvan-en-chiffres (des liens ont été envoyés par e-mail, donc aucune erreur 404).
// Le code du Lab reste dans le dépôt (LabController, vues site/lab/*) pour la refonte future.
Route::any('/lab', [LabController::class, 'redirectToOrvanFigures'])->name('lab.index');
Route::any('/lab/calculateur', [LabController::class, 'redirectToOrvanFigures'])->name('lab.calculator');
Route::any('/lab/a-vos-couleurs', [LabController::class, 'redirectToOrvanFigures'])->name('lab.generator');
Route::any('/lab/outils/{slug}', [LabController::class, 'redirectToOrvanFigures'])->where('slug', '[a-z0-9-]+')->name('lab.sprint');
Route::any('/lab/duel', [LabController::class, 'redirectToOrvanFigures'])->name('lab.duel');
Route::any('/lab/diagnostic', [LabController::class, 'redirectToOrvanFigures'])->name('lab.diagnostic');
// Le widget des partenaires : ni session, ni cookie, ni jeton (aucune donnée n'est recueillie).
Route::get('/widget/diagnostic', [LabController::class, 'diagnosticWidget'])
    ->withoutMiddleware([\Illuminate\Cookie\Middleware\EncryptCookies::class, \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, \Illuminate\Session\Middleware\StartSession::class, \Illuminate\View\Middleware\ShareErrorsFromSession::class, \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class])
    ->name('widget.diagnostic');
Route::any('/lab/{demo}', [LabController::class, 'redirectToOrvanFigures'])->where('demo', 'demande-avec-prix|devis|planning')->name('lab.show');
Route::any('/lab/{any}', [LabController::class, 'redirectToOrvanFigures'])->where('any', '.*')->name('lab.catchall');
Route::get('/demander-un-rappel', [SiteController::class, 'callback'])->name('callback.create');
Route::post('/estimateur/apercu', [PublicRequestController::class, 'previewEstimate'])->middleware('throttle:public-requests')->name('estimates.preview');
Route::get('/contact', [SiteController::class, 'page'])->defaults('slug', 'contact')->name('pages.contact');
Route::get('/qui-sommes-nous', [SiteController::class, 'page'])->defaults('slug', 'qui-sommes-nous')->name('pages.about');
// Plan 154 (S2, 15/12/2026) : la page de la personne, avec ses données structurées (ProfilePage + Person).
Route::get('/sasha-bellalou', [SiteController::class, 'sashaBellalou'])->name('pages.sasha');
Route::get('/assistant-emet/historique', [EmetAssistantController::class, 'historyForVisitor'])
    ->middleware('throttle:emet-assistant-history')->name('assistant.history');
Route::post('/assistant-emet/messages', [EmetAssistantController::class, 'message'])
    ->middleware('throttle:emet-assistant-chat')->name('assistant.messages');
Route::post('/assistant-emet/transmettre', [EmetAssistantController::class, 'transmit'])
    ->middleware('throttle:emet-assistant-handoff')->name('assistant.transmit');
Route::get('/questions-frequentes', [SiteController::class, 'page'])->defaults('slug', 'questions-frequentes')->name('pages.faq');
Route::get('/confidentialite', [SiteController::class, 'page'])->defaults('slug', 'confidentialite')->name('pages.privacy');
Route::get('/mentions-legales', [SiteController::class, 'page'])->defaults('slug', 'mentions-legales')->name('pages.legal');
Route::get('/conditions-commerciales', [SiteController::class, 'page'])->defaults('slug', 'conditions-commerciales')->name('pages.terms');

Route::post('/demandes/{type}', [PublicRequestController::class, 'storeProject'])
    ->where('type', 'project|idea|estimate|founder|custom|environment|other')
    ->middleware('throttle:public-requests')
    ->name('requests.store');
Route::post('/devis-a-comparer', [PublicRequestController::class, 'storeQuote'])->middleware('throttle:public-requests')->name('quotes.store');
Route::post('/demander-un-rappel', [PublicRequestController::class, 'storeCallback'])->middleware('throttle:public-requests')->name('callback.store');
// Route POST du Lab désactivée avec le reste du Lab (redirigée en 302 par /lab/a-vos-couleurs ci-dessus).
Route::get('/merci/{type}', [SiteController::class, 'thanks'])->where('type', 'project|idea|quote|estimate|callback|founder|custom|environment|other|appointment|apercu')->name('requests.thanks');

Route::get('/gestion/connexion', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/gestion/connexion', [AdminAuthController::class, 'store'])->middleware('throttle:admin-login')->name('admin.login.store');
Route::post('/gestion/deconnexion', [AdminAuthController::class, 'destroy'])->middleware('auth')->name('admin.logout');

Route::middleware(['auth', 'admin'])->prefix('gestion')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'index'])->defaults('section', 'tableau-de-bord')->name('dashboard');
    Route::get('/assistant', [AdminAssistantController::class, 'index'])->name('assistant');
    Route::post('/assistant', [AdminAssistantController::class, 'ask'])->middleware('throttle:8,1')->name('assistant.ask');
    Route::get('/{section}', [AdminController::class, 'index'])->where('section', 'tableau-de-bord|prospects|entreprises|demandes|projets|estimations|devis|rendez-vous|calendrier|disponibilites|zones|solutions|tarifs|notifications|documents|parametres|activites')->name('section');
    Route::get('/prospects/{lead}', [AdminController::class, 'lead'])->whereNumber('lead')->name('leads.show');
    Route::post('/prospects/{lead}/statut', [AdminController::class, 'updateLeadStatus'])->whereNumber('lead')->name('leads.status');
    Route::post('/prospects/{lead}/email-suivi', [AdminController::class, 'sendLeadLifecycleEmail'])->whereNumber('lead')->name('leads.email');
    Route::post('/prospects/{lead}/taches', [AdminController::class, 'createLeadTask'])->whereNumber('lead')->name('tasks.create');
    Route::post('/entreprises', [AdminController::class, 'saveCompany'])->name('companies.save');
    Route::post('/taches/{task}/statut', [AdminController::class, 'updateTaskStatus'])->whereNumber('task')->name('tasks.status');
    Route::post('/rendez-vous/{appointment}/statut', [AdminController::class, 'updateAppointmentStatus'])->whereNumber('appointment')->name('appointments.status');
    Route::post('/projets/{project}/publication', [AdminController::class, 'toggleProjectPublication'])->whereNumber('project')->name('projects.publication');
    Route::post('/projets/enregistrer', [AdminController::class, 'saveProject'])->name('projects.save');
    Route::post('/zones', [AdminController::class, 'saveZone'])->name('zones.save');
    Route::post('/zones/{serviceZone}/basculer', [AdminController::class, 'toggleZone'])->whereNumber('serviceZone')->name('zones.toggle');
    Route::post('/disponibilites', [AdminController::class, 'storeAvailability'])->name('availability.store');
    Route::post('/disponibilites/{availabilityRule}/basculer', [AdminController::class, 'toggleAvailability'])->whereNumber('availabilityRule')->name('availability.toggle');
    Route::post('/calendrier/indisponibilites', [AdminController::class, 'storeBlock'])->name('availability.blocks.store');
    Route::post('/calendrier/indisponibilites/{availabilityBlock}/supprimer', [AdminController::class, 'deleteBlock'])->whereNumber('availabilityBlock')->name('availability.blocks.delete');
    Route::post('/solutions', [AdminController::class, 'saveSolution'])->name('solutions.save');
    Route::post('/solutions/{solution}/basculer', [AdminController::class, 'toggleSolution'])->whereNumber('solution')->name('solutions.toggle');
    Route::post('/tarifs/offres/{offer}', [AdminController::class, 'saveOffer'])->whereNumber('offer')->name('offers.save');
    Route::post('/tarifs/deplacements', [AdminController::class, 'saveTravelRule'])->name('travel-rules.save');
    Route::post('/tarifs/deplacements/{travelRule}/basculer', [AdminController::class, 'toggleTravelRule'])->whereNumber('travelRule')->name('travel-rules.toggle');
    Route::post('/tarifs/regles', [AdminController::class, 'saveEstimatorRule'])->name('estimator-rules.save');
    Route::post('/tarifs/regles/{estimatorRule}/basculer', [AdminController::class, 'toggleEstimatorRule'])->whereNumber('estimatorRule')->name('estimator-rules.toggle');
    Route::post('/parametres', [AdminController::class, 'saveSettings'])->name('settings.save');
    Route::get('/documents/{document}/telecharger', [AdminController::class, 'downloadDocument'])->whereNumber('document')->name('documents.download');
});
