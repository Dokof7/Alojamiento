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
        Schema::create('inventario_roperia', function (Blueprint $table) {
            $table->id('id_inventario');
            $table->foreignId('id_articulo')->constrained('articulos_roperia', 'id_articulo')->onDelete('cascade');
            $table->foreignId('id_alojamiento')->constrained('alojamientos', 'id_alojamiento')->onDelete('cascade');
            $table->integer('cantidad_total')->default(0);
            $table->integer('cantidad_disponible')->default(0);
            $table->integer('cantidad_en_uso')->default(0);
            $table->integer('cantidad_lavanderia')->default(0);
            $table->integer('cantidad_danada')->default(0);
            $table->date('fecha_ultima_actualizacion')->nullable();
            $table->timestamps();

            // Unique constraint: one inventory per article per accommodation
            $table->unique(['id_articulo', 'id_alojamiento']);

            // Indexes
            $table->index('id_alojamiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_roperia');
    }
};
