<?php

namespace Tests\Feature\Etudiant;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExemplesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_livre_peut_etre_cree_avec_un_titre(): void
    {
        $livre = Livre::factory()->create(['titre' => 'Test étudiant']);

        $this->assertDatabaseHas('livres', ['titre' => 'Test étudiant']);
        $this->assertSame('Test étudiant', $livre->titre);
    }

    public function test_un_livre_peut_etre_affiche_sur_la_fiche(): void
    {
        $livre = Livre::factory()->create(['titre' => 'Fiche de test']);

        $this->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee('Fiche de test');
    }
}
