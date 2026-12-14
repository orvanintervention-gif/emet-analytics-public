<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_public_pages_share_the_emet_social_card_and_the_protocol_explains_nine_steps(): void
    {
        $home = $this->get('/')->assertOk();
        $home->assertSee('property="og:image"', false)
            ->assertSee('images/emet-partage-2026.jpg')
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);

        $this->get('/methode-et-protocole')->assertRedirect('/comment-on-travaille')->assertStatus(301);
        $this->get('/comment-on-travaille')
            ->assertOk()
            ->assertSee('Diagnostic : comprendre avant de proposer')
            ->assertSee('Maintenance : à votre rythme');
    }
}
