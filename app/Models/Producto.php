<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'disponible'
    ];

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class);
    }
}