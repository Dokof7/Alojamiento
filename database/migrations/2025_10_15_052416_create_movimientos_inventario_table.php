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
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->onDelete('cascade');
            $table->foreignId('id_pedido')->nullable()->constrained('pedidos_productos', 'id_pedido')->onDelete('set null');
            $table->enum('tipo_movimiento', ['entrada', 'salida', 'ajuste', 'merma']);
            $table->integer('cantidad');
            $table->decimal('costo_unitario', 10, 2)->nullable();
            $table->decimal('valor_total', 10, 2)->nullable();
            $table->timestamp('fecha_movimiento')->useCurrent();
            $table->string('motivo');
            $table->unsignedBigInteger('id_usuario')->nullable(); // FK to users table if exists
            $table->text('observaciones')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('tipo_movimiento');
            $table->index('fecha_movimiento');
            $table->index('id_producto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
