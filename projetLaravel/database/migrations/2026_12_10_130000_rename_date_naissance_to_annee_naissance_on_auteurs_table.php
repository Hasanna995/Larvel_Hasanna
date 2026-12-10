<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('auteurs', 'date_naissance') && ! Schema::hasColumn('auteurs', 'annee_naissance')) {
            Schema::table('auteurs', function (Blueprint $table) {
                $table->renameColumn('date_naissance', 'annee_naissance');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('auteurs', 'annee_naissance') && ! Schema::hasColumn('auteurs', 'date_naissance')) {
            Schema::table('auteurs', function (Blueprint $table) {
                $table->renameColumn('annee_naissance', 'date_naissance');
            });
        }
    }
};
