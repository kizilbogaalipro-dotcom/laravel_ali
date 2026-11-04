<?php

namespace Database\Seeders;

use App\Models\Auteur;
use Illuminate\Database\Seeder;

class AuteurSeeder extends Seeder
{
    public function run(): void
    {
        $auteurs = [
            ['Victor', 'Hugo'],
            ['Émile', 'Zola'],
            ['Albert', 'Camus'],
            ['Frank', 'Herbert'],
            ['Isaac', 'Asimov'],
            ['George', 'Orwell'],
            ['J.R.R.', 'Tolkien'],
            ['Agatha', 'Christie'],
            ['Georges', 'Simenon'],
            ['Walter', 'Isaacson'],
            ['Ève', 'Curie'],
            ['Pierre', 'Martin'],
            ['Jean', 'Dupont'],
            ['Marie', 'Dubois'],
            ['Robert C.', 'Martin'],
            ['Antoine de', 'Saint-Exupéry'],
            ['J.K.', 'Rowling'],
        ];

        foreach ($auteurs as [$prenom, $nom]) {
            Auteur::firstOrCreate([
                'prenom' => $prenom,
                'nom' => $nom,
            ]);
        }
    }
}
