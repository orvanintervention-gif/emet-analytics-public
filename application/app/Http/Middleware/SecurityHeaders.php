<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * En-têtes de sécurité des pages (audit du 29/11) : pas de devinette du type de fichier, référent réduit,
 * caméra, micro et position refusés, et une politique de contenu (CSP) stricte.
 * La CSP a d'abord tourné en mode test (« Report-Only ») : 0 alerte sur 35 pages en ligne le 29/11 ; elle bloque depuis.
 * Scripts : chaque balise <script> du site porte un jeton à usage unique ($cspNonce) et la CSP utilise 'strict-dynamic'.
 * Seuls nos scripts portant le jeton, et ceux qu'ils ajoutent eux-mêmes (mesure d'audience après accord), s'exécutent ;
 * les navigateurs récents ignorent alors toute liste d'adresses. La liste de secours, pour les navigateurs anciens,
 * ne contient que les services réellement configurés.
 * Le widget du diagnostic garde « frame-ancestors * » : il est fait pour être intégré chez les partenaires.
 * HSTS et le passage forcé en HTTPS sont réglés dans la configuration du serveur web, pour couvrir aussi les fichiers statiques.
 */
class SecurityHeaders
{
    /** false : mode test (Report-Only) ; true : la CSP bloque réellement. */
    public const ENFORCE_CSP = true;

    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(18));
        View::share('cspNonce', $nonce);

        $response = $next($request);
        $headers = $response->headers;

        foreach ([
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
        ] as $name => $value) {
            if (! $headers->has($name)) {
                $headers->set($name, $value);
            }
        }

        $embeddable = str_contains((string) $headers->get('Content-Security-Policy'), 'frame-ancestors *');
        $headers->set(self::ENFORCE_CSP ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only', self::policy($nonce, $embeddable));

        return $response;
    }

    public static function policy(string $nonce, bool $embeddable = false, bool $enforce = self::ENFORCE_CSP): string
    {
        // Mesure d'audience et publicité : chargées seulement après accord du visiteur, et seulement si un identifiant est configuré.
        $analytics = filled(config('emet.tracking.google_analytics_id'));
        $ads = filled(config('emet.tracking.google_ads_id'));
        $meta = filled(config('emet.tracking.meta_pixel_id'));
        $google = $analytics || $ads;

        $scriptHosts = [
            ...($google ? ['https://www.googletagmanager.com'] : []),
            ...($ads ? ['https://www.googleadservices.com', 'https://googleads.g.doubleclick.net'] : []),
            ...($meta ? ['https://connect.facebook.net'] : []),
        ];
        // Images et envois de mesures : ces adresses ne peuvent pas exécuter de script.
        $dataHosts = [
            ...($google ? ['https://www.googletagmanager.com', 'https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.g.doubleclick.net', 'https://www.google.com'] : []),
            ...($ads ? ['https://www.googleadservices.com', 'https://googleads.g.doubleclick.net', 'https://*.doubleclick.net'] : []),
            ...($meta ? ['https://www.facebook.com', 'https://connect.facebook.net'] : []),
        ];
        $frameHosts = [
            ...($google ? ['https://www.googletagmanager.com'] : []),
            ...($ads ? ['https://td.doubleclick.net'] : []),
        ];

        $sources = static fn (string $base, array $hosts): string => trim($base.' '.implode(' ', array_unique($hosts)));

        return implode('; ', array_filter([
            "default-src 'self'",
            $sources("script-src 'self' 'nonce-".$nonce."' 'strict-dynamic'", $scriptHosts),
            "style-src 'self' 'unsafe-inline'",
            $sources("img-src 'self' data:", $dataHosts),
            "font-src 'self' data:",
            $sources("connect-src 'self'", $dataHosts),
            "media-src 'self'",
            $sources("frame-src 'self'", $frameHosts),
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            'frame-ancestors '.($embeddable ? '*' : "'self'"),
            // Ignorée par les navigateurs en mode test : on ne l'ajoute qu'en mode bloquant.
            $enforce ? 'upgrade-insecure-requests' : null,
        ]));
    }
}
