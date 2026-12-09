<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTestMail extends Command
{
    protected $signature = 'mail:test {email : Adresse email destinataire}';

    protected $description = 'Envoyer un email de test pour vérifier la configuration SMTP';

    public function handle(): int
    {
        $email = $this->argument('email');

        try {
            Mail::raw(
                'Ceci est un email de test envoyé depuis '.config('app.name').' '.
                '(mailer: '.config('mail.default').', host: '.(config('mail.mailers.smtp.host') ?: 'n/a').').',
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('[Test] '.config('app.name').' — configuration email');
                }
            );
        } catch (Throwable $e) {
            $this->error('Échec de l\'envoi : '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Email de test envoyé à {$email} via le mailer « ".config('mail.default').' ».');
        $this->line('Astuce : avec MAIL_MAILER=log, le contenu se trouve dans storage/logs/laravel.log.');

        return self::SUCCESS;
    }
}
