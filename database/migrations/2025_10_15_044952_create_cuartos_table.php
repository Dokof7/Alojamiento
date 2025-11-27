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
        Schema::create('cuartos', function (Blueprint $table) {
            $table->id('id_cuarto');
            $table->foreignId('id_alojamiento')->constrained('alojamientos', 'id_alojamiento')->onDelete('cascade');
            $table->foreignId('id_tipo')->constrained('tipos_cuarto', 'id_tipo')->onDelete('restrict');
            $table->string('numero_cuarto');
            $table->decimal('precio_base_noche', 10, 2);
            $table->decimal('precio_persona_adicional', 10, 2)->default(0);
            $table->integer('piso')->nullable();
            $table->boolean('tiene_vista')->default(false);
            $table->enum('estado', ['disponible', 'ocupado', 'mantenimiento'])->default('disponible');
            $table->text('notas')->nullable();
            $table->timestamps();

            // Unique constraint: room number per accommodation
            $table->unique(['id_alojamiento', 'numero_cuarto']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuartos');
    }
};
