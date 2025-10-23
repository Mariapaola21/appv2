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
        Schema::create('localidades_disponibles', function (Blueprint $table) {
            $table->id('id_localidades_disponibles');
            $table->string('tipo_localidad', 100);
            $table->integer('cantidad_boletas');
            $table->decimal('valor_boletas', 10, 2);
            $table->timestamps();
            
            // Índices
            $table->index('tipo_localidad');
            $table->index('cantidad_boletas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('localidades_disponibles');
    }
};