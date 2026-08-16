<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de votre compte Administrateur
        User::create([
            'name' => 'Administrateur',
            'username' => 'AdminTankpe',
            'email' => 'admin@gt-tankpe.local',
            'role' => 'admin',
            'montant_hebdo_ref' => 0,
            'objectif_annuel' => 0,
            'password' => Hash::make('admin123'), // Mot de passe admin temporaire
        ]);
    }
}