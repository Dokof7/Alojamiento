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
        Schema::create('tipos_cuarto', function (Blueprint $table) {
            $table->id('id_tipo');
            $table->string('nombre'); // simple, doble, suite, familiar
            $table->integer('capacidad_minima')->default(1);
            $table->integer('capacidad_maxima')->default(2);
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_cuarto');
    }
};
