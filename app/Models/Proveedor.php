<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    // ¡IMPORTANTE! Especifica el nombre de la tabla explícitamente para evitar problemas de pluralización.
    protected $table = 'proveedores'; // <--- Añade esta línea

    protected $fillable = [
        'nombre',
        'contacto',
        'telefono',
        'email',
    ];
}