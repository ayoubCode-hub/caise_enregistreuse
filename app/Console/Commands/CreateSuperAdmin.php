<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateSuperAdmin extends Command
{
    protected $signature = 'super-admin:create {name} {email}';

    protected $description = 'Create a global super-admin account with a temporary password';

    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));

        if (User::where('email', $email)->exists()) {
            $this->error("Un compte avec l'adresse {$email} existe déjà.");

            return self::FAILURE;
        }

        $password = Str::random(40);

        $user = User::create([
            'name' => $this->argument('name'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'organization_id' => null,
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $this->info('Compte super-admin créé.');
        $this->line('E-mail : '.$user->email);
        $this->line('Mot de passe temporaire : '.$password);
        $this->warn('Conservez ce mot de passe en lieu sûr. Il devra être changé à la première connexion.');

        return self::SUCCESS;
    }
}
