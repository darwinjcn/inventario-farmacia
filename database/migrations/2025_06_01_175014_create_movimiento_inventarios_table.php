<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimiento_inventarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicamento_id') // FK a 'medicamentos.id'
                  ->constrained()
                  ->onDelete('cascade');

            $table->enum('tipo_movimiento', ['entrada', 'salida']); // Solo permite 'entrada' o 'salida'
            $table->integer('cantidad'); // Cantidad del movimiento
            $table->text('descripcion')->nullable(); // Razón del movimiento
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Quién hizo el movimiento (opcional, si usas usuarios)
            // Puedes añadir foreignId a proveedor_id si quieres registrar el proveedor de la entrada
            // $table->foreignId('proveedor_id')->nullable()->constrained()->onDelete('set null');

            $table->timestamps(); // created_at será la fecha del movimiento
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('movimiento_inventarios');
    }
};
