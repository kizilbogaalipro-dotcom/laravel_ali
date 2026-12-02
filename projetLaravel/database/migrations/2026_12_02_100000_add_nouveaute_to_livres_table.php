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
            $table->boolean('nouveaute')->default(false)->index();
        });

        $anneeLaPlusRecente = DB::table('livres')->whereNotNull('annee')->max('annee');

        if ($anneeLaPlusRecente !== null) {
            DB::table('livres')
                ->where('annee', $anneeLaPlusRecente)
                ->update(['nouveaute' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->dropIndex(['nouveaute']);
            $table->dropColumn('nouveaute');
        });
    }
};
