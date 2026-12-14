<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Aucune page du site ne peut être affichée dans le site d'un autre (protection contre le « clickjacking »,
 * notamment pour la gestion). Seul le widget du diagnostic, prévu pour les partenaires, déclare lui-même qui peut l'intégrer.
 */
class FrameGuard
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $embeddable = str_contains((string) $response->headers->get('Content-Security-Policy'), 'frame-ancestors *');
        if (! $embeddable && ! $response->headers->has('X-Frame-Options')) {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        }

        return $response;
    }
}
