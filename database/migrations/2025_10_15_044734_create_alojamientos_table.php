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
        Schema::create('alojamientos', function (Blueprint $table) {
            $table->id('id_alojamiento');
            $table->string('nombre');
            $table->text('direccion');
            $table->string('telefono');
            $table->string('email')->nullable();
            $table->text('descripcion')->nullable();
            $table->integer('numero_estrellas')->nullable()->default(3);
            $table->enum('estado', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alojamientos');
    }
};
