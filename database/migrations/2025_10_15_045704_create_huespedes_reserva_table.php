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
        Schema::create('huespedes_reserva', function (Blueprint $table) {
            $table->id('id_huesped_reserva');
            $table->foreignId('id_reserva')->constrained('reservas', 'id_reserva')->onDelete('cascade');
            $table->string('nombre_completo');
            $table->string('documento_identidad');
            $table->integer('edad')->nullable();
            $table->enum('relacion', ['titular', 'acompañante', 'menor'])->default('acompañante');
            $table->string('nacionalidad')->nullable();
            $table->string('telefono')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            // Index
            $table->index('id_reserva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('huespedes_reserva');
    }
};
