<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_empleado',
        'subtotal',
        'impuesto',
        'total',
        'metodo_pago',
        'estado'
    ];
}
