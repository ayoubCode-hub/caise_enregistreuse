<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserRoleAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! in_array(app()->environment(), ['local', 'testing'], true)) {
            throw new RuntimeException('Demo role accounts can only be seeded in local or testing environments.');
        }

        $accounts = [
            [
                'email' => 'caissier@caisse.com',
                'name' => 'Caissier',
                'password_env' => 'DEMO_CASHIER_PASSWORD',
                'role' => 'caissier',
            ],
            [
                'email' => 'gerant@caisse.com',
                'name' => 'Gérant',
                'password_env' => 'DEMO_MANAGER_PASSWORD',
                'role' => 'gerant',
            ],
            [
                'email' => 'administrateur@caisse.com',
                'name' => 'Administrateur',
                'password_env' => 'DEMO_ORG_ADMIN_PASSWORD',
                'role' => 'administrateur',
            ],
            [
                'email' => 'admin@caisse.com',
                'name' => 'Admin',
                'password_env' => 'DEMO_ADMIN_PASSWORD',
                'role' => 'administrateur',
            ],
        ];

        $configuredPasswords = [];
        foreach ($accounts as &$data) {
            $password = getenv($data['password_env']);
            if ($password === false) {
                $password = env($data['password_env']);
            }

            if (! is_string($password) || strlen($password) < 16) {
                throw new RuntimeException("{$data['password_env']} must be set to a password of at least 16 characters.");
            }

            if (in_array($password, $configuredPasswords, true)) {
                throw new RuntimeException('Each demo role account must use a distinct password.');
            }

            $data['password'] = $password;
            $configuredPasswords[] = $password;
        }
        unset($data);

        $organization = Organization::first();
        if (! $organization) {
            $organization = Organization::create([
                'name' => 'Magasin Principal',
                'slug' => 'magasin-principal',
                'email' => 'contact@caisse.com',
                'phone' => '+212 600 000 000',
                'address' => '123 Boulevard Principal',
                'city' => 'Casablanca',
                'country' => 'Maroc',
                'plan' => 'enterprise',
                'status' => 'active',
                'max_users' => 100,
                'max_terminals' => 10,
                'current_users' => 3,
                'current_terminals' => 1,
                'is_super_admin' => false,
            ]);
        }

        foreach ($accounts as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role' => $data['role'],
                    'organization_id' => $organization->id,
                    'is_active' => true,
                    'must_change_password' => true,
                ]
            );
        }

        $organization->current_users = User::where('organization_id', $organization->id)->count();
        $organization->save();
    }
}
