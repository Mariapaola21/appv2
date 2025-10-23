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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_persona');
            $table->unsignedBigInteger('id_evento');
            $table->timestamp('fecha_compra');
            $table->decimal('total', 10, 2);
            $table->unsignedBigInteger('id_estado');
            $table->unsignedBigInteger('id_metodo_pago')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index('id_persona');
            $table->index('id_evento');
            $table->index('id_estado');
            $table->index('id_metodo_pago');
            $table->index('fecha_compra');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
