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
        Schema::create('persona', function (Blueprint $table) {
            $table->id('id_persona');
            $table->string('nombre', 100);
            $table->string('correo', 100);
            $table->string('documento', 20);
            $table->string('contraseña', 255);
            $table->unsignedBigInteger('id_tipo_persona');
            $table->timestamps();
            
            // Índices y restricciones únicas
            $table->unique('correo', 'unique_correo');
            $table->unique('documento', 'unique_documento');
            $table->index('id_tipo_persona');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persona');
    }
};