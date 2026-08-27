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
        Schema::create('medicamentos', function (Blueprint $table) {
            $table->id(); // Columna 'id' autoincremental, clave primaria

            $table->string('nombre'); // Nombre del medicamento (ej: "Paracetamol")
            $table->text('descripcion')->nullable(); // Descripción del medicamento (ej: "Analgésico y antipirético")
            $table->string('lote')->unique(); // Identificador único del lote de producción
            $table->date('fecha_vencimiento'); // Fecha de vencimiento del medicamento
            $table->decimal('precio_unitario', 8, 2); // Precio de venta por unidad (ej: 12.50)
            $table->integer('stock_actual')->default(0); // Cantidad actual en inventario, inicia en 0

            // Definición de Claves Foráneas (Foreign Keys)
            // Laravel infiere la tabla 'laboratorios' y la columna 'id' para 'laboratorio_id'
            // Si el laboratorio es eliminado, los medicamentos asociados también se eliminan (cascada)
            $table->foreignId('laboratorio_id')
                  ->constrained('laboratorios') // Especifica la tabla referenciada si el nombre no coincide exactamente con la convención
                  ->onDelete('cascade');

            // Laravel infiere la tabla 'categorias' y la columna 'id' para 'categoria_id'
            // Si la categoría es eliminada, los medicamentos asociados también se eliminan (cascada)
            $table->foreignId('categoria_id')
                  ->constrained('categorias')
                  ->onDelete('cascade');

            $table->timestamps(); // Columnas 'created_at' y 'updated_at' para Laravel
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
