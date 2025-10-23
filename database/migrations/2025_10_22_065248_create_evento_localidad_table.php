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
        Schema::create('evento_localidad', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_evento');
            $table->unsignedBigInteger('id_localidad');
            $table->integer('cantidad_disponible');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_evento')->references('id_eventos_programados')->on('eventos_disponibles');
            $table->foreign('id_localidad')->references('id_localidades_disponibles')->on('localidades_disponibles');
            
            // Unique constraint to prevent duplicate relationships
            $table->unique(['id_evento', 'id_localidad'], 'unique_evento_localidad');
            
            // Indexes
            $table->index('id_evento');
            $table->index('id_localidad');
            $table->index('cantidad_disponible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evento_localidad');
    }
};
