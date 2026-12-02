<?php

namespace Tests\Feature\Seance03;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-03')]
class GestionAuteursTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_gestion_affiche_les_auteurs_et_leurs_informations_principales(): void
    {
        $auteur = Auteur::factory()->create([
            'prenom' => 'Marguerite',
            'nom' => 'Yourcenar',
            'nationalite' => 'française',
        ]);
        Livre::factory()->count(2)->create(['auteur_id' => $auteur->id]);

        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.auteurs.index'))
            ->assertOk()
            ->assertSee('Marguerite Yourcenar')
            ->assertSee('française')
            ->assertSee('2')
            ->assertSee(route('gestion.auteurs.edit', $auteur), false);
    }

    public function test_les_formulaires_de_creation_et_de_modification_s_affichent(): void
    {
        $auteur = Auteur::factory()->create(['nom' => 'Duras']);
        $bibliothecaire = $this->bibliothecaire();

        $this->actingAs($bibliothecaire)
            ->get(route('gestion.auteurs.create'))
            ->assertOk()
            ->assertSee('name="nom"', false)
            ->assertSee('name="nationalite"', false)
            ->assertSee('name="date_naissance"', false)
            ->assertSee('name="photo"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="_token"', false);

        $this->actingAs($bibliothecaire)
            ->get(route('gestion.auteurs.edit', $auteur))
            ->assertOk()
            ->assertSee('Modifier '.$auteur->nom_complet)
            ->assertSee('value="Duras"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_un_bibliothecaire_peut_creer_un_auteur_valide(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->post(route('gestion.auteurs.store'), [
                'prenom' => 'Annie',
                'nom' => 'Ernaux',
                'nationalite' => 'française',
                'date_naissance' => '1940-09-01',
                'biographie' => 'Autrice française.',
            ])
            ->assertRedirect(route('gestion.auteurs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('auteurs', [
            'prenom' => 'Annie',
            'nom' => 'Ernaux',
            'nationalite' => 'française',
        ]);

        $this->assertSame(
            '1940-09-01',
            Auteur::where('nom', 'Ernaux')->firstOrFail()->date_naissance->format('Y-m-d')
        );
    }

    public function test_un_bibliothecaire_peut_ajouter_une_photo_a_un_auteur(): void
    {
        Storage::fake('public');

        $this->actingAs($this->bibliothecaire())
            ->post(route('gestion.auteurs.store'), [
                'prenom' => 'Annie',
                'nom' => 'Ernaux',
                'nationalite' => 'française',
                'photo' => UploadedFile::fake()->createWithContent(
                    'portrait.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
                ),
            ])
            ->assertRedirect(route('gestion.auteurs.index'));

        $auteur = Auteur::where('nom', 'Ernaux')->firstOrFail();
        $this->assertNotNull($auteur->photo);
        Storage::disk('public')->assertExists($auteur->photo);
    }

    public function test_la_creation_refuse_un_nom_ou_une_nationalite_manquants_et_une_date_future(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->from(route('gestion.auteurs.create'))
            ->post(route('gestion.auteurs.store'), [
                'nom' => '',
                'nationalite' => '',
                'date_naissance' => today()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('gestion.auteurs.create'))
            ->assertSessionHasErrors(['nom', 'nationalite', 'date_naissance']);

        $this->assertDatabaseCount('auteurs', 0);
    }

    public function test_un_bibliothecaire_peut_modifier_un_auteur(): void
    {
        $auteur = Auteur::factory()->create(['nom' => 'Austen']);

        $this->actingAs($this->bibliothecaire())
            ->put(route('gestion.auteurs.update', $auteur), [
                'prenom' => 'Jane',
                'nom' => 'Austen',
                'nationalite' => 'britannique',
                'date_naissance' => '1775-12-16',
                'biographie' => 'Autrice anglaise.',
            ])
            ->assertRedirect(route('gestion.auteurs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('auteurs', [
            'id' => $auteur->id,
            'nationalite' => 'britannique',
            'biographie' => 'Autrice anglaise.',
        ]);
    }

    public function test_la_fiche_publique_affiche_la_photo_de_l_auteur(): void
    {
        $auteur = Auteur::factory()->create(['photo' => 'auteurs/portrait.jpg']);

        $this->get(route('auteurs.show', $auteur))
            ->assertOk()
            ->assertSee(asset('storage/auteurs/portrait.jpg'), false)
            ->assertSee('Portrait de '.$auteur->nom_complet, false);
    }

    public function test_la_gestion_des_auteurs_est_reservee_au_personnel(): void
    {
        $this->get(route('gestion.auteurs.index'))->assertRedirect(route('login'));

        $this->actingAs($this->adherent())
            ->get(route('gestion.auteurs.index'))
            ->assertForbidden();
    }
}
