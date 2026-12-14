<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:create-initial-admin')]
#[Description('Crée le premier compte administrateur Émet, une seule fois.')]
class CreateInitialAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (User::query()->where('is_admin', true)->exists()) {
            $this->error('Un compte administrateur existe déjà.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nom de l’administrateur'));
        $email = mb_strtolower(trim((string) $this->ask('Adresse e-mail')));
        $password = (string) $this->secret('Mot de passe (12 caractères minimum)');
        $passwordConfirmation = (string) $this->secret('Confirmer le mot de passe');

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($password) < 12 || $password !== $passwordConfirmation) {
            $this->error('Nom, adresse ou mot de passe invalide; aucun compte n’a été créé.');

            return self::FAILURE;
        }

        $user = User::create(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->is_admin = true;
        $user->save();

        $this->info('Compte administrateur Émet créé.');

        return self::SUCCESS;
    }
}
