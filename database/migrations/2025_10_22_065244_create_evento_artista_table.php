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
        Schema::create('evento_artista', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_evento');
            $table->unsignedBigInteger('id_artista');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_evento')->references('id_eventos_programados')->on('eventos_disponibles');
            $table->foreign('id_artista')->references('id_artistas')->on('artistas');
            
            // Unique constraint to prevent duplicate relationships
            $table->unique(['id_evento', 'id_artista'], 'unique_evento_artista');
            
            // Indexes
            $table->index('id_evento');
            $table->index('id_artista');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evento_artista');
    }
};
