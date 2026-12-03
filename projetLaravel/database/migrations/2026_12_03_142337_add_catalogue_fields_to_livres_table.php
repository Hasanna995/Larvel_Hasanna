<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->integer('annee')->nullable();
            $table->unsignedInteger('nb_pages')->nullable();
            $table->string('isbn')->nullable()->unique();
            $table->boolean('disponible')->default(true);
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->decimal('prix', 5, 2)->nullable()->change();
            $table->string('categorie')->nullable()->change();
        });

        DB::table('livres')
            ->whereNull('annee')
            ->whereNotNull('annee_publication')
            ->update(['annee' => DB::raw('annee_publication')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropUnique(['isbn']);
            $table->dropColumn(['annee', 'nb_pages', 'isbn', 'disponible']);
        });
    }
};
