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
        Schema::create('articulos_roperia', function (Blueprint $table) {
            $table->id('id_articulo');
            $table->string('nombre'); // sabanas, toallas, almohadas, cobijas
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['cama', 'baño', 'decoracion'])->default('cama');
            $table->string('talla_medida')->nullable(); // queen, king, individual, etc
            $table->decimal('costo_unitario', 10, 2)->nullable();
            $table->integer('vida_util_dias')->default(365); // useful life in days
            $table->enum('estado', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos_roperia');
    }
};
