<?php

namespace Tests\Feature;

use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-03')]
class EditeursTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_repertoire_public_affiche_les_editeurs_et_leurs_livres(): void
    {
        $editeur = Editeur::factory()->create([
            'nom' => 'Éditions du Test',
            'ville' => 'Lyon',
        ]);
        Livre::factory()->create([
            'titre' => 'Livre édité',
            'editeur_id' => $editeur->id,
        ]);

        $this->get(route('editeurs.index'))
            ->assertOk()
            ->assertSee('Éditions du Test')
            ->assertSee('1 ouvrage(s)')
            ->assertSee(route('editeurs.show', $editeur), false);

        $this->get(route('editeurs.show', $editeur))
            ->assertOk()
            ->assertSee('Livre édité')
            ->assertSee('Lyon');
    }

    public function test_la_navigation_ne_duplique_pas_la_rubrique_editeurs_pour_le_personnel(): void
    {
        $response = $this->actingAs($this->bibliothecaire())
            ->get(route('home'))
            ->assertOk();

        $this->assertSame(1, substr_count($response->getContent(), 'Éditeurs'));
    }

    public function test_le_personnel_peut_creer_et_modifier_un_editeur(): void
    {
        $bibliothecaire = $this->bibliothecaire();
        $this->actingAs($bibliothecaire)
            ->post(route('gestion.editeurs.store'), [
                'nom' => 'Maison Nouvelle',
                'ville' => 'Paris',
                'pays' => 'France',
                'site_web' => 'https://maison.example',
                'description' => 'Une maison indépendante.',
            ])
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHas('success');

        $editeur = Editeur::where('nom', 'Maison Nouvelle')->firstOrFail();
        $this->assertSame('Paris', $editeur->ville);

        $this->actingAs($bibliothecaire)
            ->put(route('gestion.editeurs.update', $editeur), [
                'nom' => 'Maison Nouvelle',
                'ville' => 'Marseille',
                'pays' => 'France',
                'site_web' => 'https://maison.example',
                'description' => 'Présentation mise à jour.',
            ])
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('editeurs', [
            'id' => $editeur->id,
            'ville' => 'Marseille',
            'description' => 'Présentation mise à jour.',
        ]);
    }

    public function test_le_personnel_ne_peut_pas_creer_un_editeur_invalide_ou_en_doublon(): void
    {
        Editeur::factory()->create(['nom' => 'Éditions Existantes']);

        $this->actingAs($this->bibliothecaire())
            ->from(route('gestion.editeurs.create'))
            ->post(route('gestion.editeurs.store'), [
                'nom' => 'Éditions Existantes',
                'site_web' => 'pas-une-url',
            ])
            ->assertRedirect(route('gestion.editeurs.create'))
            ->assertSessionHasErrors(['nom', 'site_web']);

        $this->assertDatabaseCount('editeurs', 1);
    }

    public function test_la_suppression_est_refusee_tant_que_des_livres_sont_associes(): void
    {
        $editeur = Editeur::factory()->create();
        Livre::factory()->create(['editeur_id' => $editeur->id]);

        $this->actingAs($this->bibliothecaire())
            ->delete(route('gestion.editeurs.destroy', $editeur))
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('editeurs', ['id' => $editeur->id]);
    }

    public function test_un_visiteur_ou_un_adherent_ne_peut_pas_gerer_les_editeurs(): void
    {
        $this->get(route('gestion.editeurs.index'))->assertRedirect(route('login'));

        $this->actingAs($this->adherent())
            ->get(route('gestion.editeurs.index'))
            ->assertForbidden();
    }
}
