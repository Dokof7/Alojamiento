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
        Schema::create('roperia_requerida', function (Blueprint $table) {
            $table->id('id_requerimiento');
            $table->foreignId('id_tipo')->constrained('tipos_cuarto', 'id_tipo')->onDelete('cascade');
            $table->foreignId('id_articulo')->constrained('articulos_roperia', 'id_articulo')->onDelete('cascade');
            $table->integer('cantidad_base')->default(1); // base quantity for min capacity
            $table->integer('cantidad_por_persona')->default(0); // extra quantity per additional person
            $table->text('notas')->nullable();
            $table->timestamps();

            // Unique constraint: one requirement per article per room type
            $table->unique(['id_tipo', 'id_articulo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roperia_requerida');
    }
};
