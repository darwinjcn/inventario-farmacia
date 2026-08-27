<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratorios', function (Blueprint $table) {
            $table->id(); // Columna 'id' autoincremental, clave primaria
            $table->string('nombre')->unique(); // Nombre del laboratorio, debe ser único
            $table->string('direccion')->nullable(); // Puede ser nulo
            $table->string('telefono')->nullable(); // Puede ser nulo
            $table->timestamps(); // Columnas created_at y updated_at
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('laboratorios');
    }
};