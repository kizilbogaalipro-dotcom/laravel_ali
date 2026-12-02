<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editeurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('ville', 150)->nullable();
            $table->string('pays', 100)->nullable();
            $table->string('site_web')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('editeurs');
    }
};
