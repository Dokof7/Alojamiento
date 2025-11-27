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
        Schema::create('pagos_reserva', function (Blueprint $table) {
            $table->id('id_pago');
            $table->foreignId('id_reserva')->constrained('reservas', 'id_reserva')->onDelete('cascade');
            $table->enum('tipo_pago', ['checkin', 'checkout']); // 50% entry, 50% exit
            $table->decimal('monto', 10, 2);
            $table->integer('porcentaje')->default(50); // 50% each
            $table->timestamp('fecha_pago')->useCurrent();
            $table->enum('metodo_pago', ['efectivo', 'tarjeta', 'transferencia'])->default('efectivo');
            $table->enum('estado', ['pendiente', 'pagado', 'reembolsado'])->default('pendiente');
            $table->string('comprobante_url')->nullable();
            $table->string('numero_referencia')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('estado');
            $table->index('tipo_pago');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_reserva');
    }
};
