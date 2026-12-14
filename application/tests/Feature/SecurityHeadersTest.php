<?php

namespace Tests\Feature;

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Audit de sécurité du 29/11 : en-têtes des pages, CSP sans script écrit dans les pages, HTTPS forcé et HSTS. */
class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    private function cspHeaderName(): string
    {
        return SecurityHeaders::ENFORCE_CSP ? 'Content-Security-Policy' : 'Content-Security-Policy-Report-Only';
    }

    public function test_pages_send_the_security_headers_and_a_strict_policy(): void
    {
        foreach (['/', '/tarifs', '/orvan-en-chiffres', '/comment-on-travaille', '/exemples', '/gestion/connexion', '/sitemap.xml'] as $url) {
            $response = $this->get($url)->assertOk();
            $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'), $url);
            $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'), $url);
            $this->assertStringContainsString('camera=()', (string) $response->headers->get('Permissions-Policy'), $url);
            $this->assertSame('SAMEORIGIN', $response->headers->get('X-Frame-Options'), $url);
            $csp = (string) $response->headers->get($this->cspHeaderName());
            $this->assertStringContainsString("default-src 'self'", $csp, $url);
            $this->assertStringContainsString("frame-ancestors 'self'", $csp, $url);
            $this->assertStringContainsString("object-src 'none'", $csp, $url);
            $this->assertDoesNotMatchRegularExpression("/script-src[^;]*'unsafe-(inline|eval)'/", $csp, $url);
        }

        // Les redirections 302 du Lab gardent aussi les en-têtes de sécurité et la CSP stricte.
        foreach (['/lab', '/lab/a-vos-couleurs'] as $url) {
            $response = $this->get($url)->assertStatus(302)->assertRedirect(route('projects.orvan.figures'));
            $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'), $url);
            $this->assertStringContainsString("default-src 'self'", (string) $response->headers->get($this->cspHeaderName()), $url);
        }
    }

    public function test_the_widget_stays_embeddable_and_keeps_its_own_referrer_rule(): void
    {
        $widget = $this->get('/widget/diagnostic')->assertOk();
        $this->assertFalse($widget->headers->has('X-Frame-Options'));
        $this->assertStringContainsString('private', (string) $widget->headers->get('Cache-Control'));
        $this->assertStringNotContainsString('public', (string) $widget->headers->get('Cache-Control'));
        $this->assertSame('no-referrer', $widget->headers->get('Referrer-Policy'));
        $this->assertStringContainsString('frame-ancestors *', (string) $widget->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('frame-ancestors *', (string) $widget->headers->get($this->cspHeaderName()));
    }

    public function test_the_blocking_policy_keeps_the_widget_exception_and_upgrades_requests(): void
    {
        $page = SecurityHeaders::policy('abc', false, true);
        $widget = SecurityHeaders::policy('abc', true, true);
        $this->assertStringContainsString("frame-ancestors 'self'", $page);
        $this->assertStringContainsString('frame-ancestors *', $widget);
        $this->assertStringContainsString("'nonce-abc'", $page);
        $this->assertStringContainsString('upgrade-insecure-requests', $page);
        $this->assertStringNotContainsString('upgrade-insecure-requests', SecurityHeaders::policy('abc', false, false));
    }

    public function test_scripts_need_the_nonce_and_only_configured_services_are_allowed(): void
    {
        config(['emet.tracking' => ['google_analytics_id' => null, 'google_ads_id' => null, 'google_ads_conversion_label' => null, 'meta_pixel_id' => null]]);
        $none = SecurityHeaders::policy('abc', false, true);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-abc' 'strict-dynamic'; /", $none);
        foreach (['googletagmanager', 'doubleclick', 'googleadservices', 'google-analytics', 'facebook'] as $host) {
            $this->assertStringNotContainsString($host, $none, $host);
        }

        config(['emet.tracking.google_analytics_id' => 'G-TEST', 'emet.tracking.meta_pixel_id' => '123']);
        $policy = SecurityHeaders::policy('abc', false, true);
        preg_match("/script-src ([^;]+)/", $policy, $script);
        $this->assertSame("'self' 'nonce-abc' 'strict-dynamic' https://www.googletagmanager.com https://connect.facebook.net", $script[1]);
        $this->assertStringNotContainsString('googleadservices', $policy);
        $this->assertStringNotContainsString('td.doubleclick.net', $policy);
        $this->assertStringContainsString('https://*.google-analytics.com', $policy);

        config(['emet.tracking.google_ads_id' => 'AW-TEST']);
        $withAds = SecurityHeaders::policy('abc', false, true);
        $this->assertStringContainsString('https://www.googleadservices.com', $withAds);
        $this->assertStringContainsString('https://td.doubleclick.net', $withAds);
    }

    public function test_every_script_tag_on_a_rendered_page_carries_the_nonce_of_its_policy(): void
    {
        foreach (['/', '/tarifs', '/orvan-en-chiffres', '/comment-on-travaille', '/gestion/connexion'] as $url) {
            $response = $this->get($url)->assertOk();
            preg_match("/'nonce-([^']+)'/", (string) $response->headers->get($this->cspHeaderName()), $nonce);
            preg_match_all('/<script\b([^>]*)>/i', (string) $response->getContent(), $tags);
            $this->assertNotEmpty($tags[1], $url);
            foreach ($tags[1] as $attributes) {
                if (str_contains($attributes, 'type="application/')) {
                    continue;
                }
                $this->assertStringContainsString('nonce="'.$nonce[1].'"', $attributes, $url);
            }
        }
    }

    public function test_no_page_relies_on_inline_scripts_or_inline_event_handlers(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php') || str_ends_with($file->getPathname(), 'welcome.blade.php')) {
                continue;
            }
            $source = (string) file_get_contents($file->getPathname());
            $this->assertDoesNotMatchRegularExpression('/<[^>]*\son[a-z]+\s*=/i', $source, $file->getPathname());
            $this->assertStringNotContainsString('javascript:', $source, $file->getPathname());
            preg_match_all('/<script\b([^>]*)>/i', $source, $tags);
            foreach ($tags[1] as $attributes) {
                $this->assertMatchesRegularExpression('/type="application\/(ld\+)?json"|nonce="\{\{ \$cspNonce/', $attributes, $file->getPathname());
            }
        }
    }

    public function test_https_is_forced_with_hsts_for_the_whole_site(): void
    {
        $htaccess = (string) file_get_contents(public_path('.htaccess'));
        $this->assertStringContainsString("RewriteCond %{HTTPS} !=on\n    RewriteRule ^ https://emet-analytics.com%{REQUEST_URI} [L,R=301]", $htaccess);
        $this->assertStringContainsString("RewriteCond %{HTTP_HOST} ^www\\. [NC]\n    RewriteRule ^ https://emet-analytics.com%{REQUEST_URI} [L,R=301]", $htaccess);
        $this->assertStringContainsString('Header always set Strict-Transport-Security "max-age=31536000"', $htaccess);
        $this->assertStringNotContainsString('preload', $htaccess);
    }
}
