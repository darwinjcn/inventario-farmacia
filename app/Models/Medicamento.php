<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'lote',
        'fecha_vencimiento',
        'precio_unitario',
        'stock_actual',
        'laboratorio_id',
        'categoria_id'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_vencimiento' => 'date', // <--- ¡Añade esta línea para castear la fecha!
        // Si tuvieras otras fechas como 'created_at' o 'updated_at' que no son manejadas por timestamps(),
        // también podrías castearlas aquí, pero timestamps() ya lo hace por defecto.
    ];

    // Relación: Un medicamento pertenece a un laboratorio
    public function laboratorio()
    {
        return $this->belongsTo(Laboratorio::class);
    }

    // Relación: Un medicamento pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relación: Un medicamento tiene muchos movimientos de inventario
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class);
    }
}