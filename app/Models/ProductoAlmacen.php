<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoAlmacen extends Model
{
    protected $table      = 'producto_almacen';
    public    $timestamps = false;

    protected $fillable = ['producto_id', 'almacen_id', 'stock'];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
