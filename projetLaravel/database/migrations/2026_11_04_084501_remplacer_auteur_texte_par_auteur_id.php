<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('auteur_id')->nullable()->after('titre')
                ->constrained('auteurs')->nullOnDelete();
        });

        $noms = DB::table('livres')
            ->whereNotNull('auteur')
            ->distinct()
            ->pluck('auteur');

        foreach ($noms as $nomComplet) {
            $morceaux = preg_split('/\s+/', trim($nomComplet));
            $nom = array_pop($morceaux);
            $prenom = implode(' ', $morceaux) ?: null;

            $auteurId = DB::table('auteurs')->insertGetId([
                'nom' => $nom,
                'prenom' => $prenom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('livres')
                ->where('auteur', $nomComplet)
                ->update(['auteur_id' => $auteurId]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropIndex(['titre', 'auteur']);
            $table->index('titre');
            $table->dropColumn('auteur');
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('auteur')->nullable()->after('titre');
        });

        $livres = DB::table('livres')
            ->leftJoin('auteurs', 'livres.auteur_id', '=', 'auteurs.id')
            ->select('livres.id', 'auteurs.prenom', 'auteurs.nom')
            ->get();

        foreach ($livres as $livre) {
            $nomComplet = trim(($livre->prenom ?? '').' '.($livre->nom ?? ''));
            DB::table('livres')
                ->where('id', $livre->id)
                ->update(['auteur' => $nomComplet]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('auteur_id');
            $table->dropIndex(['titre']);
            $table->string('auteur')->nullable(false)->change();
            $table->index(['titre', 'auteur']);
        });
    }
};
