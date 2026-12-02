<?php

namespace Tests\Feature\Seance01;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-01')]
class NouveautesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_page_nouveautes_affiche_uniquement_les_livres_signales_et_les_classe_par_annee(): void
    {
        Livre::factory()->create(['titre' => 'Un classique', 'annee' => 1990, 'nouveaute' => true]);
        $recent = Livre::factory()->create([
            'titre' => 'Une sortie récente',
            'annee' => 2025,
            'nouveaute' => true,
            'couverture' => 'couvertures/sortie-recente.jpg',
        ]);
        Livre::factory()->create(['titre' => 'Non signalé', 'annee' => 2026]);

        $this->get(route('nouveautes.index'))
            ->assertOk()
            ->assertSeeInOrder(['Une sortie récente', '2025', 'Un classique', '1990'])
            ->assertSee('storage/couvertures/sortie-recente.jpg', false)
            ->assertSee($recent->auteur->nom_complet)
            ->assertDontSee('Non signalé');
    }

    public function test_l_accueil_met_en_avant_le_livre_le_plus_recent_et_lien_vers_la_page(): void
    {
        Livre::factory()->create(['titre' => 'Un ancien ouvrage', 'annee' => 1990, 'nouveaute' => true]);
        Livre::factory()->indisponible()->create([
            'titre' => 'Une nouveauté',
            'annee' => 2025,
            'nouveaute' => true,
        ]);
        Livre::factory()->create(['titre' => 'Non signalé, plus récent', 'annee' => 2026]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Une nouveauté', 'Un ancien ouvrage'])
            ->assertDontSee('Non signalé, plus récent')
            ->assertSee(route('nouveautes.index'), false);
    }

    public function test_le_seed_marque_le_livre_de_publication_la_plus_recente(): void
    {
        $this->seed();

        $this->assertDatabaseHas('livres', [
            'titre' => 'Histoire de France',
            'nouveaute' => true,
        ]);
    }
}
