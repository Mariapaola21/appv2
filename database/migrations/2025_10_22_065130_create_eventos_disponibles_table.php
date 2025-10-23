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
        Schema::create('eventos_disponibles', function (Blueprint $table) {
            $table->id('id_eventos_programados');
            $table->string('nombre', 100);
            $table->string('descripcion', 100);
            $table->date('fecha');
            $table->time('horario');
            $table->string('lugar', 100);
            $table->string('municipio', 100);
            $table->string('departamento', 100);
            $table->unsignedBigInteger('id_estado');
            $table->timestamps();
            
            // Índices
            $table->index('fecha');
            $table->index('municipio');
            $table->index('departamento');
            $table->index('id_estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_disponibles');
    }
};