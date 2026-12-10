<?php

namespace Tests\Feature\Admin;

use App\Models\Categorie;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LivreCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_espace_admin_est_reserve_aux_utilisateurs_connectes(): void
    {
        $this->get(route('admin.livres.index'))
            ->assertRedirect(route('login'));
    }

    public function test_le_tableau_affiche_le_message_de_succes(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['success' => 'Livre ajouté avec succès.'])
            ->get(route('admin.livres.index'))
            ->assertOk()
            ->assertSee('Livre ajouté avec succès.');
    }

    public function test_un_livre_est_cree_avec_sa_couverture_validee_et_stockee(): void
    {
        Storage::fake('public');
        $categorie = Categorie::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.livres.store'), [
                'titre' => 'Le Petit Prince',
                'prix' => '12.50',
                'categorie_id' => $categorie->id,
                'couverture' => UploadedFile::fake()->create('couverture.jpg', 10, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.livres.index'))
            ->assertSessionHasNoErrors();

        $livre = Livre::firstOrFail();
        $this->assertSame('12.50', $livre->prix);
        $this->assertStringStartsWith('couvertures/', $livre->couverture);
        Storage::disk('public')->assertExists($livre->couverture);
    }

    public function test_la_modification_remplace_l_image_et_les_champs_invalides_sont_refuses(): void
    {
        Storage::fake('public');
        $categorie = Categorie::factory()->create();
        $ancienneCouverture = UploadedFile::fake()->create('ancienne.jpg', 10, 'image/jpeg')
            ->store('couvertures', 'public');
        $livre = Livre::factory()->create(['couverture' => $ancienneCouverture]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.livres.update', $livre), [
                'titre' => 'Titre modifié',
                'prix' => '15.00',
                'categorie_id' => $categorie->id,
                'couverture' => UploadedFile::fake()->create('nouvelle.png', 10, 'image/png'),
            ])
            ->assertRedirect(route('admin.livres.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Titre modifié', $livre->fresh()->titre);
        Storage::disk('public')->assertMissing($ancienneCouverture);
        Storage::disk('public')->assertExists($livre->fresh()->couverture);

        $this->from(route('admin.livres.create'))
            ->post(route('admin.livres.store'), [
                'titre' => 'Livre invalide',
                'prix' => 'non-numérique',
                'categorie_id' => 999999,
            ])
            ->assertRedirect(route('admin.livres.create'))
            ->assertSessionHasErrors(['prix', 'categorie_id']);
    }
}
