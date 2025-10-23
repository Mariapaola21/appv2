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
        Schema::create('metodo_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->comment('Nombre del método de pago (Efectivo, Tarjeta, Transferencia, etc.)');
            $table->text('descripcion')->nullable()->comment('Descripción del método de pago');
            $table->boolean('activo')->default(true)->comment('Indica si el método de pago está activo');
            $table->timestamps();
            
            // Índices
            $table->index('activo');
            $table->index('nombre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metodo_pago');
    }
};