<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('artistas', function (Blueprint $table) {
            $table->id('id_artistas');
            $table->string('nombre', 100);
            $table->string('genero_musical', 100);
            $table->string('ciudad', 100);
            $table->timestamps();
            
            // Índices
            $table->index('genero_musical');
            $table->index('ciudad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artistas');
    }
};