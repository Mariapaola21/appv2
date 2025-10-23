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
        // Agregar claves foráneas a la tabla compras
        Schema::table('compras', function (Blueprint $table) {
            $table->foreign('id_persona')->references('id_persona')->on('persona')->onDelete('cascade');
            $table->foreign('id_evento')->references('id_eventos_programados')->on('eventos_disponibles')->onDelete('cascade');
            $table->foreign('id_estado')->references('id_estado')->on('estado')->onDelete('restrict');
        });

        // Agregar claves foráneas a la tabla compra_detalle
        Schema::table('compra_detalle', function (Blueprint $table) {
            $table->foreign('id_compra')->references('id')->on('compras')->onDelete('cascade');
            $table->foreign('id_persona')->references('id_persona')->on('persona')->onDelete('cascade');
            $table->foreign('id_evento')->references('id_eventos_programados')->on('eventos_disponibles')->onDelete('cascade');
            $table->foreign('id_localidad')->references('id_localidades_disponibles')->on('localidades_disponibles')->onDelete('cascade');
        });

        // Agregar clave foránea a la tabla persona
        Schema::table('persona', function (Blueprint $table) {
            $table->foreign('id_tipo_persona')->references('id_tipo_persona')->on('tipo_persona')->onDelete('restrict');
        });

        // Agregar clave foránea a la tabla eventos_disponibles
        Schema::table('eventos_disponibles', function (Blueprint $table) {
            $table->foreign('id_estado')->references('id_estado')->on('estado')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar claves foráneas de la tabla compras
        Schema::table('compras', function (Blueprint $table) {
            $table->dropForeign(['id_persona']);
            $table->dropForeign(['id_evento']);
            $table->dropForeign(['id_estado']);
        });

        // Eliminar claves foráneas de la tabla compra_detalle
        Schema::table('compra_detalle', function (Blueprint $table) {
            $table->dropForeign(['id_compra']);
            $table->dropForeign(['id_persona']);
            $table->dropForeign(['id_evento']);
            $table->dropForeign(['id_localidad']);
        });

        // Eliminar clave foránea de la tabla persona
        Schema::table('persona', function (Blueprint $table) {
            $table->dropForeign(['id_tipo_persona']);
        });

        // Eliminar clave foránea de la tabla eventos_disponibles
        Schema::table('eventos_disponibles', function (Blueprint $table) {
            $table->dropForeign(['id_estado']);
        });
    }
};