<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'precio_a',
        'precio_b',
        'precio_c',
        'precio_d',
        'favorito',
        'cantidad_vendida',
        'activo',
    ];

    
    protected $casts = [
        'favorito' => 'boolean',
        'activo'   => 'boolean',
    ];

    // Una línea de detalle puede referenciar este producto
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }
}
