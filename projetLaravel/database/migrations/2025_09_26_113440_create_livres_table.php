<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crée la table des livres.
     */
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('auteur'); // Nom de l'auteur
            $table->text('resume')->nullable(); // Le résumé (peut être vide)
            $table->decimal('prix', 5, 2); // Prix (ex: 19.99)
            $table->integer('annee_publication')->nullable();
            $table->string('categorie'); // AJOUTÉ POUR LA FICHE 1
            $table->string('couverture')->nullable(); // Pour le nom de l'image
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
