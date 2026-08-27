<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    use HasFactory;

    // Campos que pueden ser asignados masivamente
    protected $fillable = ['nombre', 'direccion', 'telefono'];

    // Relación: Un laboratorio tiene muchos medicamentos
    public function medicamentos()
    {
        return $this->hasMany(Medicamento::class);
    }
}