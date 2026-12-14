<?php

use App\Console\Commands\PruneExpiredSubmissions;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (config('emet.retention.enabled')) {
    Schedule::command(PruneExpiredSubmissions::class, ['--execute'])
        ->dailyAt('03:15')
        ->withoutOverlapping(120);
}

Schedule::command('app:retry-outbound-notifications')->everyFiveMinutes()->withoutOverlapping(10);

// Rappel la veille d'un rendez-vous confirmé : la commande cherche les rendez-vous qui commencent dans 23 à 25 heures.
// Elle est « due » à chaque passage du planificateur, quelle que soit la cadence du déclencheur IONOS (une tâche
// toutes les 15 minutes ne tournerait que si ce déclencheur passe pile à :00, :15, :30 ou :45). Un seul rappel par
// rendez-vous : le marqueur reminder_attempted_at et l'e-mail sont écrits ensemble, sous verrou. withoutOverlapping
// empêche deux exécutions simultanées.
Schedule::command('app:send-appointment-reminders')->everyMinute()->withoutOverlapping(10);
