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
        Schema::create('asignacion_roperia', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->foreignId('id_cuarto')->constrained('cuartos', 'id_cuarto')->onDelete('cascade');
            $table->foreignId('id_articulo')->constrained('articulos_roperia', 'id_articulo')->onDelete('restrict');
            $table->integer('cantidad_asignada');
            $table->date('fecha_asignacion');
            $table->date('fecha_retiro')->nullable();
            $table->enum('estado_articulos', ['bueno', 'regular', 'malo'])->default('bueno');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('id_cuarto');
            $table->index('fecha_asignacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_roperia');
    }
};
