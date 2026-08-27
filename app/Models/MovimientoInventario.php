<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicamento_id', 'tipo_movimiento', 'cantidad', 'descripcion', 'user_id' // Agrega 'proveedor_id' si lo incluiste
    ];

    // Relación: Un movimiento de inventario pertenece a un medicamento
    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class); // Laravel infiere 'medicamento_id'
    }

    // Si usaste user_id en la migración
    public function user()
    {
        return $this->belongsTo(User::class); // Asumiendo que usas el modelo User de Laravel
    }

    // Si usaste proveedor_id en la migración
    // public function proveedor()
    // {
    //     return $this->belongsTo(Proveedor::class);
    // }
}
