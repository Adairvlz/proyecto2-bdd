<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;

    protected $fillable = [
        'id_categoria',
        'id_proveedor',
        'nombre',
        'descripcion',
        'talla',
        'color',
        'precio',
        'costo',
        'stock',
        'activo'
    ];
}
