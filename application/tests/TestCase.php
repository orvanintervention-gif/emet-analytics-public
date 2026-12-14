<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Transport\NullTransport;

abstract class TestCase extends BaseTestCase
{
    /**
     * Un transport « smtp » réel côté application, mais qui garde les messages en mémoire.
     * Sous Laravel 13, Mail::fake() ne renvoie plus de message envoyé : le code d'envoi le considérerait comme un échec.
     */
    protected function useInMemorySmtp(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.transport' => 'emet-memory']);
        Mail::extend('emet-memory', fn () => new NullTransport);
        Mail::purge('smtp');
        Mail::forgetMailers();
        $this->sentMessages = 0;
        Event::listen(MessageSent::class, function (): void {
            $this->sentMessages++;
        });
    }

    protected int $sentMessages = 0;

    protected function sentMessageCount(): int
    {
        return $this->sentMessages;
    }
}
