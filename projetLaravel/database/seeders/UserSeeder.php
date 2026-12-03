<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'admin' => ['Administrateur', 'admin@bibliotech.test'],
            'bibliothecaire' => ['Bibliothécaire', 'bibliothecaire@bibliotech.test'],
            'adherent' => ['Adhérent', 'adherent@bibliotech.test'],
        ] as $role => [$name, $email]) {
            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make(Str::random(48)),
                    'role' => $role,
                ],
            );
        }
    }
}
