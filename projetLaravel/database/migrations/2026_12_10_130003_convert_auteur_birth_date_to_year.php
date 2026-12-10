<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('auteurs', 'annee_naissance')
            || Schema::getColumnType('auteurs', 'annee_naissance') === 'integer') {
            return;
        }

        Schema::table('auteurs', function (Blueprint $table) {
            $table->integer('annee_naissance_int')->nullable();
        });

        DB::table('auteurs')
            ->select(['id', 'annee_naissance'])
            ->orderBy('id')
            ->chunkById(500, function ($auteurs): void {
                foreach ($auteurs as $auteur) {
                    $date = $auteur->annee_naissance;
                    $annee = $date !== null && preg_match('/^\d{4}/', $date)
                        ? (int) substr($date, 0, 4)
                        : null;

                    DB::table('auteurs')
                        ->where('id', $auteur->id)
                        ->update(['annee_naissance_int' => $annee]);
                }
            });

        Schema::table('auteurs', function (Blueprint $table) {
            $table->dropColumn('annee_naissance');
            $table->renameColumn('annee_naissance_int', 'annee_naissance');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('auteurs', 'annee_naissance')
            || Schema::getColumnType('auteurs', 'annee_naissance') !== 'integer') {
            return;
        }

        Schema::table('auteurs', function (Blueprint $table) {
            $table->date('annee_naissance_date')->nullable();
        });

        DB::table('auteurs')
            ->select(['id', 'annee_naissance'])
            ->orderBy('id')
            ->chunkById(500, function ($auteurs): void {
                foreach ($auteurs as $auteur) {
                    DB::table('auteurs')
                        ->where('id', $auteur->id)
                        ->update([
                            'annee_naissance_date' => $auteur->annee_naissance === null
                                ? null
                                : $auteur->annee_naissance.'-01-01',
                        ]);
                }
            });

        Schema::table('auteurs', function (Blueprint $table) {
            $table->dropColumn('annee_naissance');
            $table->renameColumn('annee_naissance_date', 'annee_naissance');
        });
    }
};
