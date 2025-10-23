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
        // Crear tabla compra_detalle con la estructura correcta
        Schema::create('compra_detalle', function (Blueprint $table) {
            $table->id('id_boletas');
            $table->unsignedBigInteger('id_compra');
            $table->unsignedBigInteger('id_persona');
            $table->unsignedBigInteger('id_evento');
            $table->unsignedBigInteger('id_localidad');
            $table->integer('cantidad_boletas');
            $table->decimal('valor', 10, 2);
            $table->timestamps();
            
            // Índices
            $table->index('id_compra');
            $table->index('id_persona');
            $table->index('id_evento');
            $table->index('id_localidad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compra_detalle');
    }
};