<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            $table->string('nombres');
            $table->string('numero_documento');
            $table->string('email');
            $table->string('celular');
            $table->string('foto')->nullable();
            $table->enum('genero', ['MASCULINO', 'FEMENINO', 'OTRO']);
            $table->enum('estado', ['ACTIVO', 'INACTIVO']);
            $table->string('codigo_qr')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
