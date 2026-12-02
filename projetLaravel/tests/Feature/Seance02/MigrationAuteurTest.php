<?php

namespace Tests\Feature\Seance02;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-02')]
class MigrationAuteurTest extends TestCase
{
    public function test_la_migration_relie_les_auteurs_existants_et_s_inverse_sans_perdre_les_noms(): void
    {
        $connexionParDefaut = config('database.default');
        $connexionTest = 'migration_auteur_test';
        config([
            "database.connections.$connexionTest" => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge($connexionTest);
        DB::setDefaultConnection($connexionTest);

        try {
            Schema::create('auteurs', function (Blueprint $table): void {
                $table->id();
                $table->string('nom');
                $table->string('prenom')->nullable();
                $table->string('nationalite')->nullable();
                $table->date('date_naissance')->nullable();
                $table->text('biographie')->nullable();
                $table->timestamps();
            });
            Schema::create('livres', function (Blueprint $table): void {
                $table->id();
                $table->string('titre');
                $table->string('auteur');
                $table->timestamps();
                $table->index(['titre', 'auteur']);
            });
            DB::table('livres')->insert([
                ['titre' => 'Les Misérables', 'auteur' => 'Victor Hugo'],
                ['titre' => 'Notre-Dame de Paris', 'auteur' => 'Victor Hugo'],
                ['titre' => 'Germinal', 'auteur' => 'Émile Zola'],
            ]);

            $migration = require base_path('database/migrations/2025_09_26_113445_add_auteur_id_to_livres_table.php');
            $migration->up();

            $livres = DB::table('livres')->orderBy('id')->get();
            $this->assertSame($livres[0]->auteur_id, $livres[1]->auteur_id);
            $this->assertNotSame($livres[0]->auteur_id, $livres[2]->auteur_id);
            $this->assertSame(2, DB::table('auteurs')->count());
            $this->assertFalse(Schema::hasColumn('livres', 'auteur'));

            $migration->down();

            $livres = DB::table('livres')->orderBy('id')->get();
            $this->assertSame('Victor Hugo', $livres[0]->auteur);
            $this->assertSame('Victor Hugo', $livres[1]->auteur);
            $this->assertSame('Émile Zola', $livres[2]->auteur);
            $this->assertFalse(Schema::hasColumn('livres', 'auteur_id'));
        } finally {
            DB::setDefaultConnection($connexionParDefaut);
            DB::purge($connexionTest);
        }
    }
}
