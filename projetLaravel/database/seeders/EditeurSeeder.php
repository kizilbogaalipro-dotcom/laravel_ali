<?php

namespace Database\Seeders;

use App\Models\Editeur;
use Illuminate\Database\Seeder;

class EditeurSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Éditions du Rivage', 'Paris'],
            ['Éditions Galaxie', 'Lyon'],
            ['Atelier du Livre', 'Toulouse'],
            ['Maison des Pages', 'Bordeaux'],
        ] as [$nom, $ville]) {
            Editeur::firstOrCreate(
                ['nom' => $nom],
                ['ville' => $ville, 'pays' => 'France']
            );
        }
    }
}
