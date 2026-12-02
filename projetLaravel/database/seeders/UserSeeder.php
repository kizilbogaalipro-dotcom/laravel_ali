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
            $user = User::firstOrNew(['email' => $email]);
            $user->name = ucfirst($name);
            $user->password = Hash::make('password');
            $user->forceFill(['role' => $role])->save();
        }
    }
}
