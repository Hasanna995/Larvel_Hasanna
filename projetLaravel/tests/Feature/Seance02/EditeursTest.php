<?php

namespace Tests\Feature\Seance02;

use App\Models\Auteur;
use App\Models\Editeur;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EditeursTest extends TestCase
{
    use RefreshDatabase;

    public function test_editeurs_ont_les_champs_et_relations_attendus(): void
    {
        $this->assertTrue(Schema::hasColumns('editeurs', ['id', 'nom', 'ville', 'created_at']));
        $this->assertTrue(Schema::hasColumn('livres', 'editeur_id'));

        $editeur = Editeur::create(['nom' => 'Gallimard', 'ville' => 'Paris']);
        $livre = Livre::factory()->create(['editeur_id' => $editeur->id]);

        $this->assertSame($editeur->id, $livre->editeur->id);
        $this->assertSame($livre->id, $editeur->livres->sole()->id);
    }

    public function test_la_suppression_d_un_editeur_detache_ses_livres(): void
    {
        $editeur = Editeur::create(['nom' => 'Gallimard']);
        $livre = Livre::factory()->create(['editeur_id' => $editeur->id]);

        $editeur->delete();

        $this->assertNull($livre->fresh()->editeur_id);
    }

    public function test_l_accueil_affiche_auteur_et_editeur_associes_au_livre(): void
    {
        $auteur = Auteur::factory()->create(['prenom' => 'Albert', 'nom' => 'Camus']);
        $editeur = Editeur::create(['nom' => 'Gallimard']);
        Livre::factory()->create([
            'titre' => 'L’Étranger',
            'auteur_id' => $auteur->id,
            'editeur_id' => $editeur->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Albert Camus')
            ->assertSee('Éditeur : Gallimard');
    }

    public function test_le_referentiel_editeurs_est_protege_et_permet_les_operations_crud(): void
    {
        $this->get(route('admin.editeurs.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->post(route('admin.editeurs.store'), [
                'nom' => 'Gallimard',
                'ville' => 'Paris',
            ])
            ->assertRedirect(route('admin.editeurs.index'))
            ->assertSessionHasNoErrors();

        $editeur = Editeur::firstOrFail();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.editeurs.index'))
            ->assertOk()
            ->assertSee('Gallimard')
            ->assertSee('Paris');

        $this->put(route('admin.editeurs.update', $editeur), [
            'nom' => 'Éditions Gallimard',
            'ville' => 'Paris',
        ])->assertRedirect(route('admin.editeurs.index'));

        $this->assertDatabaseHas('editeurs', ['id' => $editeur->id, 'nom' => 'Éditions Gallimard']);

        $this->delete(route('admin.editeurs.destroy', $editeur))
            ->assertRedirect(route('admin.editeurs.index'));

        $this->assertDatabaseMissing('editeurs', ['id' => $editeur->id]);
    }

    public function test_le_referentiel_auteurs_permet_de_gerer_les_champs_de_la_fiche(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.auteurs.store'), [
                'nom' => 'Hugo',
                'prenom' => 'Victor',
                'annee_naissance' => 1802,
                'nationalite' => 'française',
                'biographie' => 'Écrivain français.',
            ])
            ->assertRedirect(route('admin.auteurs.index'))
            ->assertSessionHasNoErrors();

        $auteur = Auteur::firstOrFail();

        $this->get(route('admin.auteurs.index'))
            ->assertOk()
            ->assertSee('Victor')
            ->assertSee('1802');

        $this->put(route('admin.auteurs.update', $auteur), [
            'nom' => 'Hugo',
            'prenom' => 'Victor-Marie',
            'annee_naissance' => 1802,
            'nationalite' => 'française',
            'biographie' => 'Écrivain français.',
        ])->assertRedirect(route('admin.auteurs.index'));

        $this->assertDatabaseHas('auteurs', ['id' => $auteur->id, 'prenom' => 'Victor-Marie']);

        $this->delete(route('admin.auteurs.destroy', $auteur))
            ->assertRedirect(route('admin.auteurs.index'));

        $this->assertDatabaseMissing('auteurs', ['id' => $auteur->id]);
    }

    public function test_la_migration_convertit_les_dates_existantes_en_annees(): void
    {
        Schema::table('auteurs', function ($table): void {
            $table->dropColumn('annee_naissance');
            $table->date('annee_naissance')->nullable();
        });

        DB::table('auteurs')->insert([
            'nom' => 'Hugo',
            'annee_naissance' => '1802-02-26',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('auteurs')->insert([
            'nom' => 'Auteur inconnu',
            'annee_naissance' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_10_130003_convert_auteur_birth_date_to_year.php');
        $migration->up();

        $this->assertSame('integer', Schema::getColumnType('auteurs', 'annee_naissance'));
        $this->assertDatabaseHas('auteurs', ['nom' => 'Hugo', 'annee_naissance' => 1802]);
        $this->assertDatabaseHas('auteurs', ['nom' => 'Auteur inconnu', 'annee_naissance' => null]);

        $migration->down();

        $this->assertSame('date', Schema::getColumnType('auteurs', 'annee_naissance'));
        $this->assertDatabaseHas('auteurs', ['nom' => 'Hugo', 'annee_naissance' => '1802-01-01']);
    }
}
