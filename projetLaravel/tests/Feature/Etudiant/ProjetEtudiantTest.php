<?php

namespace Tests\Feature\Etudiant;

use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjetEtudiantTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_nouveau_compte_est_un_adherent_par_defaut(): void
    {
        $this->assertSame('adherent', User::factory()->create()->fresh()->role);
    }

    public function test_le_resume_d_un_livre_est_affiche_comme_texte(): void
    {
        $livre = Livre::factory()->create([
            'resume' => '<script>alert("test")</script>',
        ]);

        $this->get(route('livres.show', $livre->id))
            ->assertOk()
            ->assertDontSee('<script>alert("test")</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }
}
