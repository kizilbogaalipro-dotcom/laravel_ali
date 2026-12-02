<?php

namespace Tests\Feature\Etudiant;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExemplesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_adherent_peut_emprunter_un_livre_disponible_depuis_sa_fiche(): void
    {
        $livre = Livre::factory()->create();

        $this->actingAs($this->adherent())
            ->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee('action="'.route('livres.emprunter', $livre).'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('>Emprunter</button>', false);
    }

    public function test_un_visiteur_est_invite_a_se_connecter_pour_emprunter(): void
    {
        $livre = Livre::factory()->create();

        $this->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee('Connectez-vous pour emprunter')
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee(route('livres.emprunter', $livre));
    }

    public function test_un_livre_indisponible_ne_propose_pas_de_lien_d_emprunt(): void
    {
        $livre = Livre::factory()->indisponible()->create();

        $this->actingAs($this->adherent())
            ->get(route('livres.show', $livre))
            ->assertOk()
            ->assertSee('Emprunté')
            ->assertDontSee('Emprunter')
            ->assertDontSee(route('livres.emprunter', $livre));
    }
}
