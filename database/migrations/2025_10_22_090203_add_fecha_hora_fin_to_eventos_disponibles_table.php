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
        Schema::table('eventos_disponibles', function (Blueprint $table) {
            $table->date('fecha_fin')->nullable()->after('fecha');
            $table->time('hora_fin')->nullable()->after('horario');
            
            // Índices para los nuevos campos
            $table->index('fecha_fin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eventos_disponibles', function (Blueprint $table) {
            $table->dropIndex(['fecha_fin']);
            $table->dropColumn(['fecha_fin', 'hora_fin']);
        });
    }
};