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
        Schema::create('movimientos_roperia', function (Blueprint $table) {
            $table->id('id_movimiento_roperia');
            $table->foreignId('id_articulo')->constrained('articulos_roperia', 'id_articulo')->onDelete('cascade');
            $table->foreignId('id_alojamiento')->constrained('alojamientos', 'id_alojamiento')->onDelete('cascade');
            $table->foreignId('id_cuarto')->nullable()->constrained('cuartos', 'id_cuarto')->onDelete('set null');
            $table->enum('tipo_movimiento', ['asignacion', 'retiro', 'lavado', 'reparacion', 'baja']);
            $table->integer('cantidad');
            $table->timestamp('fecha_movimiento')->useCurrent();
            $table->enum('estado_antes', ['disponible', 'en_uso', 'lavanderia', 'danado'])->nullable();
            $table->enum('estado_despues', ['disponible', 'en_uso', 'lavanderia', 'danado'])->nullable();
            $table->unsignedBigInteger('id_usuario')->nullable(); // FK to users table if exists
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('tipo_movimiento');
            $table->index('fecha_movimiento');
            $table->index('id_alojamiento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_roperia');
    }
};
