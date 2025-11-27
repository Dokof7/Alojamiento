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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id('id_reserva');
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente')->onDelete('restrict');
            $table->foreignId('id_cuarto')->constrained('cuartos', 'id_cuarto')->onDelete('restrict');
            $table->date('fecha_checkin');
            $table->date('fecha_checkout');
            $table->integer('num_personas'); // validated by capacity
            $table->decimal('precio_total_estimado', 10, 2);
            $table->decimal('precio_total_final', 10, 2)->nullable();
            $table->enum('estado', ['pendiente', 'checkin_realizado', 'checkout_realizado', 'cancelada'])->default('pendiente');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_modificacion')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            // Indexes for common queries
            $table->index('fecha_checkin');
            $table->index('fecha_checkout');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
