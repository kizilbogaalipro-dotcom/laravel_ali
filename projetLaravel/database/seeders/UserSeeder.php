<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['admin', 'admin@bibliotech.test', 'admin'],
            ['bibliothecaire', 'bibliothecaire@bibliotech.test', 'bibliothecaire'],
            ['adherent', 'adherent@bibliotech.test', 'adherent'],
        ];

        foreach ($users as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => ucfirst($name),
                    'role' => $role,
                    'password' => Hash::make('motdepasse-solide'),
                ]
            );
        }
    }
}
