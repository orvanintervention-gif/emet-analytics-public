<?php

namespace App\Providers;

use App\Support\PublicSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('public-requests', function (Request $request): array {
            $limits = [Limit::perMinute(5)->by('public|'.$request->ip())];
            $email = Str::lower(trim($request->string('email')->toString()));

            // Les formulaires envoient un accusé de réception à l'adresse saisie : on plafonne les envois vers une même
            // adresse, pour que le site ne serve pas à inonder la boîte d'un tiers (même en changeant d'adresse IP).
            if ($email !== '') {
                $limits[] = Limit::perHour(5)->by('public-email|'.hash('sha256', $email));
            }

            return $limits;
        });

        RateLimiter::for('admin-login', function (Request $request): array {
            $email = Str::lower($request->string('email')->toString());

            // Par couple adresse + IP, et par IP seule : changer d'adresse à chaque essai ne contourne plus la limite.
            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(10)->by('admin-login-ip|'.$request->ip()),
            ];
        });

        RateLimiter::for('emet-assistant-history', function (Request $request): Limit {
            return Limit::perMinute(30)->by('emet-assistant-history|'.$request->ip());
        });

        RateLimiter::for('emet-assistant-chat', function (Request $request): array {
            $limitResponse = fn (Request $request, array $headers) => response()->json([
                'error' => ['code' => 'rate_limited', 'message' => 'Trop de messages envoyés. Réessayez un peu plus tard.'],
            ], 429, $headers);

            return [
                Limit::perMinute(6)->by('minute|emet-assistant-chat|'.$request->ip())->response($limitResponse),
                Limit::perMinute(4)->by('minute|emet-assistant-session|'.$request->session()->getId())->response($limitResponse),
                Limit::perDay(48)->by('day|emet-assistant-chat|'.$request->ip())->response($limitResponse),
                Limit::perDay(max(1, min(1000, (int) config('emet.assistant.daily_request_limit', 200))))
                    ->by('day|emet-assistant-global')->response($limitResponse),
            ];
        });

        // Sprint, application 7 : une limite par visiteur (le plafond global par jour est dans LabController).
        RateLimiter::for('sprint-ai', function (Request $request): array {
            $limitResponse = fn (Request $request, array $headers) => response()->json([
                'error' => ['code' => 'rate_limited', 'message' => 'Vous avez fait beaucoup d’essais : réessayez un peu plus tard.'],
            ], 429, $headers);

            return [
                Limit::perMinute(3)->by('minute|sprint-ai|'.$request->ip())->response($limitResponse),
                Limit::perDay(10)->by('day|sprint-ai|'.$request->ip())->response($limitResponse),
            ];
        });

        RateLimiter::for('emet-assistant-handoff', function (Request $request): array {
            $limitResponse = fn (Request $request, array $headers) => response()->json([
                'error' => ['code' => 'rate_limited', 'message' => 'Trop de demandes envoyées. Réessayez plus tard.'],
            ], 429, $headers);

            return [
                Limit::perHour(2)->by('hour|emet-assistant-handoff|'.$request->ip())->response($limitResponse),
                Limit::perDay(5)->by('day|emet-assistant-handoff|'.$request->ip())->response($limitResponse),
            ];
        });

        View::share('siteSettings', app(PublicSettings::class)->all());
    }
}
