<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Limites d'essais ajoutées lors de l'audit de publication :
 * - la connexion à la gestion est aussi limitée par adresse IP seule (changer d'adresse e-mail à chaque essai ne suffit plus) ;
 * - les formulaires publics limitent les envois vers une même adresse e-mail, même depuis des adresses IP différentes.
 */
class RateLimitHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_limited_per_ip_even_when_the_email_changes(): void
    {
        foreach (range(1, 10) as $attempt) {
            $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
                ->post(route('admin.login.store'), ['email' => "essai{$attempt}@example.test", 'password' => 'mauvais-mot-de-passe'])
                ->assertStatus(302);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post(route('admin.login.store'), ['email' => 'encore@example.test', 'password' => 'mauvais-mot-de-passe'])
            ->assertStatus(429);

        // Une autre adresse IP n'est pas touchée.
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.11'])
            ->post(route('admin.login.store'), ['email' => 'encore@example.test', 'password' => 'mauvais-mot-de-passe'])
            ->assertStatus(302);
    }

    public function test_public_forms_limit_messages_to_the_same_email_across_ips(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->withServerVariables(['REMOTE_ADDR' => "198.51.100.{$attempt}"])
                ->post(route('requests.store', ['type' => 'project']), ['email' => 'Cible@Example.test'])
                ->assertStatus(302);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.99'])
            ->post(route('requests.store', ['type' => 'project']), ['email' => 'cible@example.test'])
            ->assertStatus(429);

        // Une autre adresse e-mail depuis une nouvelle IP reste acceptée par la limite.
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.100'])
            ->post(route('requests.store', ['type' => 'project']), ['email' => 'autre@example.test'])
            ->assertStatus(302);
    }
}
