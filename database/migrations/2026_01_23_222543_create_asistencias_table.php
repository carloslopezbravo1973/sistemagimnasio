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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('suscripcion_id')->constrained('suscripcions')->onDelete('cascade');
            $table->string('codigo_qr')->nullable();
            $table->time('hora_ingreso');
            $table->time('hora_salida')->nullable();
            $table->enum('tipo', ['INGRESO', 'SALIDA']);
            $table->date('fecha_asistencia')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
