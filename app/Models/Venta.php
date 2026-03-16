<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
         'nombre_cliente',
        'total',
        'efectivo_recibido',
        'cambio',
          'detalle',
    ];



 protected $casts = [
        'detalle' => 'array',
    ];


    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }
}
