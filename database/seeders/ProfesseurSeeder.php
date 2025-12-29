<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Professeur;
use Illuminate\Support\Facades\Hash;

class ProfesseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Professeur::updateOrCreate(
            ['email' => 'professeur@example.com'],
            [
                'firstName' => 'Jean',
                'lastName' => 'Dupont',
                'password' => Hash::make('password123'),
            ]
        );

        Professeur::updateOrCreate(
            ['email' => 'marie.martin@example.com'],
            [
                'firstName' => 'Marie',
                'lastName' => 'Martin',
                'password' => Hash::make('password123'),
            ]
        );
    }
}

